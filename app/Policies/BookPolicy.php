<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Book $book): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('librarian', 'admin');
    }

    public function update(User $user, Book $book): bool
    {
        return $user->hasRole('librarian', 'admin');
    }

    public function delete(User $user, Book $book): bool
    {
        return $user->hasRole('librarian', 'admin');
    }
}
