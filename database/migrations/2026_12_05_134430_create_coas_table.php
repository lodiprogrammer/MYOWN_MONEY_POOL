<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('coas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('household_group_id')->default(1)->index();
            $table->string('number', 32);
            $table->string('name', 150);
            $table->string('type', 20)->default('asset');          // asset, liability, equity, income, expense
            $table->string('normal_balance', 10)->default('debit'); // debit, credit
            $table->unsignedTinyInteger('group_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['household_group_id', 'number']);
            $table->index(['household_group_id', 'type', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coas');
    }
};
