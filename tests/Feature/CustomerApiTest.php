<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_customers_with_pagination(): void
    {
        Customer::factory()->count(15)->create();

        $response = $this->getJson('/api/customers?page=1&per_page=10');

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Customers retrieved successfully')
            ->assertJsonPath('data.current_page', 1)
            ->assertJsonPath('data.per_page', 10)
            ->assertJsonPath('data.total', 15)
            ->assertJsonCount(10, 'data.data');
    }

    public function test_can_search_customers_by_name_or_email(): void
    {
        Customer::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
        ]);
        Customer::factory()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
        ]);

        $response = $this->getJson('/api/customers?search=Budi');

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data.data')
            ->assertJsonPath('data.data.0.email', 'budi@example.com');
    }

    public function test_can_create_customer(): void
    {
        $payload = [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone_number' => '089876543210',
            'address' => 'Jl. Sudirman No. 45, Bandung',
        ];

        $response = $this->postJson('/api/customers', $payload);

        $response
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Customer created successfully')
            ->assertJsonPath('data.name', 'Siti Aminah')
            ->assertJsonPath('data.email', 'siti@example.com');

        $this->assertDatabaseHas('customers', [
            'email' => 'siti@example.com',
        ]);
    }

    public function test_create_customer_validates_required_fields_and_unique_email(): void
    {
        Customer::factory()->create(['email' => 'taken@example.com']);

        $emptyResponse = $this->postJson('/api/customers', []);

        $emptyResponse
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone_number']);

        $duplicateResponse = $this->postJson('/api/customers', [
            'name' => 'Duplicate User',
            'email' => 'taken@example.com',
            'phone_number' => '081234567890',
        ]);

        $duplicateResponse
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_can_show_customer_detail(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->getJson("/api/customers/{$customer->id}");

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Customer detail retrieved successfully')
            ->assertJsonPath('data.id', $customer->id)
            ->assertJsonPath('data.email', $customer->email);
    }

    public function test_show_nonexistent_customer_returns_404_json(): void
    {
        $response = $this->getJson('/api/customers/999999');

        $response
            ->assertNotFound()
            ->assertExactJson([
                'success' => false,
                'message' => 'Customer not found',
            ]);
    }

    public function test_can_update_customer_including_keeping_same_email(): void
    {
        $customer = Customer::factory()->create([
            'email' => 'siti@example.com',
        ]);

        $response = $this->putJson("/api/customers/{$customer->id}", [
            'name' => 'Siti Aminah Updated',
            'email' => 'siti@example.com',
            'phone_number' => '089876543211',
            'address' => 'Jl. Gatot Subroto No. 12, Jakarta',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Customer updated successfully')
            ->assertJsonPath('data.name', 'Siti Aminah Updated');

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Siti Aminah Updated',
            'phone_number' => '089876543211',
        ]);
    }

    public function test_update_customer_rejects_duplicate_email_from_another_customer(): void
    {
        Customer::factory()->create(['email' => 'existing@example.com']);
        $customer = Customer::factory()->create(['email' => 'own@example.com']);

        $response = $this->putJson("/api/customers/{$customer->id}", [
            'name' => 'Updated Name',
            'email' => 'existing@example.com',
            'phone_number' => '081234567890',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_can_delete_customer(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->deleteJson("/api/customers/{$customer->id}");

        $response
            ->assertOk()
            ->assertExactJson([
                'success' => true,
                'message' => 'Customer deleted successfully',
            ]);

        $this->assertDatabaseMissing('customers', [
            'id' => $customer->id,
        ]);
    }

    public function test_delete_nonexistent_customer_returns_404_json(): void
    {
        $response = $this->deleteJson('/api/customers/999999');

        $response
            ->assertNotFound()
            ->assertExactJson([
                'success' => false,
                'message' => 'Customer not found',
            ]);
    }

    public function test_web_admin_page_renders_successfully(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Customer Management');

        $this->get('/customers')
            ->assertOk()
            ->assertSee('Customer Management');
    }
}
