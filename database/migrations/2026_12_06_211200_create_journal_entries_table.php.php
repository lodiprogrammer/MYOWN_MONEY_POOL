<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('household_group_id')->default(1)->index();
            $table->foreignId('account_mutation_id')
                ->constrained('account_mutations')
                ->cascadeOnDelete();
            $table->string('number', 50)->index();
            $table->date('date')->index();
            $table->unsignedBigInteger('coa_id')->index();
            $table->string('description', 255)->nullable();
            $table->unsignedBigInteger('debit')->default(0);
            $table->unsignedBigInteger('credit')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->index(['household_group_id', 'coa_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
    }
};
