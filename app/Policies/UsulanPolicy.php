<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Usulan;

class UsulanPolicy
{
    /**
     * Semua operator resmi (Super Admin, Pengurus RW, Ketua RT) dapat melihat daftar usulan.
     */
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isPengurus() || $user->isKetuaRt();
    }

    /**
     * Super Admin & Pengurus melihat seluruh RW; Ketua RT terbatas di RT miliknya;
     * Warga hanya melihat usulan yang dia buat sendiri.
     */
    public function view(User $user, Usulan $usulan): bool
    {
        if ($user->isSuperAdmin() || $user->isPengurus()) {
            return true;
        }

        if ($user->isKetuaRt()) {
            return $user->rt_id !== null && (int) $user->rt_id === (int) $usulan->rt_id;
        }

        return (int) $usulan->user_id === (int) $user->id;
    }

    /**
     * Operator (Admin, Pengurus, Ketua RT) serta warga terdaftar boleh mengajukan usulan baru.
     */
    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isPengurus() || $user->isKetuaRt() || $user->isWarga();
    }

    /**
     * Pembaruan usulan diizinkan untuk Super Admin, Pengurus RW, atau Ketua RT wilayah terkait.
     */
    public function update(User $user, Usulan $usulan): bool
    {
        if ($user->isSuperAdmin() || $user->isPengurus()) {
            return true;
        }

        return $user->isKetuaRt() && $user->rt_id !== null && (int) $user->rt_id === (int) $usulan->rt_id;
    }

    /**
     * Penghapusan usulan hanya oleh Super Admin, Pengurus RW, atau Ketua RT pemilik wilayah.
     */
    public function delete(User $user, Usulan $usulan): bool
    {
        return $this->update($user, $usulan);
    }

    /**
     * Penetapan status verifikasi / prioritas tingkat RW khusus Super Admin & Pengurus RW.
     */
    public function verifyRw(User $user, Usulan $usulan): bool
    {
        return $user->isSuperAdmin() || $user->isPengurus();
    }
}
