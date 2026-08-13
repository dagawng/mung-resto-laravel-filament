<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminSelfDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_cannot_delete_themselves_while_logged_in(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@platform.com',
            'password' => bcrypt('password'),
            'is_super_admin' => true,
        ]);

        $this->actingAs($superAdmin);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Security Exception: You cannot delete your own account while logged in.');

        $superAdmin->delete();
    }

    public function test_cannot_delete_last_remaining_super_admin(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@platform.com',
            'password' => bcrypt('password'),
            'is_super_admin' => true,
        ]);

        // Not logged in, but last remaining super admin
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Security Exception: Cannot delete the last remaining Super Admin account.');

        $superAdmin->delete();
    }
}
