<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'mri_request_id',
    'old_status',
    'new_status',
    'changed_by_user_id',
    'change_note',
])]
class RequestStatusHistory extends Model
{
    use HasFactory;

    public function mriRequest(): BelongsTo
    {
        return $this->belongsTo(MriRequest::class);
    }

    public function changedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }
}
