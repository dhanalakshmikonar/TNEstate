<?php

namespace App\Support;

use App\Models\Property;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PropertyTransfer
{
    private const FIELDS = [
        'title', 'locality', 'category', 'property_type', 'transaction_type', 'price',
        'monthly_rent', 'security_deposit', 'maintenance', 'carpet_area', 'built_up_area',
        'furnishing_status', 'floor_number', 'parking', 'availability_status', 'building_name',
        'description', 'amenities', 'landmarks', 'attributes', 'is_sample',
    ];

    public function export(bool $includeSamples): string
    {
        $properties = Property::query()->when(! $includeSamples, fn ($q) => $q->where('is_sample', false))
            ->orderBy('id')->get();
        $rows = [];
        foreach ($properties as $property) {
            $photos = [];
            foreach ($property->images ?? [] as $path) {
                if (! str_starts_with($path, 'properties/') || str_contains($path, '..') ||
                    ! Storage::disk('public')->exists($path)) {
                    throw new RuntimeException("A photo for property {$property->id} is missing or has an unsupported path.");
                }
                $photos[] = base64_encode(Storage::disk('public')->get($path));
            }
            $data = [];
            foreach (self::FIELDS as $field) {
                $data[$field] = $property->getAttribute($field);
            }
            $rows[] = [
                'key' => $property->import_key ?: hash('sha256', 'xampp-tilak-nagar:'.$property->id),
                'data' => $data,
                'photos' => $photos,
            ];
        }
        $json = json_encode(['version' => 1, 'properties' => $rows], JSON_THROW_ON_ERROR);
        if (strlen($json) > 32 * 1024 * 1024 || count($rows) > 500) {
            throw new RuntimeException('The export exceeds the 32 MB or 500 listing limit.');
        }
        $path = 'exports/properties-'.Str::uuid().'.json';
        if (! Storage::disk('local')->put($path, $json)) {
            throw new RuntimeException('Could not write the export file.');
        }
        return Storage::disk('local')->path($path);
    }

    public function import(UploadedFile $file): array
    {
        try {
            $bundle = json_decode(file_get_contents($file->getRealPath()), true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            throw ValidationException::withMessages(['bundle' => 'The file is not a valid property export.']);
        }
        Validator::make($bundle ?? [], [
            'version' => ['required', Rule::in([1])],
            'properties' => ['required', 'array', 'min:1', 'max:500'],
            'properties.*.key' => ['required', 'string', 'regex:/^[a-f0-9]{64}$/', 'distinct'],
            'properties.*.data' => ['required', 'array'],
            'properties.*.photos' => ['present', 'array', 'max:12'],
            'properties.*.photos.*' => ['string'],
        ])->validate();

        $prepared = [];
        foreach ($bundle['properties'] as $row) {
            $data = array_intersect_key($row['data'], array_flip(self::FIELDS));
            $cat = $data['category'] ?? null;
            if (! in_array($cat, ['residential', 'commercial'], true)) {
                throw ValidationException::withMessages(['bundle' => 'A listing has an invalid category.']);
            }
            Validator::make($data, [
                'title' => ['required', 'string', 'max:150'],
                'locality' => ['required', Rule::in([Property::LOCALITY])],
                'category' => ['required', Rule::in(['residential', 'commercial'])],
                'property_type' => ['required', Rule::in(config("properties.$cat.types"))],
                'transaction_type' => ['required', Rule::in(['sale', 'rent'])],
                'price' => ['required_if:transaction_type,sale', 'nullable', 'numeric', 'min:0'],
                'monthly_rent' => ['required_if:transaction_type,rent', 'nullable', 'numeric', 'min:0'],
                'security_deposit' => ['nullable', 'numeric', 'min:0'],
                'maintenance' => ['nullable', 'numeric', 'min:0'],
                'carpet_area' => ['required', 'numeric', 'min:1'],
                'built_up_area' => ['nullable', 'numeric', 'min:1'],
                'floor_number' => ['nullable', 'integer', 'min:0'],
                'furnishing_status' => ['nullable', Rule::in(['unfurnished', 'semi-furnished', 'furnished'])],
                'availability_status' => ['required', Rule::in(['available', 'booked', 'sold', 'rented'])],
                'building_name' => ['nullable', 'string', 'max:120'],
                'description' => ['nullable', 'string', 'max:20000'],
                'amenities' => ['nullable', 'string', 'max:5000'],
                'landmarks' => ['nullable', 'string', 'max:5000'],
                'parking' => ['required', 'boolean'],
                'is_sample' => ['required', 'boolean'],
                'attributes' => ['nullable', 'array'],
            ])->validate();
            $fields = config("properties.$cat.fields");
            $attributes = [];
            foreach ($fields as $name => [$label, $type]) {
                $value = $data['attributes'][$name] ?? null;
                if ($value === null) {
                    continue;
                }
                if ($type === 'bool' ? ! is_bool($value) : (! is_string($value) && ! is_numeric($value)) || strlen((string) $value) > 100) {
                    throw ValidationException::withMessages(['bundle' => 'A listing has an invalid property feature.']);
                }
                $attributes[$name] = $value;
            }
            $data['attributes'] = $attributes;
            $photos = [];
            foreach ($row['photos'] as $encoded) {
                $bytes = base64_decode($encoded, true);
                $info = $bytes !== false && strlen($bytes) <= 4 * 1024 * 1024 ? @getimagesizefromstring($bytes) : false;
                $extension = $info ? match ($info['mime']) {
                    'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', default => null,
                } : null;
                if (! $extension) {
                    throw ValidationException::withMessages(['bundle' => 'A photo is invalid or exceeds 4 MB.']);
                }
                $photos[] = [$bytes, $extension];
            }
            $prepared[] = ['key' => $row['key'], 'data' => $data, 'photos' => $photos];
        }

        $written = [];
        try {
            return DB::transaction(function () use ($prepared, &$written) {
                $added = $skipped = 0;
                foreach ($prepared as $row) {
                    if (Property::where('import_key', $row['key'])->exists()) {
                        $skipped++;
                        continue;
                    }
                    $images = [];
                    foreach ($row['photos'] as [$bytes, $extension]) {
                        $path = 'properties/'.Str::uuid().'.'.$extension;
                        if (! Storage::disk('public')->put($path, $bytes)) {
                            throw new RuntimeException('Could not store a property photo.');
                        }
                        $written[] = $images[] = $path;
                    }
                    Property::create($row['data'] + ['import_key' => $row['key'], 'images' => $images]);
                    $added++;
                }
                return compact('added', 'skipped');
            });
        } catch (Throwable $error) {
            if ($written) {
                Storage::disk('public')->delete($written);
            }
            throw $error;
        }
    }
}
