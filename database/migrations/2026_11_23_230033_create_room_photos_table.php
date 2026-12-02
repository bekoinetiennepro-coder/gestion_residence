
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_photos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('residence_id')
                ->constrained('residences')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('room_id');

            $table->string('path', 500);
            $table->string('caption', 180)->nullable();
            $table->boolean('is_cover')->default(false);
            $table->unsignedInteger('position')->default(0);

            $table->timestampsTz();

            $table->foreign(['residence_id', 'room_id'])
                ->references(['residence_id', 'id'])
                ->on('rooms')
                ->cascadeOnDelete();

            $table->index(['room_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_photos');
    }
};
