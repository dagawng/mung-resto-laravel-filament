<?php

namespace Tests\Feature;

use App\Filament\SuperAdmin\Resources\Users\Pages\EditUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SuperAdminUserResourceEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_load_user_edit_page_without_errors(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@platform.com',
            'password' => bcrypt('password'),
            'is_super_admin' => true,
        ]);

        $targetUser = User::create([
            'name' => 'Staff Member',
            'email' => 'staff@platform.com',
            'password' => bcrypt('password'),
            'is_super_admin' => false,
        ]);

        $this->actingAs($superAdmin);

        Livewire::test(EditUser::class, [
            'record' => $targetUser->getKey(),
        ])
            ->assertSuccessful();
    }
}
