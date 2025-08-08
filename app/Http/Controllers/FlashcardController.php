<?php

namespace App\Http\Controllers;

use App\Models\Flashcard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FlashcardController extends Controller
{
    // Show dashboard with grouped flashcards and stats
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Filters from URL
        $difficulty = $request->query('difficulty'); // ?difficulty=easy
        $subject = $request->query('subject'); // ?subject=math

        // Query base: show public or owned by user
        $query = Flashcard::where('is_public', true)
            ->orWhere('created_by', $userId);

        if ($difficulty) {
            $query->where('difficulty', $difficulty);
        }

        if ($subject) {
            $query->where('subject', $subject);
        }

        $flashcards = $query->orderBy('created_at', 'desc')->get();

        // Stats for filters
        $total = $flashcards->count();
        $easyCount = $flashcards->where('difficulty', 'easy')->count();
        $mediumCount = $flashcards->where('difficulty', 'medium')->count();
        $hardCount = $flashcards->where('difficulty', 'hard')->count();

        // Unique subjects
        $subjects = $flashcards->pluck('subject')->unique();

        return view('flashcards.index', compact(
            'flashcards',
            'total',
            'easyCount',
            'mediumCount',
            'hardCount',
            'subjects'
        ));
    }

    // Create view
    public function create()
    {
        return view('flashcards.create');
    }

    // Save new flashcard
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        $validated['created_by'] = Auth::id();

        Flashcard::create($validated);

        return redirect()->route('flashcards.index')->with('success', 'Flashcard created!');
    }

    // Show single flashcard
    public function show(Flashcard $flashcard)
    {
        if (!$flashcard->is_public && $flashcard->created_by !== Auth::id()) {
            abort(403, 'Not allowed.');
        }

        return view('flashcards.show', compact('flashcard'));
    }

    // Edit form
    public function edit(Flashcard $flashcard)
    {
        $this->authorizeUser($flashcard);
        return view('flashcards.edit', compact('flashcard'));
    }

    // Update flashcard
    public function update(Request $request, Flashcard $flashcard)
    {
        $this->authorizeUser($flashcard);

        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        $flashcard->update($validated);

        return redirect()->route('flashcards.index')->with('success', 'Updated!');
    }

    // Delete flashcard
    public function destroy(Flashcard $flashcard)
    {
        $this->authorizeUser($flashcard);
        $flashcard->delete();

        return redirect()->route('flashcards.index')->with('success', 'Deleted!');
    }

    // 🎲 Random flashcard (self-test)
    public function random()
    {
        $userId = Auth::id();

        $flashcard = Flashcard::where('is_public', true)
            ->orWhere('created_by', $userId)
            ->inRandomOrder()
            ->first();

        if (!$flashcard) {
            return redirect()->route('flashcards.index')->with('error', 'No flashcards found.');
        }

        return view('flashcards.random', compact('flashcard'));
    }

    // 🔐 Auth check
    private function authorizeUser(Flashcard $flashcard)
    {
        if ($flashcard->created_by !== Auth::id()) {
            abort(403, 'Not allowed.');
        }
    }
}
