<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\User\UpdateUserRequest;
use App\Http\Requests\Web\User\CreateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'DESC')->get();

        return view('users.index')->with([
            'users' => $users
        ]);
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(CreateUserRequest $request)
    {
        try {
            $data = $request->validated();
            $data['password'] = Hash::make($data['password']);

            User::create($data);

            return redirect()->route('users.index')->with('status', 'User account created successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show(User $user)
    {
        return view('users.show')->with([
            'user' => $user
        ]);
    }

    public function edit(User $user)
    {
        return view('users.edit')->with([
            'user' => $user
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        try {
            $data = $request->validated();

            if (empty($request->validated('password'))) {
                $data['password'] = $user->password;
            } else {
                $data['password'] = Hash::make($data['password']);
            }

            $user->update($data);

            return redirect()->route('users.index')->with('status', 'User account updated successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
