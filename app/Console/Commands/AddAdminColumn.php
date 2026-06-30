<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AddAdminColumn extends Command
{
    protected $signature = 'db:add-admin-column';
    protected $description = 'Add is_admin column to users table';

    public function handle()
    {
        $this->info('Checking users table...');
        
        // Check if column exists
        if (!Schema::hasColumn('users', 'is_admin')) {
            DB::statement('ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0 AFTER email');
            $this->info('is_admin column added!');
        } else {
            $this->info('is_admin column already exists!');
        }
        
        // Create test user
        $user = User::where('email', 'test@example.com')->first();
        if (!$user) {
            $user = new User();
            $user->name = 'Test User';
            $user->email = 'test@example.com';
            $user->password = bcrypt('password123');
            $user->is_admin = false;
            $user->save();
            $this->info('Test user created!');
            $this->info('Email: test@example.com');
            $this->info('Password: password123');
        } else {
            $this->info('Test user already exists!');
            $this->info('Email: test@example.com');
            $this->info('Password: password123');
        }
        
        return Command::SUCCESS;
    }
}