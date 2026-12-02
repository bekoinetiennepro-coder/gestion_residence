
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amenities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('residence_id')
                ->constrained('residences')
                ->cascadeOnDelete();

            $table->string('name', 120);
            $table->string('code', 50);
            $table->string('category', 80)->nullable();

            $table->text('description')->nullable();
            $table->string('icon', 100)->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestampsTz();

            $table->unique(['residence_id', 'code']);
            $table->unique(['residence_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amenities');
    }
};
