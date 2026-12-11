<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a filterable list of users.
     */
    public function index(Request $request): View
    {
        $role = $request->query('role');
        $search = trim((string) $request->query('search', ''));

        $users = User::query()
            ->when(
                $role && array_key_exists($role, User::ROLES),
                fn ($query) => $query->where('role', $role)
            )
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('identity_number', 'like', "%{$search}%");
                });
            })
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'role', 'search'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user account.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'identity_number' => ['nullable', 'string', 'max:30'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'role' => ['required', Rule::in(array_keys(User::ROLES))],
                'password' => ['required', 'string', 'min:6', 'confirmed'],
                'is_active' => ['nullable', 'boolean'],
            ],
            [
                'name.required' => 'Nama lengkap wajib diisi.',
                'identity_number.max' => 'NIM / NIP maksimal 30 karakter.',
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'email.unique' => 'Alamat email ini sudah digunakan.',
                'role.required' => 'Peran pengguna wajib dipilih.',
                'role.in' => 'Peran pengguna tidak valid.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min' => 'Kata sandi minimal 6 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            ]
        );

        User::create([
            'name' => $validated['name'],
            'identity_number' => $validated['identity_number'] ?? null,
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => $validated['password'],
            'is_active' => $request->boolean('is_active', true),
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun pengguna baru berhasil dibuat.');
    }

    /**
     * Show the form for editing an existing user.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update an existing user and optionally reset their password.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'identity_number' => ['nullable', 'string', 'max:30'],
                'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
                'role' => ['required', Rule::in(array_keys(User::ROLES))],
                'password' => ['nullable', 'string', 'min:6', 'confirmed'],
                'is_active' => ['nullable', 'boolean'],
            ],
            [
                'name.required' => 'Nama lengkap wajib diisi.',
                'identity_number.max' => 'NIM / NIP maksimal 30 karakter.',
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'email.unique' => 'Alamat email ini sudah digunakan pengguna lain.',
                'role.required' => 'Peran pengguna wajib dipilih.',
                'role.in' => 'Peran pengguna tidak valid.',
                'password.min' => 'Kata sandi baru minimal 6 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            ]
        );

        $isSelf = $user->id === Auth::id();
        $isActive = $request->boolean('is_active');

        if ($isSelf && ! $isActive) {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        if ($isSelf && $validated['role'] !== User::ROLE_ADMIN) {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri dari Administrator.');
        }

        $payload = [
            'name' => $validated['name'],
            'identity_number' => $validated['identity_number'] ?? null,
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $isActive,
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $user->update($payload);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    /**
     * Toggle active/inactive status for a user account.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        $stateLabel = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akun {$user->name} berhasil {$stateLabel}.");
    }

    /**
     * Reset a user's password directly from the user management list.
     */
    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate(
            [
                'password' => ['required', 'string', 'min:6', 'confirmed'],
            ],
            [
                'password.required' => 'Kata sandi baru wajib diisi.',
                'password.min' => 'Kata sandi baru minimal 6 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            ]
        );

        $user->update(['password' => $validated['password']]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Kata sandi untuk {$user->name} berhasil direset.");
    }

    /**
     * Delete a user account.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akun pengguna {$name} berhasil dihapus.");
    }
}
