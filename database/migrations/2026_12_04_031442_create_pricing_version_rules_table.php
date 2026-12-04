<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pricing_version_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pricing_version_id')
                ->constrained('pricing_versions')
                ->restrictOnDelete();

            $table->string('category');
            $table->decimal('first_two_hours_rate', 10, 2);
            $table->decimal('subsequent_hour_rate', 10, 2);
            $table->decimal('max_daily_rate', 10, 2);

            $table->timestamp('created_at')->useCurrent();

            // Prevent duplicated pricing version id and category combination
            $table->unique(['pricing_version_id', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_version_rules');
    }
};
