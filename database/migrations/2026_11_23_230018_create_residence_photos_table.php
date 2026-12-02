
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('residence_photos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('residence_id')
                ->constrained('residences')
                ->cascadeOnDelete();

            $table->string('path', 500);
            $table->string('caption', 180)->nullable();
            $table->boolean('is_cover')->default(false);
            $table->unsignedInteger('position')->default(0);

            $table->timestampsTz();

            $table->index(['residence_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('residence_photos');
    }
};
