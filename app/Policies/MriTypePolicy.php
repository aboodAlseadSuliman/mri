<?php

namespace App\Policies;

use App\Models\MriType;
use App\Models\User;

class MriTypePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    /**
     * الممرض لا يطّلع على إدارة الأنواع (تبقى متاحة كقائمة اختيار فقط داخل النموذج).
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'archive';
    }

    public function view(User $user, MriType $mriType): bool
    {
        return $user->role === 'archive';
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, MriType $mriType): bool
    {
        return false;
    }

    public function delete(User $user, MriType $mriType): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
