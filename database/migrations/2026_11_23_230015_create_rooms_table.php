
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();

            $table->foreignId('residence_id')
                ->constrained('residences')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('building_id')->nullable();
            $table->unsignedBigInteger('floor_id')->nullable();
            $table->unsignedBigInteger('room_type_id');

            $table->string('name', 120);
            $table->string('code', 50);

            $table->text('description')->nullable();

            $table->unsignedSmallInteger('capacity')->default(2);
            $table->unsignedSmallInteger('max_adults')->default(2);
            $table->unsignedSmallInteger('max_children')->default(0);

            $table->decimal('area', 8, 2)->nullable();

            $table->string('status', 30)->default('available');
            // available, occupied, cleaning, maintenance, inactive

            $table->boolean('is_active')->default(true);

            $table->timestampsTz();
            $table->softDeletesTz();

            $table->unique(['residence_id', 'code']);
            $table->unique(['residence_id', 'id']);

            $table->foreign(['residence_id', 'building_id'])
                ->references(['residence_id', 'id'])
                ->on('buildings')
                ->restrictOnDelete();

            $table->foreign(['residence_id', 'building_id', 'floor_id'])
                ->references(['residence_id', 'building_id', 'id'])
                ->on('floors')
                ->restrictOnDelete();

            $table->foreign(['residence_id', 'room_type_id'])
                ->references(['residence_id', 'id'])
                ->on('room_types')
                ->restrictOnDelete();

            $table->index(['residence_id', 'status']);
            $table->index(['residence_id', 'building_id']);
            $table->index(['residence_id', 'floor_id']);
            $table->index(['residence_id', 'room_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
