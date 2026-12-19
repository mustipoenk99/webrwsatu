<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\Role;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()->with(['role', 'rt'])->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $user = new User(['is_active' => true]);
        $roles = Role::query()->orderBy('id')->get();
        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();

        return view('admin.users.create', compact('user', 'roles', 'daftarRt'));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        // Kosongkan rt_id jika bukan Ketua RT
        $roleSlug = Role::query()->where('id', $data['role_id'])->value('slug');
        if ($roleSlug !== Role::KETUA_RT) {
            $data['rt_id'] = null;
        }

        User::create($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun operator baru berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        $roles = Role::query()->orderBy('id')->get();
        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();

        return view('admin.users.edit', compact('user', 'roles', 'daftarRt'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $isActive = $request->boolean('is_active');

        // Lindungi Super Admin yang sedang login agar tidak menonaktifkan akunnya sendiri
        if ((int) $user->id === (int) Auth::id() && !$isActive) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $roleSlug = Role::query()->where('id', $data['role_id'])->value('slug');
        if ($roleSlug !== Role::KETUA_RT) {
            $data['rt_id'] = null;
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $data['is_active'] = $isActive;
        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data akun operator berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ((int) $user->id === (int) Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun operator berhasil dihapus.');
    }
}
