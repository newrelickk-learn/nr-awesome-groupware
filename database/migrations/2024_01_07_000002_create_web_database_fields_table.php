<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('web_database_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('database_id')->constrained('web_databases')->cascadeOnDelete();
            $table->string('name');
            $table->string('label');
            $table->string('type'); // 'text','number','date','select','boolean'
            $table->json('options')->nullable(); // select の選択肢 ['opt1','opt2',...]
            $table->boolean('required')->default(false);
            $table->integer('position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('web_database_fields');
    }
};
