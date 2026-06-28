<?php

namespace App\Policies;

use App\Models\MriRequest;
use App\Models\User;

class MriRequestPolicy
{
    /**
     * المدير يملك كل الصلاحيات.
     */
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['nurse', 'archive', 'radiologist'], true);
    }

    public function view(User $user, MriRequest $request): bool
    {
        return in_array($user->role, ['nurse', 'archive', 'radiologist'], true);
    }

    /**
     * استقبال الطلب: الممرض فقط (إضافة للمدير).
     */
    public function create(User $user): bool
    {
        return $user->role === 'nurse';
    }

    /**
     * تعديل الطلب وتغيير حالته: الأرشفة (إضافة للمدير) — وليس الممرض.
     */
    public function update(User $user, MriRequest $request): bool
    {
        return $user->role === 'archive';
    }

    /**
     * إنهاء الطلب (تم التنفيذ): الطبيب المنفّذ فقط (إضافة للمدير)،
     * ولا يُسمح بذلك إلا إذا كان الطلب مقبولاً وبانتظار التنفيذ.
     */
    public function complete(User $user, MriRequest $request): bool
    {
        return $user->role === 'radiologist'
            && $request->request_status === MriRequest::STATUS_ACCEPTED;
    }

    public function delete(User $user, MriRequest $request): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function restore(User $user, MriRequest $request): bool
    {
        return false;
    }

    public function forceDelete(User $user, MriRequest $request): bool
    {
        return false;
    }
}
