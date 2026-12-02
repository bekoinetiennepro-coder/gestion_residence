<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rate_plans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('residence_id')
                ->constrained('residences')
                ->cascadeOnDelete();

            $table->string('name', 120);
            $table->string('code', 50);
            $table->text('description')->nullable();

            $table->boolean('is_refundable')->default(true);
            $table->boolean('is_active')->default(true);

            $table->timestampsTz();

            $table->unique(['residence_id', 'code']);
            $table->unique(['residence_id', 'id']);
            $table->index(['residence_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rate_plans');
    }
};
