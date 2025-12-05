<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TicketCategory;
use App\Models\Ticket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'is_active' => true,
        ]);

        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        // Categories
        $categories = [
            ['name' => 'Technical Support', 'description' => 'Hardware and software issues'],
            ['name' => 'Billing', 'description' => 'Invoices and payments'],
            ['name' => 'Feature Request', 'description' => 'New ideas and improvements'],
            ['name' => 'General Inquiry', 'description' => 'Other questions'],
        ];

        foreach ($categories as $cat) {
            TicketCategory::create($cat);
        }

        // Tickets
        Ticket::create([
            'title' => 'Printer not working',
            'description' => 'The printer on the 2nd floor is jammed.',
            'category_id' => 1,
            'priority' => 'High',
            'status' => 'Pending',
            'created_by' => $user->id,
        ]);

        Ticket::create([
            'title' => 'Invoice #1234 error',
            'description' => 'The amount is incorrect.',
            'category_id' => 2,
            'priority' => 'Medium',
            'status' => 'In Progress',
            'created_by' => $user->id,
            'assigned_to' => $staff->id,
        ]);
    }
}
