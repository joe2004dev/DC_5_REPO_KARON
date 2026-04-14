<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users to associate complaints with
        if (User::count() === 0) {
            User::factory(5)->create();
        }

        Complaint::factory()->count(10)->create();
    }
}