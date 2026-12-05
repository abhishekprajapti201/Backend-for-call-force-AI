<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(string $role): AdminUser
    {
        return AdminUser::create([
            'name' => ucfirst($role) . ' User',
            'email' => $role . '@callforce.test',
            'password' => Hash::make('Password@123'),
            'role' => $role,
            'status' => true,
        ]);
    }

    public function test_unauthenticated_user_cannot_access_admin_api(): void
    {
        $response = $this->getJson('/api/admin/organizations');

        $response->assertUnauthorized();
    }

    public function test_super_admin_can_access_organizations(): void
    {
        $admin = $this->createAdmin('super_admin');

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/organizations');

        $response->assertOk();
    }

    public function test_finance_user_cannot_access_organizations(): void
    {
        $admin = $this->createAdmin('finance');

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/organizations');

        $response->assertForbidden();
    }

    public function test_support_user_can_view_organizations(): void
    {
        $admin = $this->createAdmin('support');

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/organizations');

        $response->assertOk();
    }

    public function test_finance_user_can_access_finance_api(): void
    {
        $admin = $this->createAdmin('finance');

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/finance/call-logs');

        $response->assertOk();
    }

    public function test_support_user_cannot_access_finance_api(): void
    {
        $admin = $this->createAdmin('support');

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/finance/call-logs');

        $response->assertForbidden();
    }

    public function test_finance_user_cannot_create_demo_payment(): void
    {
        $admin = $this->createAdmin('finance');

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/admin/demo-payments', []);

        $response->assertForbidden();
    }

    public function test_support_user_can_access_campaigns(): void
    {
        $admin = $this->createAdmin('support');

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/campaigns');

        $response->assertOk();
    }
}
