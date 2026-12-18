<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone', 20)->nullable()->unique()->after('email');
            $t->string('role', 20)->default('student')->after('password');
            $t->string('grade_label')->nullable()->after('role');
            $t->string('grade_slug')->nullable()->after('grade_label');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['phone', 'role', 'grade_label', 'grade_slug']);
        });
    }
};
