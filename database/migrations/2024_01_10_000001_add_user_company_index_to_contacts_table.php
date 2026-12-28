<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 取引先ごとのコンタクト数の集計用
        Schema::table('contacts', function (Blueprint $table) {
            $table->index(['user_id', 'company']);
        });
    }

    public function down(): void
    {
        // MySQL は外部キー用のインデックスを上の複合インデックスで代用するため、先に単独のものを作り直す
        Schema::table('contacts', function (Blueprint $table) {
            $table->index('user_id', 'contacts_user_id_foreign');
        });
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'company']);
        });
    }
};
