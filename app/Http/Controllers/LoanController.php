<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LoanController extends Controller
{
    public function myLoans(Request $request)
    {
        $member = $request->user()->member;
        $loans = $member
            ? Loan::with('book.author')->where('member_id', $member->id)->latest('borrowed_at')->get()
            : collect();

        return view('loans.my', compact('loans', 'member'));
    }

    public function desk()
    {
        Gate::authorize('viewAny', Loan::class);
        $loans = Loan::with(['book', 'member'])
            ->orderByRaw('returned_at IS NOT NULL')
            ->latest('borrowed_at')
            ->get();

        return view('desk.index', compact('loans'));
    }

    public function markReturned(Loan $loan)
    {
        Gate::authorize('returnBook', $loan);

        if ($loan->returned_at === null) {
            $loan->returned_at = now();
            $loan->save();
        }

        return redirect()->route('desk.index')
            ->with('status', 'Book marked as returned.');
    }
}
