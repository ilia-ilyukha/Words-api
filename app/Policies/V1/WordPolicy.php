<?php

namespace App\Policies\V1;

use App\Models\Word;
use App\Models\User;
use App\Permissions\V1\Abilities;

class WordPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function delete(User $user, Word $word)
    {
        if ($user->tokenCan(Abilities::DeleteWord)) {
            return $user->id == $word->user_id;
        }

        return false;
    }

    public function replace(User $user, Word $word)
    {
        return $user->tokenCan(Abilities::ReplaceWord);
    }

    public function store(User $user)
    {
        return $user->tokenCan(Abilities::CreateWord);
    }

    public function update(User $user, Word $word)
    {
        if ($user->tokenCan(Abilities::UpdateWord)) {
            return true;
        }

        return false;
    }
}
