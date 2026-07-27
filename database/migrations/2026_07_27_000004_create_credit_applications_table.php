<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credit_applications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('applicant_id')->constrained()->cascadeOnDelete();
            $table->string('person_type', 20);
            $table->unsignedBigInteger('requested_amount')->nullable();
            $table->unsignedSmallInteger('term_months')->nullable();
            $table->text('credit_purpose')->nullable();
            $table->string('status', 20);
            $table->unsignedBigInteger('estimated_monthly_payment')->nullable();
            $table->string('active_draft_key')->nullable()->unique();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['applicant_id', 'status']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credit_applications');
    }
};
