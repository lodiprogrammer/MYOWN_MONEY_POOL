<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('account_mutations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('household_group_id')->default(1)->index();
            $table->string('voucher_number', 50)->nullable()->index();
            $table->date('date')->index();
            $table->text('note')->nullable();
            $table->unsignedBigInteger('total')->default(0);
            $table->string('status', 20)->default('draft')->index(); // draft | posted
            $table->unsignedBigInteger('posted_by')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['household_group_id', 'date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_mutations');
    }
};
