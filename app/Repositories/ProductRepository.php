<?php

namespace App\Repositories;

use App\Models\Product;

class ProductRepository extends BaseRepository
{
    public function model()
    {
        return Product::class;
    }

    public function paginateAssignedToUser(int $userId, int $perPage = 10)
    {
        return $this->model->newQuery()
            ->whereHas('assignedUsers', fn ($q) => $q->where('users.id', $userId))
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function assignToUser(int $userId, array $productIds): void
    {
        $user = (new UserRepository(app()))->findOrFail($userId);
        $user->assignedProducts()->syncWithoutDetaching($productIds);
    }
}
