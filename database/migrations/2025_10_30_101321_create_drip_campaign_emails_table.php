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
        Schema::create('drip_campaign_emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drip_campaign_id')->constrained()->onDelete('cascade');
            $table->string('subject');
            $table->text('body');
            $table->integer('sequence_order')->default(1);
            $table->integer('delay_minutes')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drip_campaign_emails');
    }
};
