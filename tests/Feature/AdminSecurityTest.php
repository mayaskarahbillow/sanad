<?php

namespace Tests\Feature;

use App\Actions\Fortify\UpdateUserPassword;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function admin(bool $super = false, bool $confirmed = true, bool $verified = true): Admin
    {
        $admin = new Admin;
        $admin->name = 'Staff member';
        $admin->email = 'staff@example.test';
        $admin->password = 'OldPassword@123';
        $admin->super_admin = $super;
        $admin->status = 'active';
        $admin->email_verified_at = $verified ? now() : null;
        // These tests exercise the route gates, not the TOTP algorithm.
        $admin->two_factor_secret = $confirmed ? encrypt('test-secret') : null;
        $admin->two_factor_confirmed_at = $confirmed ? now() : null;
        $admin->save();
        return $admin;
    }

    public function test_staff_without_confirmed_two_factor_cannot_open_dashboard(): void
    {
        $this->actingAs($this->admin(confirmed: false), 'admin')
            ->get('/admin/dashboard')
            ->assertRedirect('/admin/dashboard/two-factor-auth');
    }

    public function test_regular_staff_cannot_create_roles(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/dashboard/roles', ['name' => 'New role'])
            ->assertForbidden();
        $this->assertDatabaseMissing('roles', ['name' => 'New role']);
    }

    public function test_super_admin_can_open_roles(): void
    {
        $this->actingAs($this->admin(super: true), 'admin')
            ->get('/admin/dashboard/roles')->assertOk();
    }

    public function test_admin_password_action_uses_admin_guard(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin, 'admin');
        app(UpdateUserPassword::class)->update($admin, [
            'current_password' => 'OldPassword@123',
            'password' => 'NewPassword@456',
            'password_confirmation' => 'NewPassword@456',
        ]);
        $this->assertTrue(Hash::check('NewPassword@456', $admin->fresh()->password));
    }

   public function test_user_can_access_dashboard_without_email_verification(): void
{
    $user = \App\Models\User::factory()
        ->unverified()
        ->create();

    $this->actingAs($user, 'web')
        ->get('/user/dashboard')
        ->assertOk();
}
}
