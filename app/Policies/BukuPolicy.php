<?php

namespace App\Policies;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BukuPolicy
{
    public function create(User $user){
        return $user->isAdmin();
    }
}
