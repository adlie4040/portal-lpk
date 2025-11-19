<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRoleRequest;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Models\UserRole;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    public function index()
    {
        $data = UserRole::with(['user','role'])->paginate(20);
        return view('admin.user_roles.index', compact('data'));
    }

    public function create()
    {
        $users = User::all();
        $roles = Role::all();
        return view('admin.user_roles.create', compact('users','roles'));
    }

    public function store(StoreUserRoleRequest $request)
    {
        UserRole::create($request->validated());
        return redirect()->route('admin.user-role.index')->with('success', 'Role user berhasil ditambahkan.');
    }

    public function show(UserRole $userRole)
    {
        return view('admin.user_roles.show', compact('userRole'));
    }

    public function edit(UserRole $userRole)
    {
        $users = User::all();
        $roles = Role::all();
        return view('admin.user_roles.edit', compact('userRole','users','roles'));
    }

    public function update(UpdateUserRoleRequest $request, UserRole $userRole)
    {
        $userRole->update($request->validated());
        return redirect()->route('admin.user-role.index')->with('success', 'Role user berhasil diperbarui.');
    }

    public function destroy(UserRole $userRole)
    {
        $userRole->delete();
        return back()->with('success', 'Role user berhasil dihapus.');
    }
}
