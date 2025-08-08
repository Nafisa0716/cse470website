<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\StudyGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function getMessages(StudyGroup $studyGroup)
    {
        $messages = $studyGroup->chatMessages()->with('user')->orderBy('created_at', 'asc')->get();
        return response()->json($messages);
    }

    public function store(Request $request, StudyGroup $studyGroup)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $message = $studyGroup->chatMessages()->create([
            'user_id' => Auth::id(),
            'message' => $request->message,
            'message_type' => 'text',
        ]);

        $message->load('user');
        return response()->json($message);
    }
}
