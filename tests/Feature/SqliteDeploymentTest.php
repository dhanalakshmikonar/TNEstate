<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class SqliteDeploymentTest extends TestCase
{
    public function test_sqlite_deployment_features(): void
    {
        if (config('database.default') !== 'sqlite' ||
            ! str_contains((string) config('database.connections.sqlite.database'), 'sqlite-verification-')) {
            $this->markTestSkipped('Run against a separately migrated sqlite-verification database.');
        }

        config(['filesystems.disks.public.root' => storage_path('app/sqlite-verification-uploads-'.Str::uuid())]);
        DB::beginTransaction();

        try {
            $this->get('/health')->assertOk()->assertSee('OK');
            $this->get('/')->assertOk();
            $this->get('/residential/buy')->assertOk();

            $admin = User::factory()->create();
            $admin->forceFill(['is_admin' => true])->save();
            $image = UploadedFile::fake()->createWithContent('room.png', base64_decode(
                'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/aX8AAAAASUVORK5CYII='
            ));
            $data = [
                'category' => 'residential',
                'property_type' => '2 BHK Flat',
                'transaction_type' => 'sale',
                'title' => 'SQLite verification apartment',
                'price' => 12000000,
                'carpet_area' => 850,
                'availability_status' => 'available',
            ];
            $this->actingAs($admin)->post(route('admin.store'), $data + ['images' => [$image]])
                ->assertRedirect(route('admin.properties', 'residential'));
            $property = Property::where('title', $data['title'])->firstOrFail();
            $this->assertCount(1, $property->images);
            $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('public')->exists($property->images[0]));
            $this->get(route('admin.property.show', $property))->assertOk();
            $this->put(route('admin.update', $property), [...$data, 'title' => 'Updated SQLite apartment'])
                ->assertRedirect();
            $this->get(route('property', $property))->assertOk();
            $this->postJson(route('consent.store'), ['analytics' => true, 'preference' => false, 'marketing' => false])
                ->assertNoContent();
            $this->assertDatabaseHas('cookie_consents', ['analytics_consent' => true]);

            $visitor = DB::table('visitor_profiles')->insertGetId([
                'visitor_uuid' => (string) Str::uuid(), 'first_seen_at' => now(),
                'last_seen_at' => now(), 'total_sessions' => 1, 'consent_status' => 'analytics',
            ]);
            $session = DB::table('visitor_sessions')->insertGetId([
                'visitor_id' => $visitor, 'session_uuid' => (string) Str::uuid(),
                'device_type' => 'desktop', 'browser' => 'Other', 'started_at' => now(), 'ended_at' => now(),
            ]);
            DB::table('activity_logs')->insert([
                'visitor_id' => $visitor, 'session_id' => $session, 'property_id' => $property->id,
                'event_name' => 'property_viewed', 'page_url' => '/property/'.$property->id,
                'property_category' => 'residential', 'created_at' => now(),
            ]);
            $this->get(route('analytics.index'))->assertOk();
            $this->get(route('analytics.show', $visitor))->assertOk();
            $this->get(route('admin.consents'))->assertOk();
        } finally {
            DB::rollBack();
        }
    }
}
