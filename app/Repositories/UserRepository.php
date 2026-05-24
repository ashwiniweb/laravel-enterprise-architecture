
<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function all()
    {
        return User::latest()->get();
    }

    public function create(array $data)
    {
        return User::create($data);
    }
}
