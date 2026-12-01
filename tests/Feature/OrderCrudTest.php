<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class OrderCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(Customer $customer, Service $service): array
    {
        return [
            'order_number' => 'ORD-001',
            'order_date' => '2026-11-22',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'total_price' => 750000,
            'status' => 'processing',
        ];
    }

    public function test_order_index_displays_order_with_customer_and_service(): void
    {
        $service = Service::factory()->create(['name' => 'Instalasi Jaringan']);
        $customer = Customer::factory()->create(['name' => 'Andi Pratama']);
        $order = Order::factory()->for($customer)->for($service)->create(['order_number' => 'ORD-001']);

        $response = $this->get(route('orders.index'));

        $response->assertOk();
        $response->assertSee($order->order_number);
        $response->assertSee('Andi Pratama');
        $response->assertSee('Instalasi Jaringan');
    }

    public function test_order_is_created_with_manual_total_price_not_service_price(): void
    {
        $customer = Customer::factory()->create();
        $service = Service::factory()->create(['price' => 5000000]);

        $response = $this->post(route('orders.store'), $this->validPayload($customer, $service));

        $response->assertRedirectToRoute('orders.index');
        $this->assertDatabaseHas('orders', [
            'order_number' => 'ORD-001',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'total_price' => 750000,
            'status' => 'processing',
        ]);
    }

    public function test_order_creation_requires_service_total_price_and_status(): void
    {
        $payload = $this->validPayload(Customer::factory()->create(), Service::factory()->create());
        unset($payload['service_id'], $payload['total_price'], $payload['status']);

        $response = $this->post(route('orders.store'), $payload);

        $response->assertInvalid(['service_id', 'total_price', 'status']);
        $this->assertDatabaseEmpty('orders');
    }

    public function test_order_creation_rejects_inactive_service(): void
    {
        $payload = $this->validPayload(Customer::factory()->create(), Service::factory()->inactive()->create());

        $response = $this->post(route('orders.store'), $payload);

        $response->assertInvalid(['service_id']);
        $this->assertDatabaseEmpty('orders');
    }

    public function test_order_creation_rejects_duplicate_order_number(): void
    {
        $existingOrder = Order::factory()->create();
        $payload = $this->validPayload(Customer::factory()->create(), Service::factory()->create());
        $payload['order_number'] = $existingOrder->order_number;

        $response = $this->post(route('orders.store'), $payload);

        $response->assertInvalid(['order_number']);
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_order_show_displays_service_name(): void
    {
        $order = Order::factory()->for(Service::factory()->state(['name' => 'Maintenance Server']))->create();

        $response = $this->get(route('orders.show', $order));

        $response->assertOk();
        $response->assertSee('Maintenance Server');
    }

    public function test_order_update_changes_service_and_total_price(): void
    {
        $order = Order::factory()->create();
        $newService = Service::factory()->create();

        $response = $this->put(route('orders.update', $order), [
            'order_number' => $order->order_number,
            'order_date' => '2026-11-22',
            'customer_id' => $order->customer_id,
            'service_id' => $newService->id,
            'total_price' => 275000,
            'status' => 'pending',
        ]);

        $response->assertRedirectToRoute('orders.index');
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'service_id' => $newService->id,
            'total_price' => 275000,
        ]);
    }

    public function test_order_update_keeps_its_current_service_even_when_inactive(): void
    {
        $inactiveService = Service::factory()->inactive()->create();
        $order = Order::factory()->for($inactiveService)->create();

        $response = $this->put(route('orders.update', $order), [
            'order_number' => $order->order_number,
            'order_date' => '2026-11-22',
            'customer_id' => $order->customer_id,
            'service_id' => $inactiveService->id,
            'total_price' => 100000,
            'status' => 'pending',
        ]);

        $response->assertRedirectToRoute('orders.index');
        $response->assertValid();
    }

    public function test_service_used_by_an_order_cannot_be_deleted(): void
    {
        $service = Service::factory()->create();
        $order = Order::factory()->for($service)->create();

        $response = $this->delete(route('services.destroy', $service));

        $response->assertRedirectToRoute('services.index');
        $response->assertSessionHas('error');
        $this->assertModelExists($service);
        $this->assertSame($service->id, $order->fresh()->service_id);
    }

    public function test_database_restricts_service_deletion_when_used_by_an_order(): void
    {
        $service = Service::factory()->create();
        Order::factory()->for($service)->create();

        $this->expectException(QueryException::class);

        $service->delete();
    }

    public function test_unused_service_can_be_deleted(): void
    {
        $service = Service::factory()->create();

        $this->delete(route('services.destroy', $service))->assertRedirectToRoute('services.index');

        $this->assertModelMissing($service);
    }

    public function test_order_delete_removes_the_saved_order(): void
    {
        $order = Order::factory()->create();

        $response = $this->delete(route('orders.destroy', $order));

        $response->assertRedirectToRoute('orders.index');
        $this->assertModelMissing($order);
    }
}
