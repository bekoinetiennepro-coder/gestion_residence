<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('residence_status_histories', function (Blueprint $table) {
            $table->id();

            // Résidence concernée
            $table->foreignId('residence_id')
                ->constrained('residences')
                ->restrictOnDelete();

            // Administrateur ayant pris la décision
            $table->foreignId('admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Ancien et nouveau statuts
            $table->string('old_status', 30)->nullable();
            $table->string('new_status', 30);

            // Motif de refus ou commentaire administratif
            $table->text('reason')->nullable();

            // Date de la décision
            $table->timestampTz('decided_at');

            $table->timestampsTz();

            $table->index(['residence_id', 'decided_at']);
            $table->index('admin_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('residence_status_histories');
    }
};
