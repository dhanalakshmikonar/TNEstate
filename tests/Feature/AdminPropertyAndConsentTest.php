<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPropertyAndConsentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_view_and_update_a_property(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $data = [
            'category' => 'residential',
            'property_type' => '2 BHK Flat',
            'transaction_type' => 'sale',
            'title' => 'Test apartment',
            'price' => 12000000,
            'carpet_area' => 850,
            'availability_status' => 'available',
        ];

        $this->actingAs($admin)->get(route('admin.create'))->assertOk();
        $this->post(route('admin.store'), $data)->assertRedirect(route('admin.properties', 'residential'));
        $property = Property::where('title', 'Test apartment')->firstOrFail();
        $this->get(route('admin.property.show', $property))->assertOk()->assertSee('Test apartment');
        $this->get(route('admin.edit', $property))->assertOk();
        $this->put(route('admin.update', $property), [...$data, 'title' => 'Updated apartment'])
            ->assertRedirect(route('admin.properties', 'residential'));
        $this->assertDatabaseHas('properties', ['id' => $property->id, 'title' => 'Updated apartment']);
    }

    public function test_cookie_choices_are_stored_and_only_admins_can_review_them(): void
    {
        $this->postJson('/consent', ['analytics' => true, 'preference' => false, 'marketing' => false])
            ->assertNoContent();
        $this->assertDatabaseHas('cookie_consents', [
            'essential_consent' => true,
            'analytics_consent' => true,
            'preference_consent' => false,
            'marketing_consent' => false,
        ]);

        $user = User::factory()->create();
        $this->actingAs($user)->get(route('admin.consents'))->assertForbidden();
        $user->forceFill(['is_admin' => true])->save();
        $this->get(route('admin.consents', ['choice' => 'analytics']))
            ->assertOk()->assertSee('Cookie consents');
    }

    public function test_cookie_banner_supports_native_form_submission(): void
    {
        $this->get('/')->assertOk()->assertSee('id="cc-form"', false)
            ->assertSee('action="/consent"', false);
        $this->from('/')->post(route('consent.store'), ['choice' => 'all'])->assertRedirect('/');
        $this->assertDatabaseHas('cookie_consents', [
            'analytics_consent' => true,
            'preference_consent' => true,
            'marketing_consent' => true,
        ]);
        $this->from('/')->post(route('consent.store'), ['choice' => 'none'])->assertRedirect('/');
        $this->assertDatabaseHas('cookie_consents', [
            'analytics_consent' => false,
            'preference_consent' => false,
            'marketing_consent' => false,
        ]);
    }
}
