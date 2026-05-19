<?php

namespace Tests\Feature\Client;

use App\Models\EmployeeProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientEmployeeIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_view_only_owned_employee_enrollment_detail(): void
    {
        $clientA = User::factory()->create([
            'role' => 'client',
            'is_active' => true,
        ]);
        $clientB = User::factory()->create([
            'role' => 'client',
            'is_active' => true,
        ]);

        $employeeA = User::factory()->create([
            'role' => 'employee',
            'is_active' => true,
        ]);
        $employeeB = User::factory()->create([
            'role' => 'employee',
            'is_active' => true,
        ]);

        EmployeeProfile::create([
            'employee_user_id' => $employeeA->id,
            'client_user_id' => $clientA->id,
        ]);
        EmployeeProfile::create([
            'employee_user_id' => $employeeB->id,
            'client_user_id' => $clientB->id,
        ]);

        $this->actingAs($clientA, 'client');

        $this->get(route('client.forms.show', $employeeA))
            ->assertOk();

        $this->get(route('client.forms.show', $employeeB))
            ->assertNotFound();
    }
}
