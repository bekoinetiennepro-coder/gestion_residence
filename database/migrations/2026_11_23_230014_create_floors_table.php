
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('floors', function (Blueprint $table) {
            $table->id();

            $table->foreignId('residence_id')
                ->constrained('residences')
                ->cascadeOnDelete();

            $table->foreignId('building_id');

            $table->string('name', 100);
            $table->string('code', 30);
            $table->integer('level_number')->default(0);

            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestampsTz();

            $table->unique(['building_id', 'code']);
            $table->unique(['residence_id', 'building_id', 'id']);

            $table->foreign(['residence_id', 'building_id'])
                ->references(['residence_id', 'id'])
                ->on('buildings')
                ->cascadeOnDelete();

            $table->index(['residence_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('floors');
    }
};
