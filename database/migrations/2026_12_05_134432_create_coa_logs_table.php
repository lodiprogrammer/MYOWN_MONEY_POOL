<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('coa_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('coa_id')
                ->constrained('coas')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('household_group_id')->nullable()->index();

            // WAJIB nullable — CLI/queue/seeder tidak ada user login
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('action', 20);            // created / updated / deleted
            $table->json('changes')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['coa_id', 'created_at']);
            $table->index(['household_group_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coa_logs');
    }
};
