<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin = \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role_id' => 1,
            'phone' => '+1234567890',
        ]);

        // Create staff users
        $staff1 = \App\Models\User::create([
            'name' => 'John Staff',
            'email' => 'staff1@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role_id' => 2,
            'phone' => '+1234567891',
        ]);

        $staff2 = \App\Models\User::create([
            'name' => 'Jane Staff',
            'email' => 'staff2@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role_id' => 2,
            'phone' => '+1234567892',
        ]);

        // Create customer users
        $customer1 = \App\Models\User::create([
            'name' => 'Alice Customer',
            'email' => 'customer1@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role_id' => 3,
            'phone' => '+1234567893',
        ]);

        $customer2 = \App\Models\User::create([
            'name' => 'Bob Customer',
            'email' => 'customer2@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role_id' => 3,
            'phone' => '+1234567894',
        ]);

        // Create availability
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        foreach ($days as $day) {
            \App\Models\Availability::create([
                'day_of_week' => $day,
                'start_time' => '09:00',
                'end_time' => '17:00',
                'slot_duration' => 30,
                'is_active' => true,
            ]);
        }

        // Create sample appointments
        \App\Models\Appointment::create([
            'customer_id' => $customer1->id,
            'staff_id' => $staff1->id,
            'appointment_date' => now()->addDays(1),
            'start_time' => '10:00',
            'end_time' => '10:30',
            'status' => 'confirmed',
            'customer_name' => $customer1->name,
            'customer_email' => $customer1->email,
            'customer_phone' => $customer1->phone,
            'notes' => 'Regular checkup appointment',
        ]);

        \App\Models\Appointment::create([
            'customer_id' => $customer2->id,
            'staff_id' => $staff2->id,
            'appointment_date' => now()->addDays(2),
            'start_time' => '14:00',
            'end_time' => '14:30',
            'status' => 'pending',
            'customer_name' => $customer2->name,
            'customer_email' => $customer2->email,
            'customer_phone' => $customer2->phone,
            'notes' => 'Consultation appointment',
        ]);

        \App\Models\Appointment::create([
            'customer_id' => $customer1->id,
            'staff_id' => $staff1->id,
            'appointment_date' => now()->addDays(3),
            'start_time' => '11:00',
            'end_time' => '11:30',
            'status' => 'confirmed',
            'customer_name' => $customer1->name,
            'customer_email' => $customer1->email,
            'customer_phone' => $customer1->phone,
            'notes' => 'Follow-up appointment',
        ]);
    }
}
