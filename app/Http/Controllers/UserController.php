<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function authorizeAdmin()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
    }

    public function userData(Request $request)
    {
        $this->authorizeAdmin();

        $search = $request->query('search');
        $showAll = $request->filled('show_all');

        $query = User::when($search, function ($query, $value) {
            $query->where(function ($sub) use ($value) {
                $sub->where('name', 'like', "%{$value}%")
                    ->orWhere('email', 'like', "%{$value}%");
            });
        })->orderBy('id', 'asc');

        $users = $showAll ? $query->get() : $query->paginate(12);

        $totalUsers = User::count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalPeserta = User::where('role', '!=', 'admin')->count();

        return view('admin.users', compact(
            'users',
            'search',
            'showAll',
            'totalUsers',
            'totalAdmin',
            'totalPeserta'
        ));
    }

    public function createUser()
    {
        $this->authorizeAdmin();

        return view('admin.user-create');
    }

    public function storeUser(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.users')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function editUser(User $user)
    {
        $this->authorizeAdmin();

        return view('admin.user-edit', compact('user'));
    }

    public function showUser(User $user)
    {
        $this->authorizeAdmin();

        $totalAbsensi = $user->attendances()->count();
        $totalHadir = $user->attendances()->where('status', 'hadir')->count();
        $totalTerlambat = $user->attendances()->where('status', 'terlambat')->count();
        $totalIzin = $user->attendances()->where('status', 'izin')->count();
        $totalSakit = $user->attendances()->where('status', 'sakit')->count();
        $recentAttendances = $user->attendances()->orderByDesc('tanggal')->take(5)->get();

        return view('admin.user-show', compact(
            'user',
            'totalAbsensi',
            'totalHadir',
            'totalTerlambat',
            'totalIzin',
            'totalSakit',
            'recentAttendances'
        ));
    }

    public function updateUser(Request $request, User $user)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('admin.users')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function deleteUser(User $user)
    {
        $this->authorizeAdmin();

        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users')
                ->with('error', 'Anda tidak dapat menghapus pengguna yang sedang login.');
        }

        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
