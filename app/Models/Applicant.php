<?php

namespace App\Models;

use App\Enums\PersonType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['person_type', 'email', 'document_number', 'nit'])]
class Applicant extends Model
{
    protected function casts(): array
    {
        return [
            'person_type' => PersonType::class,
        ];
    }

    public function naturalProfile(): HasOne
    {
        return $this->hasOne(NaturalPersonProfile::class);
    }

    public function legalProfile(): HasOne
    {
        return $this->hasOne(LegalPersonProfile::class);
    }

    public function creditApplications(): HasMany
    {
        return $this->hasMany(CreditApplication::class);
    }
}
