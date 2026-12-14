<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        if (auth('api')->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Access denied'
            ], 403);
        }

        return response()->json(User::all());
    }

    public function updateRole(Request $request, string $id)
    {
        if (auth('api')->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Access denied'
            ], 403);
        }

        $data = $request->validate([
            'role' => 'required|in:client,manager,admin',
        ]);

        $user = User::findOrFail($id);

        if ($user->id === auth('api')->id()) {
            return response()->json([
                'message' => 'Cannot change your own role'
            ], 403);
        }

        $user->role = $data['role'];
        $user->save();

        return response()->json([
            'message' => 'Role updated successfully',
            'user' => $user
        ]);
    }
}