<?php

namespace App\Models;

use App\Enums\CreditApplicationStatus;
use App\Enums\PersonType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'applicant_id',
    'person_type',
    'requested_amount',
    'term_months',
    'credit_purpose',
    'status',
    'estimated_monthly_payment',
    'approved_amount',
    'approved_term_months',
    'approved_monthly_rate',
    'analyst_note',
    'decided_by',
    'decided_at',
    'active_draft_key',
    'submitted_at',
])]
class CreditApplication extends Model
{
    protected function casts(): array
    {
        return [
            'person_type' => PersonType::class,
            'status' => CreditApplicationStatus::class,
            'approved_monthly_rate' => 'decimal:2',
            'decided_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(CreditApplicationStatusHistory::class)->latest();
    }

    public function decisionUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
