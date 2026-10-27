<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_boards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type')->default('personal'); // 'personal' or 'team'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_boards');
    }
};
