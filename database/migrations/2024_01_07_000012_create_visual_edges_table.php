<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visual_edges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_id')->constrained('visual_boards')->cascadeOnDelete();
            $table->foreignId('source_node_id')->constrained('visual_nodes')->cascadeOnDelete();
            $table->foreignId('target_node_id')->constrained('visual_nodes')->cascadeOnDelete();
            $table->string('label')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visual_edges');
    }
};
