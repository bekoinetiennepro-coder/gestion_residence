
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_amenities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('residence_id')
                ->constrained('residences')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('room_id');
            $table->unsignedBigInteger('amenity_id');

            $table->timestampsTz();

            $table->unique(['room_id', 'amenity_id']);

            $table->foreign(['residence_id', 'room_id'])
                ->references(['residence_id', 'id'])
                ->on('rooms')
                ->cascadeOnDelete();

            $table->foreign(['residence_id', 'amenity_id'])
                ->references(['residence_id', 'id'])
                ->on('amenities')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_amenities');
    }
};
