<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        return response()->json(User::orderBy('id')->get(), 200);
    }

    public function enter(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $cleanName = trim($data['name']);

        $user = User::whereRaw('LOWER(name) = ?', [strtolower($cleanName)])->first();

        if (!$user) {
            $slug = Str::slug($cleanName) ?: 'user';
            $email = $slug . '_' . Str::lower(Str::random(5)) . '@chat.local';

            $user = User::create([
                'name' => $cleanName,
                'email' => $email,
                'password' => Hash::make(Str::random(12)),
            ]);
        }

        return response()->json($user, 200);
    }
}