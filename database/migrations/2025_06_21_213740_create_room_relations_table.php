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
        Schema::create('room_relations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_room_id'); // ID untuk ruangan gabungan (e.g., Ballroom)
            $table->unsignedBigInteger('component_room_id'); // ID untuk ruangan fisik (e.g., Meeting Room 2)
            $table->timestamps();

            $table->foreign('parent_room_id')->references('id')->on('rooms')->onDelete('cascade');
            $table->foreign('component_room_id')->references('id')->on('rooms')->onDelete('cascade');

            $table->unique(['parent_room_id', 'component_room_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_relations');
    }
};
