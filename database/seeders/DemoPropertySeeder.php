<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoPropertySeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            throw new RuntimeException('Sample properties may only be added in the local environment.');
        }

        if (DB::table('properties')->exists()) {
            $this->command?->info('Properties already exist. Sample data was skipped.');
            return;
        }

        $examples = [
            ['Residential apartment', 'residential', '2 BHK Flat', 'sale', 850, 12500000],
            ['Spacious family home', 'residential', '3 BHK Flat', 'sale', 1250, 18500000],
            ['Bright studio apartment', 'residential', 'Studio Apartment', 'rent', 420, 22000],
            ['Two bedroom apartment', 'residential', '2 BHK Flat', 'rent', 900, 38000],
            ['Street facing retail space', 'commercial', 'Retail Shop', 'sale', 600, 15000000],
            ['Contemporary office space', 'commercial', 'Office Space', 'sale', 1100, 23000000],
            ['Retail showroom', 'commercial', 'Showroom', 'rent', 850, 65000],
            ['Flexible office suite', 'commercial', 'Office Space', 'rent', 750, 48000],
        ];

        DB::transaction(function () use ($examples): void {
            foreach ($examples as [$title, $category, $type, $transaction, $area, $amount]) {
                Property::create([
                    'title' => 'Sample · '.$title,
                    'locality' => Property::LOCALITY,
                    'category' => $category,
                    'property_type' => $type,
                    'transaction_type' => $transaction,
                    'price' => $transaction === 'sale' ? $amount : null,
                    'monthly_rent' => $transaction === 'rent' ? $amount : null,
                    'carpet_area' => $area,
                    'availability_status' => 'available',
                    'parking' => true,
                    'is_sample' => true,
                    'description' => 'This is a demonstration listing. The price, area and reference photos are illustrative and do not describe a verified property.',
                ]);
            }
        });

        $this->command?->info('Added eight clearly marked sample properties.');
    }
}
