<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        Post::factory(5)->create([
            'user_id' => $user->id,
            'status' => 'published',
        ]);

        Post::factory(3)->create([
            'user_id' => $user->id,
            'status' => 'draft',
        ]);

        Order::create([
            'customer_name' => 'Ada Lovelace',
            'customer_email' => 'ada@example.com',
            'amount' => 129.50,
            'status' => 'draft',
        ]);

        Order::create([
            'customer_name' => 'Grace Hopper',
            'customer_email' => 'grace@example.com',
            'amount' => 89.00,
            'status' => 'paid',
        ]);

        Order::create([
            'customer_name' => 'Alan Turing',
            'customer_email' => 'alan@example.com',
            'amount' => 240.00,
            'status' => 'shipped',
        ]);
    }
}
