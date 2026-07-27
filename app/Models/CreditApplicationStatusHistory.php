<?php

namespace App\Models;

use App\Enums\CreditApplicationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'credit_application_id',
    'user_id',
    'previous_status',
    'new_status',
    'note',
])]
class CreditApplicationStatusHistory extends Model
{
    protected function casts(): array
    {
        return [
            'previous_status' => CreditApplicationStatus::class,
            'new_status' => CreditApplicationStatus::class,
        ];
    }

    public function creditApplication(): BelongsTo
    {
        return $this->belongsTo(CreditApplication::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
