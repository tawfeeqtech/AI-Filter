<?php

namespace Database\Seeders;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SubscriptionSeeder extends Seeder
{
    public function run()
    {
        $students = User::whereHas('role', fn($q) => $q->where('name', 'student'))->get();

        foreach ($students->take(5) as $student) {
            Subscription::create([
                'user_id' => $student->id,
                'plan_name' => 'باقة شهرية',
                'amount' => 19.99,
                'currency' => 'USD',
                'status' => 'active',
                'starts_at' => now(),
                'expires_at' => now()->addMonth(),
            ]);
        }
    }
}
