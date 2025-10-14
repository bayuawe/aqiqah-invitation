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
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('name');
            $table->string('image')->nullable()->default(null);
            $table->date('event_date');
            $table->time('event_time');
            $table->string('location'); // alamat manual
            $table->text('google_maps_embed')->nullable(); // URL atau iframe embed Google Maps
            $table->string('song');
            $table->longText('message')->nullable();
            $table->longText('thankyou_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
