<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $roles = Role::pluck('name', 'id');
        $users = User::get();
        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::select('id', 'name')->get();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|regex:/^[0-9+]*$/|max:15',
            'role_ids' => 'required|array',
            'role_ids.*' => 'exists:roles,id',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->phone = $request->phone;
        $user->role = $request->role;
        $user->save();
        if ($request->has('role_ids')) {
            $user->roles()->sync($request->role_ids);
        }
        return redirect()->route('users.index')->with('success', 'Data Stored Successfully');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $roles = Role::all();
        $user = User::findOrFail($id);
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:15',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->save();
        if ($request->has('role_ids')) {
            $user->roles()->sync($request->role_ids);
        }
        return redirect()->route('users.index')->with('success', 'User Updated Successfully');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        if($roles = $user->roles()->exists()){
            $user->roles()->detach();
        }
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User Deleted Successfully');
    }
}
