<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 名簿情報（社内ディレクトリで共有される想定）
            $table->string('employee_number')->nullable()->after('phone');
            $table->string('job_title')->nullable()->after('employee_number');
            $table->string('extension')->nullable()->after('job_title');
            $table->date('hired_at')->nullable()->after('extension');

            // 個人情報（本来は本人と管理者のみ参照・編集できるべき項目）
            $table->string('mobile_phone')->nullable()->after('hired_at');
            $table->string('address')->nullable()->after('mobile_phone');
            $table->date('birth_date')->nullable()->after('address');
            $table->string('emergency_contact_name')->nullable()->after('birth_date');
            $table->string('emergency_contact_relation')->nullable()->after('emergency_contact_name');
            $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_relation');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'employee_number', 'job_title', 'extension', 'hired_at',
                'mobile_phone', 'address', 'birth_date',
                'emergency_contact_name', 'emergency_contact_relation', 'emergency_contact_phone',
            ]);
        });
    }
};
