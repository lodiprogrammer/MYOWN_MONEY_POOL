<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('account_mutation_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_mutation_id')
                ->constrained('account_mutations')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('coa_id')->index();
            $table->string('account_number', 32);
            $table->string('account_name', 150);
            $table->string('description', 255)->nullable();
            $table->unsignedBigInteger('debit')->default(0);
            $table->unsignedBigInteger('credit')->default(0);
            $table->timestamps();

            $table->index(['coa_id', 'account_mutation_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_mutation_details');
    }
};
