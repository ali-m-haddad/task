<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = User::query()->pluck('id');

        Product::factory()
            ->count(25)
            ->create()
            ->each(function (Product $product) use ($userIds) {
                if ($userIds->isEmpty()) {
                    return;
                }

                $assignees = $userIds->random(min(rand(1, 3), $userIds->count()));

                $product->assignedUsers()->sync($assignees);
            });
    }
}
