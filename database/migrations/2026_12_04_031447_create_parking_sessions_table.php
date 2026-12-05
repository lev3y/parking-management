<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('parking_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('plate_number');

            $table->foreignId('pricing_version_id')
                ->constrained('pricing_versions')
                ->restrictOnDelete();
            $table->foreignId('pricing_version_rule_id')
                ->nullable()
                ->constrained('pricing_version_rules')
                ->restrictOnDelete();

            $table->timestamp('entry_time');
            $table->timestamp('exit_time')->nullable();

            $table->foreignId('entry_handle_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('exit_handle_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->decimal('total_charges', 10, 2)->nullable();
            $table->string('payment_method')->nullable();
            $table->string('payment_status')->default('Pending');

            $table->text('note')->nullable();
            $table->timestamps();

            $table->index('plate_number');
            $table->index('exit_time');

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });

        // Make sure no duplicated plate number with active session at a time
        DB::statement("
            CREATE UNIQUE INDEX unique_active_plate
            ON parking_sessions (plate_number)
            WHERE exit_time IS NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS unique_active_plate');
        Schema::dropIfExists('parking_sessions');
    }
};
