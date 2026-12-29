<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use App\Support\PropertyTransfer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PropertyTransferTest extends TestCase
{
    public function test_supplied_local_export_imports_into_sqlite(): void
    {
        $path = getenv('PROPERTY_TRANSFER_BUNDLE');
        if (! $path || ! is_file($path) || config('database.default') !== 'sqlite' ||
            ! str_contains((string) config('database.connections.sqlite.database'), 'sqlite-verification-')) {
            $this->markTestSkipped('Supply a local export and a separate sqlite-verification database.');
        }

        $bundle = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        config(['filesystems.disks.public.root' => storage_path('app/sqlite-verification-import-'.Str::uuid())]);
        DB::beginTransaction();
        try {
            $result = app(PropertyTransfer::class)->import(new UploadedFile($path, 'properties.json', 'application/json', null, true));
            $this->assertSame(count($bundle['properties']), $result['added']);
            $again = app(PropertyTransfer::class)->import(new UploadedFile($path, 'properties.json', 'application/json', null, true));
            $this->assertSame($result['added'], $again['skipped']);
            $this->assertSame(0, $again['added']);
        } finally {
            DB::rollBack();
        }
    }

    public function test_admin_can_import_photos_and_repeat_without_duplicates(): void
    {
        if (config('database.default') !== 'sqlite' ||
            ! str_contains((string) config('database.connections.sqlite.database'), 'sqlite-verification-')) {
            $this->markTestSkipped('Use a separately migrated sqlite-verification database.');
        }

        $root = storage_path('app/sqlite-verification-transfer-'.Str::uuid());
        config([
            'filesystems.disks.local.root' => $root.'/local',
            'filesystems.disks.public.root' => $root.'/public',
        ]);
        DB::beginTransaction();
        try {
            $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/aX8AAAAASUVORK5CYII=');
            Storage::disk('public')->put('properties/test.png', $png);
            Property::create([
                'title' => 'Transfer test', 'locality' => Property::LOCALITY,
                'category' => 'residential', 'property_type' => '2 BHK Flat',
                'transaction_type' => 'sale', 'price' => 1000000, 'carpet_area' => 800,
                'availability_status' => 'available', 'parking' => true, 'is_sample' => true,
                'attributes' => ['balcony' => true], 'images' => ['properties/test.png'],
            ]);
            $path = app(PropertyTransfer::class)->export(true);
            $admin = User::factory()->create();
            $admin->forceFill(['is_admin' => true])->save();
            $this->get(route('admin.transfer.form'))->assertRedirect();
            $this->actingAs($admin);
            $upload = fn () => new UploadedFile($path, 'properties.json', 'application/json', null, true);
            $this->post(route('admin.transfer.store'), ['bundle' => $upload()])->assertRedirect(route('admin.transfer.form'));
            $imported = Property::whereNotNull('import_key')->firstOrFail();
            $this->assertTrue($imported->is_sample);
            $this->assertTrue(Storage::disk('public')->exists($imported->images[0]));
            $this->assertSame($png, Storage::disk('public')->get($imported->images[0]));
            $this->post(route('admin.transfer.store'), ['bundle' => $upload()])->assertRedirect();
            $this->assertSame(1, Property::whereNotNull('import_key')->count());
        } finally {
            DB::rollBack();
        }
    }
}
