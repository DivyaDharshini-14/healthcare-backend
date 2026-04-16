<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            if (!Schema::hasColumn('doctors', 'email')) {
                $table->string('email')->unique()->nullable()->after('name');
            }
            if (!Schema::hasColumn('doctors', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (!Schema::hasColumn('doctors', 'department_id')) {
                $table->foreignId('department_id')->nullable()->constrained()->cascadeOnDelete()->after('phone');
            }
            if (!Schema::hasColumn('doctors', 'specialization')) {
                $table->string('specialization')->nullable()->after('department_id');
            }
            if (!Schema::hasColumn('doctors', 'is_on_duty')) {
                $table->boolean('is_on_duty')->default(false)->after('specialization');
            }
        });
    }

    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            if (Schema::hasColumn('doctors', 'is_on_duty')) {
                $table->dropColumn('is_on_duty');
            }
            if (Schema::hasColumn('doctors', 'specialization')) {
                $table->dropColumn('specialization');
            }
            if (Schema::hasColumn('doctors', 'department_id')) {
                $table->dropConstrainedForeignId('department_id');
            }
            if (Schema::hasColumn('doctors', 'phone')) {
                $table->dropColumn('phone');
            }
            if (Schema::hasColumn('doctors', 'email')) {
                $table->dropUnique('doctors_email_unique');
                $table->dropColumn('email');
            }
        });
    }
};
