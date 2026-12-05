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
    Schema::create('campaign_contacts', function (Blueprint $table) {
        $table->id();

        $table->foreignId('campaign_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->string('phone_number', 20);

        $table->enum('status', [
            'queued',
            'calling',
            'completed',
            'failed',
            'no_answer',
        ])->default('queued');

        $table->unsignedInteger('duration')->default(0);

        $table->decimal('company_cost', 12, 2)->default(0);
        $table->decimal('charged_amount', 12, 2)->default(0);

        $table->text('result')->nullable();
        $table->timestamp('called_at')->nullable();

        $table->timestamps();

        $table->unique(['campaign_id', 'phone_number']);
        $table->index(['campaign_id', 'status']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_contacts');
    }
};
