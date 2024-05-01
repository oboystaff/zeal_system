<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        try {
            $data = User::query()->get();

            return response()->json([
                'message' => 'Get all users',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateUserRequest $request)
    {
        try {
            $data = $request->validated();
            $data['password'] = Hash::make($data['password']);

            $user = User::create($data);

            return response()->json([
                'message' => 'User created successfully',
                'data' => $user
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $user = User::query()
                ->where('id', $id)
                ->orWhere('phone', $id)
                ->orWhere('email', $id)
                ->first();

            if (empty($user)) {
                return response()->json([
                    'message' => 'User not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular user',
                'data' => $user
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateUserRequest $request, $id)
    {
        try {
            $user = User::query()
                ->where('id', $id)
                ->orWhere('phone', $id)
                ->orWhere('email', $id)
                ->first();

            if (empty($user)) {
                return response()->json([
                    'message' => 'User not found'
                ], 422);
            }

            $data = $request->validated();
            $data['password'] = Hash::make($data['password']);

            $user->update($data);

            return response()->json([
                'message' => 'User updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
