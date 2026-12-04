<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_profile(): void
    {
        $this->getJson('/api/v1/me')->assertUnauthorized();
    }

    public function test_token_with_read_ability_can_access_own_profile(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test', ['profile:read'], now()->addMinutes(10))->plainTextToken;

        $this->withToken($token)->getJson('/api/v1/me')
            ->assertOk()
            ->assertExactJson(['data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified' => $user->email_verified_at !== null,
            ]]);
    }

    public function test_token_without_read_ability_is_forbidden(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test', ['other'], now()->addMinutes(10))->plainTextToken;

        $this->withToken($token)->getJson('/api/v1/me')->assertForbidden();
    }
}
