
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('residences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('owner_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('name', 180);
            $table->string('code', 50);

            $table->string('type', 40);
            $table->text('description')->nullable();

            $table->string('email', 190)->nullable();
            $table->string('phone', 30)->nullable();

            $table->string('country', 100)->default("Côte d'Ivoire");
            $table->string('city', 120);
            $table->string('district', 120)->nullable();
            $table->text('address')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->char('currency', 3)->default('XOF');

            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();

            $table->string('status', 30)->default('draft');

            $table->timestampTz('validated_at')->nullable();

            $table->timestampsTz();
            $table->softDeletesTz();

            $table->unique(['owner_id', 'code']);

            $table->index('status');
            $table->index('type');
            $table->index('city');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('residences');
    }
};
