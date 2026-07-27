<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('credit_applications', function (Blueprint $table): void {
            $table->unsignedBigInteger('approved_amount')->nullable()->after('estimated_monthly_payment');
            $table->unsignedSmallInteger('approved_term_months')->nullable()->after('approved_amount');
            $table->decimal('approved_monthly_rate', 5, 2)->nullable()->after('approved_term_months');
            $table->text('analyst_note')->nullable()->after('approved_monthly_rate');
            $table->foreignId('decided_by')->nullable()->after('analyst_note')->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable()->after('decided_by');
        });
    }

    public function down(): void
    {
        Schema::table('credit_applications', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('decided_by');
            $table->dropColumn([
                'approved_amount',
                'approved_term_months',
                'approved_monthly_rate',
                'analyst_note',
                'decided_at',
            ]);
        });
    }
};
