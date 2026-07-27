<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credit_application_status_histories', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('credit_application_id');
            $table->foreign('credit_application_id', 'credit_app_status_hist_app_fk')
                ->references('id')
                ->on('credit_applications')
                ->cascadeOnDelete();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('previous_status', 20);
            $table->string('new_status', 20);
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(
                ['credit_application_id', 'created_at'],
                'application_history_created_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credit_application_status_histories');
    }
};