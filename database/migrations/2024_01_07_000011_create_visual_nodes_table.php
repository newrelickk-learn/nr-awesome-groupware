<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visual_nodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_id')->constrained('visual_boards')->cascadeOnDelete();
            $table->string('type')->default('sticky'); // 'sticky','text','shape'
            $table->text('content')->nullable();
            $table->string('color')->default('#fef08a');
            $table->integer('x')->default(0);
            $table->integer('y')->default(0);
            $table->integer('width')->default(1);
            $table->integer('height')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visual_nodes');
    }
};
