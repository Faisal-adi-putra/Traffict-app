<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('social_stats', function (Blueprint $table) {
    $table->id();
    $table->foreignId('social_account_id')->constrained()->cascadeOnDelete();
    $table->date('date');
    $table->integer('followers')->default(0);
    $table->integer('likes')->default(0);
    $table->integer('comments')->default(0);
    $table->integer('shares')->default(0);
    $table->integer('reach')->default(0);
    $table->integer('impressions')->default(0);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_stats');
    }
};
