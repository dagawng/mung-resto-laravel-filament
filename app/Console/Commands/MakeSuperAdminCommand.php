<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class MakeSuperAdminCommand extends Command
{
    protected $signature = 'make:super-admin 
                            {--email= : The email address of the Super Admin} 
                            {--name= : The name of the Super Admin} 
                            {--password= : The password for the Super Admin}';

    protected $description = 'Create a new Super Admin user or promote an existing user to Super Admin';

    public function handle(): int
    {
        $email = $this->option('email') ?? $this->ask('Enter Super Admin Email');
        $name = $this->option('name') ?? $this->ask('Enter Super Admin Name', 'Super Admin');
        $password = $this->option('password') ?? $this->secret('Enter Super Admin Password');

        if (! $email || ! $password) {
            $this->error('Email and password are required!');
            return Command::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'is_super_admin' => true,
            ]
        );

        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $user->assignRole($superAdminRole);

        $this->info("✅ Super Admin successfully created/promoted: {$user->email}");

        return Command::SUCCESS;
    }
}
