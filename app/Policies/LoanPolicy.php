<?php

namespace App\Policies;

use App\Models\Loan;
use App\Models\User;

class LoanPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasRole('librarian', 'admin');
    }

    public function view(User $user, Loan $loan): bool
    {
        return $user->hasRole('librarian', 'admin')
            || ($user->member !== null && $loan->member_id === $user->member->id);
    }

    public function returnBook(User $user, Loan $loan): bool
    {
        return $user->hasRole('librarian', 'admin');
    }
}
