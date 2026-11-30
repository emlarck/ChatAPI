<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::with('user:id,name')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'user_id' => $msg->user_id,
                    'sender_name' => $msg->user?->name ?? 'Usuario',
                    'body' => $msg->body,
                    'created_at' => $msg->created_at?->toIso8601String(),
                ];
            });

        return response()->json($messages, 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'body' => 'required|string|max:2000',
        ]);

        $msg = Message::create([
            'user_id' => $data['user_id'],
            'body' => trim($data['body']),
        ]);

        $msg->load('user:id,name');

        return response()->json([
            'id' => $msg->id,
            'user_id' => $msg->user_id,
            'sender_name' => $msg->user?->name ?? 'Usuario',
            'body' => $msg->body,
            'created_at' => $msg->created_at?->toIso8601String(),
        ], 201);
    }
}