<!-- resources/views/flashcards/show.blade.php --><!DOCTYPE html>
<html>
<head>
    <title>Flashcard Details</title>
</head>
<body>
    <h1>Flashcard Details</h1>

    <p><strong>Question:</strong> {{ $flashcard->question }}</p>
    <p><strong>Answer:</strong> {{ $flashcard->answer }}</p>

    <a href="{{ url('/flashcards') }}">Back to All Flashcards</a>
</body>
</html>