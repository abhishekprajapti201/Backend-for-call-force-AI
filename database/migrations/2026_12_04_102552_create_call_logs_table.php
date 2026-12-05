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
    Schema::create('call_logs', function (Blueprint $table) {
        $table->id();

        $table->foreignId('organization_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->foreignId('agent_id')
            ->nullable()
            ->constrained()
            ->nullOnDelete();

        $table->string('call_id')->unique();
        $table->string('phone_number');
        $table->enum('call_type', ['inbound', 'outbound']);
        $table->enum('status', ['completed', 'failed', 'no_answer']);

        $table->unsignedInteger('duration')->default(0);

        $table->decimal('company_cost', 12, 2)->default(0);
        $table->decimal('charged_amount', 12, 2)->default(0);
        $table->decimal('profit', 12, 2)->default(0);

        $table->timestamp('called_at');

        $table->timestamps();

        $table->index(['organization_id', 'called_at']);
        $table->index(['status', 'called_at']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('call_logs');
    }
};
