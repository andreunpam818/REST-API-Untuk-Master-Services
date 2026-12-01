<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ServiceCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_index_displays_saved_services(): void
    {
        $service = Service::factory()->create(['name' => 'Desain Logo']);

        $response = $this->get(route('services.index'));

        $response->assertOk();
        $response->assertSee($service->name);
    }

    public function test_create_page_is_displayed(): void
    {
        $this->get(route('services.create'))->assertOk();
    }

    public function test_valid_data_creates_a_service(): void
    {
        $data = [
            'name' => 'Pembuatan Website',
            'description' => 'Website company profile.',
            'price' => 3500000,
            'duration_days' => 21,
            'status' => Service::STATUS_ACTIVE,
        ];

        $response = $this->post(route('services.store'), $data);

        $response->assertRedirectToRoute('services.index');
        $this->assertDatabaseHas('services', $data);
    }

    public function test_creation_rejects_invalid_data(): void
    {
        $response = $this->from(route('services.create'))->post(route('services.store'), [
            'price' => -1,
            'duration_days' => 0,
            'status' => 'Unknown',
        ]);

        $response->assertRedirect(route('services.create'));
        $response->assertInvalid(['name', 'price', 'duration_days', 'status']);
        $this->assertDatabaseEmpty('services');
    }

    public function test_price_of_zero_is_rejected(): void
    {
        $response = $this->post(route('services.store'), [
            'name' => 'Gratis',
            'price' => 0,
            'duration_days' => 1,
            'status' => Service::STATUS_ACTIVE,
        ]);

        $response->assertInvalid(['price']);
        $this->assertDatabaseEmpty('services');
    }

    public function test_non_numeric_price_and_duration_are_rejected(): void
    {
        $response = $this->post(route('services.store'), [
            'name' => 'Layanan',
            'price' => 'abc',
            'duration_days' => 'xyz',
            'status' => Service::STATUS_ACTIVE,
        ]);

        $response->assertInvalid(['price', 'duration_days']);
        $this->assertDatabaseEmpty('services');
    }

    public function test_success_message_is_flashed_after_creating_a_service(): void
    {
        $response = $this->post(route('services.store'), [
            'name' => 'Layanan',
            'price' => 1000,
            'duration_days' => 1,
            'status' => Service::STATUS_ACTIVE,
        ]);

        $response->assertSessionHas('success', 'Service berhasil ditambahkan.');
    }

    public function test_show_displays_service_details(): void
    {
        $service = Service::factory()->create();

        $response = $this->get(route('services.show', $service));

        $response->assertOk();
        $response->assertSee($service->name);
    }

    public function test_edit_page_displays_the_service(): void
    {
        $service = Service::factory()->create();

        $response = $this->get(route('services.edit', $service));

        $response->assertOk();
        $response->assertSee($service->name);
    }

    public function test_update_changes_the_saved_service(): void
    {
        $service = Service::factory()->create();

        $response = $this->put(route('services.update', $service), [
            'name' => 'Maintenance Website',
            'description' => null,
            'price' => 750000,
            'duration_days' => 3,
            'status' => Service::STATUS_INACTIVE,
        ]);

        $response->assertRedirectToRoute('services.index');
        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Maintenance Website',
            'duration_days' => 3,
            'status' => Service::STATUS_INACTIVE,
        ]);
    }

    public function test_delete_removes_the_saved_service(): void
    {
        $service = Service::factory()->create();

        $response = $this->delete(route('services.destroy', $service));

        $response->assertRedirectToRoute('services.index');
        $this->assertModelMissing($service);
    }

    public function test_manager_can_view_but_not_manage_services(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'manager']));
        $service = Service::factory()->create();

        $this->get(route('services.index'))->assertOk();
        $this->get(route('services.show', $service))->assertOk();
        $this->get(route('services.create'))->assertForbidden();
        $this->get(route('services.edit', $service))->assertForbidden();
        $this->post(route('services.store'), [])->assertForbidden();
    }

    public function test_user_without_a_service_role_cannot_access_services(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'guest']));

        $this->get(route('services.index'))->assertForbidden();
    }

    public function test_staff_cannot_delete_a_service(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'staff']));
        $service = Service::factory()->create();

        $this->delete(route('services.destroy', $service))->assertForbidden();

        $this->assertModelExists($service);
    }
}
