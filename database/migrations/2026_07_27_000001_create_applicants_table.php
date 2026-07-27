<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicants', function (Blueprint $table): void {
            $table->id();
            $table->string('person_type', 20);
            $table->string('email');
            $table->string('document_number')->nullable();
            $table->string('nit')->nullable();
            $table->timestamps();

            $table->unique(['person_type', 'email', 'document_number'], 'applicants_natural_identity_unique');
            $table->unique(['person_type', 'email', 'nit'], 'applicants_legal_identity_unique');
            $table->index(['person_type', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
