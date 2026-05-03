<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $messages = Message::with(['sender', 'receiver'])
            ->where('sender_id', $request->user()->id)
            ->orWhere('receiver_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20));

        return response()->json($messages);
    }

    public function conversation(int $userId, Request $request): JsonResponse
    {
        $messages = Message::with(['sender', 'receiver'])
            ->where(function ($query) use ($userId, $request) {
                $query->where('sender_id', $request->user()->id)
                    ->where('receiver_id', $userId);
            })
            ->orWhere(function ($query) use ($userId, $request) {
                $query->where('sender_id', $userId)
                    ->where('receiver_id', $request->user()->id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        Message::where('receiver_id', $request->user()->id)
            ->where('sender_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json($messages);
    }

    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string|max:2000',
        ]);

        $message = Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $validated['receiver_id'],
            'content' => $validated['content'],
        ]);

        return response()->json([
            'message' => 'Message sent',
            'data' => $message->load(['sender', 'receiver']),
        ], 201);
    }

    public function unreadCount(Request $request): JsonResponse
    {
        $count = Message::where('receiver_id', $request->user()->id)
            ->whereNull('read_at')
            ->count();

        return response()->json(['count' => $count]);
    }
}
