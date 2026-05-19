<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class ClientPasswordResetFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_reset_requires_link_email_to_match_email(): void
    {
        $client = User::factory()->create([
            'role' => 'client',
            'is_active' => true,
        ]);

        $token = Password::broker('users')->createToken($client);

        $response = $this->post(route('client.password.update'), [
            'token' => $token,
            'email' => $client->email,
            'link_email' => 'mismatch@example.com',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

        $response->assertSessionHasErrors(['link_email']);
    }
}
