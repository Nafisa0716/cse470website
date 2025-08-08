<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\StudyGroup;
use App\Models\Flashcard;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample users
        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
        ]);

        $user2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create sample study groups
        $group1 = StudyGroup::create([
            'name' => 'Computer Science Study Group',
            'description' => 'A group for studying computer science concepts and programming.',
            'subject' => 'Computer Science',
            'created_by' => $user1->id,
            'max_members' => 8,
        ]);

        $group2 = StudyGroup::create([
            'name' => 'Mathematics Study Group',
            'description' => 'Advanced mathematics and calculus study group.',
            'subject' => 'Mathematics',
            'created_by' => $user2->id,
            'max_members' => 6,
        ]);

        // Add users to groups
        $group1->users()->attach([$user1->id, $user2->id], ['role' => 'member']);
        $group2->users()->attach([$user2->id], ['role' => 'admin']);

        // Create sample flashcards
        Flashcard::create([
            'subject' => 'Computer Science',
            'question' => 'What is the time complexity of binary search?',
            'answer' => 'O(log n) - Binary search has logarithmic time complexity.',
            'difficulty' => 'medium',
            'created_by' => $user1->id,
        ]);

        Flashcard::create([
            'subject' => 'Mathematics',
            'question' => 'What is the derivative of x²?',
            'answer' => '2x - The derivative of x² is 2x.',
            'difficulty' => 'easy',
            'created_by' => $user2->id,
        ]);

        Flashcard::create([
            'subject' => 'Computer Science',
            'question' => 'What is a REST API?',
            'answer' => 'REST (Representational State Transfer) is an architectural style for designing networked applications.',
            'difficulty' => 'hard',
            'created_by' => $user1->id,
        ]);
    }
}
