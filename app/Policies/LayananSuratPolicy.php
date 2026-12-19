<?php

namespace App\Policies;

use App\Models\LayananSurat;
use App\Models\User;

class LayananSuratPolicy
{
    /**
     * Semua role admin (Super Admin, Pengurus RW, Ketua RT) boleh membuka daftar pengajuan surat.
     */
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isPengurus() || $user->isKetuaRt();
    }

    /**
     * Ketua RT hanya boleh melihat detail pengajuan surat dari warga di RT miliknya.
     */
    public function view(User $user, LayananSurat $surat): bool
    {
        if ($user->isSuperAdmin() || $user->isPengurus()) {
            return true;
        }

        return $user->isKetuaRt() && $user->rt_id !== null && (int) $user->rt_id === (int) $surat->rt_id;
    }

    /**
     * Verifikasi tingkat RT (setujui/tolak pengajuan berstatus pending_rt).
     */
    public function verifyRt(User $user, LayananSurat $surat): bool
    {
        if ($surat->status !== 'pending_rt') {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isKetuaRt() && $user->rt_id !== null && (int) $user->rt_id === (int) $surat->rt_id;
    }

    /**
     * Proses penerbitan nomor surat dan penyelesaian di tingkat RW.
     */
    public function processRw(User $user, LayananSurat $surat): bool
    {
        if (!in_array($surat->status, ['disetujui_rt', 'diproses_rw'], true)) {
            return false;
        }

        return $user->isSuperAdmin() || $user->isPengurus();
    }

    /**
     * Warga hanya boleh mencetak surat miliknya sendiri jika status sudah 'selesai'.
     */
    public function printOwn(User $user, LayananSurat $surat): bool
    {
        if ($this->view($user, $surat)) {
            return true;
        }

        return $surat->user_id !== null
            && (int) $surat->user_id === (int) $user->id
            && $surat->status === 'selesai';
    }
}
