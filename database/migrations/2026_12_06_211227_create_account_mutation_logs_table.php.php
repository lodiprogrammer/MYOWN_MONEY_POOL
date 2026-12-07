<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('account_mutation_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_mutation_id')->index();
            $table->unsignedBigInteger('household_group_id')->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('action', 20); // created, updated, posted, deleted
            $table->json('changes')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['account_mutation_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_mutation_logs');
    }
};
