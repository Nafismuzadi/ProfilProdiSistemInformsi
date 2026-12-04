<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function view(User $user, User $model): bool
    {
        return $user->isSuperAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, User $model): Response
    {
        if (! $user->isSuperAdmin()) {
            return Response::deny();
        }

        // Super admin tidak boleh mengubah akunnya sendiri (mencegah lockout).
        if ($user->id === $model->id) {
            return Response::deny('Anda tidak dapat mengubah akun Anda sendiri.');
        }

        return Response::allow();
    }

    public function delete(User $user, User $model): Response
    {
        if (! $user->isSuperAdmin()) {
            return Response::deny();
        }

        // Super admin tidak boleh menghapus akunnya sendiri (mencegah lockout).
        if ($user->id === $model->id) {
            return Response::deny('Anda tidak dapat menghapus akun Anda sendiri.');
        }

        return Response::allow();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }
}
