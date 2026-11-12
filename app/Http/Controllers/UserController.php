<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Plant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = User::with(['plant', 'department'])->withCount(['reportedTickets', 'assignments']);

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")
                  ->orWhere('nik', 'LIKE', "%{$s}%")
                  ->orWhere('username', 'LIKE', "%{$s}%")
                  ->orWhere('email', 'LIKE', "%{$s}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        $plants = Plant::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();

        return view('users.create', compact('plants', 'departments'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'nik' => 'required|string|unique:users,nik',
            'username' => 'required|string|unique:users,username',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => ['required', 'string', 'min:6'],
            'role' => 'required|in:operator,technician,admin',
            'plant_id' => 'nullable|exists:plants,id',
            'department_id' => 'nullable|exists:departments,id',
            'phone' => 'nullable|string',
        ]);

        $user = User::create([
            'nik' => $request->nik,
            'username' => $request->username,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'plant_id' => $request->plant_id,
            'department_id' => $request->department_id,
            'phone' => $request->phone,
            'is_active' => true,
        ]);

        AuditLog::log('create_user', $user, null, ['nik' => $user->nik, 'name' => $user->name, 'role' => $user->role], 'Penambahan akun pengguna baru');

        return redirect()->route('users.index')->with('success', "Pengguna {$user->name} berhasil ditambahkan!");
    }

    public function edit(User $user)
    {
        $this->authorizeAdmin();
        $plants = Plant::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();

        return view('users.edit', compact('user', 'plants', 'departments'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeAdmin();

        $request->validate([
            'nik' => "required|string|unique:users,nik,{$user->id}",
            'username' => "required|string|unique:users,username,{$user->id}",
            'name' => 'required|string|max:255',
            'email' => "required|string|email|max:255|unique:users,email,{$user->id}",
            'role' => 'required|in:operator,technician,admin',
            'plant_id' => 'nullable|exists:plants,id',
            'department_id' => 'nullable|exists:departments,id',
            'phone' => 'nullable|string',
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'nik' => $request->nik,
            'username' => $request->username,
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'plant_id' => $request->plant_id,
            'department_id' => $request->department_id,
            'phone' => $request->phone,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $old = $user->toArray();
        $user->update($data);

        AuditLog::log('update_user', $user, $old, $data, 'Pembaruan data pengguna');

        return redirect()->route('users.index')->with('success', "Akun {$user->name} berhasil diperbarui!");
    }

    private function authorizeAdmin()
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Akses terbatas untuk Administrator.');
        }
    }
}
