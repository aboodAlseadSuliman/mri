<?php

namespace App\Policies;

use App\Models\RequestStatusHistory;
use App\Models\User;

class RequestStatusHistoryPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    /**
     * سجل حالات المرضى: الأرشفة فقط (إضافة للمدير) — الممرض لا يطّلع عليه.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'archive';
    }

    public function view(User $user, RequestStatusHistory $history): bool
    {
        return $user->role === 'archive';
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, RequestStatusHistory $history): bool
    {
        return false;
    }

    public function delete(User $user, RequestStatusHistory $history): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
