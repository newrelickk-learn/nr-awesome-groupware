<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('web_database_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('database_id')->constrained('web_databases')->cascadeOnDelete();
            $table->json('data'); // {field_name: value} のKVストア
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('web_database_records');
    }
};
