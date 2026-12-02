
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_type_rates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('residence_id')
                ->constrained('residences')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('room_type_id');
            $table->unsignedBigInteger('rate_plan_id');

            $table->decimal('price_per_night', 12, 2);

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->unsignedSmallInteger('min_nights')->default(1);
            $table->unsignedSmallInteger('max_nights')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestampsTz();

            $table->foreign(['residence_id', 'room_type_id'])
                ->references(['residence_id', 'id'])
                ->on('room_types')
                ->cascadeOnDelete();

            $table->foreign(['residence_id', 'rate_plan_id'])
                ->references(['residence_id', 'id'])
                ->on('rate_plans')
                ->cascadeOnDelete();

            $table->index(['residence_id', 'room_type_id', 'is_active']);
            $table->index(['residence_id', 'rate_plan_id', 'is_active']);
            $table->index(['start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_type_rates');
    }
};
