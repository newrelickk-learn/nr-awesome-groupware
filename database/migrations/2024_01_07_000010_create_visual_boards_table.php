<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visual_boards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('template')->default('blank'); // 'blank','kpt','brainstorm','roadmap'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visual_boards');
    }
};
