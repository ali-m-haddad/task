<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    public function model()
    {
        return User::class;
    }

    public function findByLogin(string $login): ?User
    {
        return $this->model->newQuery()->where('email', $login)->orWhere('phone', $login)->first();
    }
}
