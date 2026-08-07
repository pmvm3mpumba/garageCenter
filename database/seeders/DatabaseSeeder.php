<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SubscriptionSeeder::class,
            WorkflowSeeder::class,
        ]);
    }
} 

// admin.gihosha@garage.bi
