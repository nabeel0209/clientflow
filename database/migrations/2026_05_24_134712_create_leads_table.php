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
    Schema::create('leads', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->enum('source', ['website', 'referral', 'social_media', 'cold_call', 'other'])->default('other');
        $table->enum('status', ['new', 'contacted', 'negotiation', 'converted', 'lost'])->default('new');
        $table->decimal('expected_value', 10, 2)->nullable();
        $table->foreignId('customer_id')->nullable()->constrained()->onDelete('set null');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
