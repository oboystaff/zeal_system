<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\User\UpdateUserRequest;
use App\Http\Requests\Web\User\CreateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;


class UserController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('users.view')) {
            abort(403, 'Unauthorized action.');
        }

        $users = User::orderBy('created_at', 'DESC')->get();

        return view('users.index')->with([
            'users' => $users
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('users.create')) {
            abort(403, 'Unauthorized action.');
        }

        $roles = Role::get();

        return view('users.create')->with([
            'roles' => $roles
        ]);
    }

    public function store(CreateUserRequest $request)
    {
        try {
            $data = $request->validated();
            $data['password'] = Hash::make($data['password']);

            $user = User::create($data);

            $user->roles()->sync($request->validated('role'));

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
        if (!auth()->user()->can('users.update')) {
            abort(403, 'Unauthorized action.');
        }

        $roles = Role::orderBy('name', 'ASC')->get();

        return view('users.edit')->with([
            'user' => $user,
            'roles' => $roles,
            'userRole' => $user->roles()->pluck('id')->toArray()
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

            $user->roles()->sync($request->validated('role'));

            return redirect()->route('users.index')->with('status', 'User account updated successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
