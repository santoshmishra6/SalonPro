<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('salon_id')
                ->constrained('salons')
                ->cascadeOnDelete();

            $table->string('branch_name', 150);
            $table->string('branch_code', 50);

            $table->string('phone', 20)->nullable();

            $table->string('address', 255)->nullable();
            $table->string('city', 100)->nullable();

            $table->string('timezone', 60)->default('Asia/Kolkata');

            $table->boolean('is_main')->default(false);

            $table->string('status', 30)->default('active');

            $table->timestamps();

            $table->unique(['salon_id', 'branch_code']);
            $table->index(['salon_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};