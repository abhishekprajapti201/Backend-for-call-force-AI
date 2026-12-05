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
    Schema::create('credit_packages', function (Blueprint $table) {
        $table->id();

        $table->string('name');
        $table->text('description')->nullable();

        $table->unsignedInteger('credits');
        $table->unsignedInteger('bonus_credits')->default(0);

        $table->decimal('price', 12, 2);
        $table->string('currency', 3)->default('INR');

        $table->enum('status', ['active', 'inactive'])
            ->default('active');

        $table->timestamps();
        $table->softDeletes();

        $table->index(['status', 'created_at']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credit_packages');
    }
};
