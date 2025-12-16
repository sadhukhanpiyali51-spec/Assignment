<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\UpdateUserRequest;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:admin']);
    }

    public function index()
    {
        // eager load roles to avoid N+1
        $users = User::with('roles')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);
        $roles = \Spatie\Permission\Models\Role::all();
        return view('admin.users.edit', compact('user','roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        // authorize via policy
        $this->authorize('update', $user);

        // get validated data (may be missing keys if validation rules differ)
        $data = $request->validated();

        // fallback to request input or current value to avoid undefined index errors
        $name  = $data['name']  ?? $request->input('name')  ?? $user->name;
        $email = $data['email'] ?? $request->input('email') ?? $user->email;

        $user->update([
            'name'  => $name,
            'email' => $email,
        ]);

        // sync roles if provided (ensure roles is array)
        if ($request->filled('roles')) {
            $roles = is_array($request->input('roles')) ? $request->input('roles') : explode(',', $request->input('roles'));
            $user->syncRoles($roles);
        }

        return redirect()->route('admin.users.index')->with('success','Updated.');
    }

   public function destroy(User $user)
    {
        // Prevent deleting admin users
        if ($user->hasRole('admin')) {
            return redirect()
                ->back()
                ->with('error', 'Admin accounts cannot be deleted.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

}
