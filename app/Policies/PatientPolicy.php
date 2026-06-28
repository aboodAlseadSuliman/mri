<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;

class PatientPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['nurse', 'archive'], true);
    }

    public function view(User $user, Patient $patient): bool
    {
        return in_array($user->role, ['nurse', 'archive'], true);
    }

    /**
     * يحتاج الممرض لإنشاء مريض جديد عند استقبال الطلب.
     */
    public function create(User $user): bool
    {
        return $user->role === 'nurse';
    }

    public function update(User $user, Patient $patient): bool
    {
        return false;
    }

    public function delete(User $user, Patient $patient): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
