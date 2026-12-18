<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed one user per role (all passwords: password)
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Librarian Staff',
            'email' => 'librarian@example.com',
            'role' => 'librarian',
        ]);

        $memberUser = User::factory()->create([
            'name' => 'Maya Member',
            'email' => 'member@example.com',
            'role' => 'member',
        ]);

        // 2. Seed 10 authors x 4 books = 40 books
        $authors = Author::factory(10)->create();
        $books = collect();
        foreach ($authors as $author) {
            $books = $books->merge(
                Book::factory(4)->for($author)->create()
            );
        }

        // 3. Seed 30 members and link the member user to a member record
        $members = Member::factory(30)->create();
        $linkedMember = $members->first();
        $linkedMember->user_id = $memberUser->id;
        $linkedMember->name = $memberUser->name;
        $linkedMember->email = $memberUser->email;
        $linkedMember->save();

        // 4. Seed 1-3 loans per member (~20% unreturned)
        $borrowableBooks = $books->where('is_reference', false)->values();
        foreach ($members as $member) {
            $loanCount = rand(1, 3);
            $selectedBooks = $borrowableBooks->random($loanCount);

            foreach ($selectedBooks as $book) {
                $isUnreturned = rand(1, 100) <= 20 && ! $book->isBorrowed();
                $borrowedAt = now()->subDays(rand(2, 30));

                $member->books()->attach($book->id, [
                    'borrowed_at' => $borrowedAt,
                    'returned_at' => $isUnreturned ? null : $borrowedAt->copy()->addDays(rand(1, 10)),
                ]);
            }
        }
    }
}
