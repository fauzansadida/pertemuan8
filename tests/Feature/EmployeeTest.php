<?php

namespace Tests\Feature;

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test GET /api/employees returns a list of employees.
     */
    public function test_can_get_all_employees(): void
    {
        Employee::create([
            'nip' => '1234567890123456',
            'name' => 'Budi Santoso',
            'position' => 'Software Engineer',
            'email' => 'budi@example.com',
        ]);

        $response = $this->getJson('/api/employees');

        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment([
                     'nip' => '1234567890123456',
                     'name' => 'Budi Santoso',
                     'position' => 'Software Engineer',
                     'email' => 'budi@example.com',
                 ]);
    }

    /**
     * Test POST /api/employees creates a new employee.
     */
    public function test_can_create_employee(): void
    {
        $payload = [
            'nip' => '1234567890123456',
            'name' => 'Budi Santoso',
            'position' => 'Software Engineer',
            'email' => 'budi@example.com',
        ];

        $response = $this->postJson('/api/employees', $payload);

        $response->assertStatus(201)
                 ->assertJsonFragment($payload);

        $this->assertDatabaseHas('employees', $payload);
    }

    /**
     * Test POST /api/employees validation rules.
     */
    public function test_create_employee_validation_fails(): void
    {
        // 1. NIP empty, non-numeric, too short, too long
        $response = $this->postJson('/api/employees', [
            'nip' => '',
            'name' => 'Budi Santoso',
            'position' => 'Software Engineer',
            'email' => 'budi@example.com',
        ]);
        $response->assertStatus(422)->assertJsonValidationErrors(['nip']);

        $response = $this->postJson('/api/employees', [
            'nip' => 'abc12345',
            'name' => 'Budi Santoso',
            'position' => 'Software Engineer',
            'email' => 'budi@example.com',
        ]);
        $response->assertStatus(422)->assertJsonValidationErrors(['nip']);

        $response = $this->postJson('/api/employees', [
            'nip' => '1234567', // 7 digits (too short)
            'name' => 'Budi Santoso',
            'position' => 'Software Engineer',
            'email' => 'budi@example.com',
        ]);
        $response->assertStatus(422)->assertJsonValidationErrors(['nip']);

        $response = $this->postJson('/api/employees', [
            'nip' => '1234567890123456789', // 19 digits (too long)
            'name' => 'Budi Santoso',
            'position' => 'Software Engineer',
            'email' => 'budi@example.com',
        ]);
        $response->assertStatus(422)->assertJsonValidationErrors(['nip']);

        // 2. Name empty, too short, too long
        $response = $this->postJson('/api/employees', [
            'nip' => '1234567890123456',
            'name' => 'Bu', // 2 chars
            'position' => 'Software Engineer',
            'email' => 'budi@example.com',
        ]);
        $response->assertStatus(422)->assertJsonValidationErrors(['name']);

        // 3. Position empty, too short, too long
        $response = $this->postJson('/api/employees', [
            'nip' => '1234567890123456',
            'name' => 'Budi Santoso',
            'position' => 'SE', // 2 chars
            'email' => 'budi@example.com',
        ]);
        $response->assertStatus(422)->assertJsonValidationErrors(['position']);

        // 4. Email invalid
        $response = $this->postJson('/api/employees', [
            'nip' => '1234567890123456',
            'name' => 'Budi Santoso',
            'position' => 'Software Engineer',
            'email' => 'invalid-email',
        ]);
        $response->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    /**
     * Test unique constraints for NIP and Email.
     */
    public function test_unique_validation_for_nip_and_email(): void
    {
        Employee::create([
            'nip' => '1234567890123456',
            'name' => 'Budi Santoso',
            'position' => 'Software Engineer',
            'email' => 'budi@example.com',
        ]);

        // Same NIP, different email
        $response = $this->postJson('/api/employees', [
            'nip' => '1234567890123456',
            'name' => 'Joko Susilo',
            'position' => 'Project Manager',
            'email' => 'joko@example.com',
        ]);
        $response->assertStatus(422)->assertJsonValidationErrors(['nip']);

        // Same email, different NIP
        $response = $this->postJson('/api/employees', [
            'nip' => '9876543210987654',
            'name' => 'Joko Susilo',
            'position' => 'Project Manager',
            'email' => 'budi@example.com',
        ]);
        $response->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    /**
     * Test GET /api/employees/{id} shows the employee.
     */
    public function test_can_show_employee(): void
    {
        $employee = Employee::create([
            'nip' => '1234567890123456',
            'name' => 'Budi Santoso',
            'position' => 'Software Engineer',
            'email' => 'budi@example.com',
        ]);

        $response = $this->getJson("/api/employees/{$employee->id}");

        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'nip' => '1234567890123456',
                     'name' => 'Budi Santoso',
                 ]);
    }

    /**
     * Test PUT /api/employees/{id} updates the employee.
     */
    public function test_can_update_employee(): void
    {
        $employee = Employee::create([
            'nip' => '1234567890123456',
            'name' => 'Budi Santoso',
            'position' => 'Software Engineer',
            'email' => 'budi@example.com',
        ]);

        $payload = [
            'nip' => '1234567890123456', // unique, but belongs to current
            'name' => 'Budi Santoso Updated',
            'position' => 'Senior Developer',
            'email' => 'budi.updated@example.com',
        ];

        $response = $this->putJson("/api/employees/{$employee->id}", $payload);

        $response->assertStatus(200)
                 ->assertJsonFragment($payload);

        $this->assertDatabaseHas('employees', $payload);
    }

    /**
     * Test DELETE /api/employees/{id} deletes the employee.
     */
    public function test_can_delete_employee(): void
    {
        $employee = Employee::create([
            'nip' => '1234567890123456',
            'name' => 'Budi Santoso',
            'position' => 'Software Engineer',
            'email' => 'budi@example.com',
        ]);

        $response = $this->deleteJson("/api/employees/{$employee->id}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['message' => 'Employee deleted']);

        $this->assertDatabaseMissing('employees', [
            'id' => $employee->id,
        ]);
    }
}
