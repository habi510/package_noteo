<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mtn_momo_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('reference_id')->unique();
            $table->string('payment_link_token', 64)->nullable()->index();
            $table->string('phone_number', 20);
            $table->decimal('amount', 15, 2);
            $table->string('currency', 10)->default('XOF');
            $table->string('payer_name')->nullable();
            $table->string('payer_firstname')->nullable();
            $table->json('services')->nullable();
            $table->string('platform', 50)->default('MTN');
            $table->enum('status', ['PENDING', 'SUCCESSFUL', 'FAILED'])->default('PENDING');
            $table->json('mtn_response')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->foreign('payment_link_token')
                ->references('token')
                ->on('mtn_momo_payment_links')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mtn_momo_transactions');
    }
};
