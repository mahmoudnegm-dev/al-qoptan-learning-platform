<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * "Resume where you stopped" is separate from "completed": a student who
     * watched 4 minutes of a lesson has not finished it, and marking a lesson
     * done must not erase the position (or the other way round).
     */
    public function up(): void
    {
        Schema::create('lesson_views', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('position')->default(0);
            $t->timestamps();
            $t->unique(['user_id', 'lesson_id']);
        });

        if (Schema::hasColumn('lesson_progress', 'completed_at')) {
            Schema::table('lesson_progress', function (Blueprint $t) {
                $t->dropColumn('completed_at');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_views');
    }
};
