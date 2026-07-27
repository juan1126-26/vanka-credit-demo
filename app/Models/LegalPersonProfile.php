<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['applicant_id', 'business_name', 'phone'])]
class LegalPersonProfile extends Model
{
    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }
}
