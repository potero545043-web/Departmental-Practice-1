<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        Book::insert([
            ['title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'category' => 'Fiction', 'copies_available' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['title' => '1984', 'author' => 'George Orwell', 'category' => 'Dystopian', 'copies_available' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Design Patterns', 'author' => 'Erich Gamma', 'category' => 'Technology', 'copies_available' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Member::insert([
            ['name' => 'Maria Cruz', 'email' => 'maria@example.com', 'phone' => '09171234567', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Juan Dela Cruz', 'email' => 'juan@example.com', 'phone' => '09181234567', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
