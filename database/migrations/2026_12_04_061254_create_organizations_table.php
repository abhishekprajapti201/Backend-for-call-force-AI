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
    Schema::create('organizations', function (Blueprint $table) {
        $table->id();

        $table->string('name');
        $table->string('email')->unique();
        $table->string('phone')->nullable();
        $table->string('contact_person')->nullable();

        $table->string('status')->default('active')->index();

        $table->boolean('sms_enabled')->default(false);
        $table->boolean('call_transfer_enabled')->default(false);
        $table->boolean('caller_memory_enabled')->default(false);

        $table->text('address')->nullable();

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
        Schema::dropIfExists('organizations');
    }
};
