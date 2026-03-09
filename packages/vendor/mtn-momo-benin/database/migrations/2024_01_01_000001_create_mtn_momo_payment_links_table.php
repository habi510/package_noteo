<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mtn_momo_payment_links', function (Blueprint $table) {
            $table->id();
            $table->string('token', 64)->unique();
            $table->string('nom');
            $table->string('prenom');
            $table->decimal('montant', 15, 2);
            $table->json('services')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_used')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mtn_momo_payment_links');
    }
};
