<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**E
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pricing_versions', function (Blueprint $table) {
            $table->id();
            $table->string('version_name');
            $table->text('change_summary')->nullable();
            $table->boolean('is_current')->default(false);
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_versions');
    }
};
