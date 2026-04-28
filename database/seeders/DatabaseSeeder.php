<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Sample Subscribers
        $subscribers = [
            ['name' => 'Ahmed Khan', 'email' => 'ahmed@example.com'],
            ['name' => 'Sara Ali', 'email' => 'sara@example.com'],
            ['name' => 'Usman Malik', 'email' => 'usman@example.com'],
            ['name' => 'Fatima Noor', 'email' => 'fatima@example.com'],
            ['name' => 'Hassan Raza', 'email' => 'hassan@example.com'],
            ['name' => 'Ayesha Tariq', 'email' => 'ayesha@example.com'],
            ['name' => 'Bilal Ahmed', 'email' => 'bilal@example.com'],
            ['name' => 'Zainab Shah', 'email' => 'zainab@example.com'],
            ['name' => 'Imran Hussain', 'email' => 'imran@example.com'],
            ['name' => 'Nadia Pervez', 'email' => 'nadia@example.com'],
        ];

        foreach ($subscribers as $subscriber) {
            Subscriber::create($subscriber);
        }

        // Sample Campaigns
        Campaign::create([
            'name' => 'Summer Collection 2025',
            'subject' => 'New Summer Collection Just Arrived!',
            'type' => 'new_arrival',
            'content' => "Check out our brand new summer collection!\n\n- Cotton Kurtas - Starting from Rs. 1,500\n- Lawn Suits - Starting from Rs. 2,000\n- Summer Sandals - Starting from Rs. 800\n\nFree delivery on orders above Rs. 3,000!",
            'status' => 'draft',
        ]);

        Campaign::create([
            'name' => 'Eid Sale 2025',
            'subject' => 'Eid Mega Sale - Up to 50% OFF!',
            'type' => 'sale',
            'content' => "Eid Mubarak! Celebrate with amazing deals!\n\n- 50% OFF on all formal wear\n- 30% OFF on accessories\n- Buy 2 Get 1 FREE on selected items\n\nSale ends on Eid day. Hurry up!",
            'status' => 'draft',
        ]);
    }
}
