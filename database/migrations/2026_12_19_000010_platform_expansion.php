<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ---------- subjects (المواد) ----------
        Schema::create('subjects', function (Blueprint $t) {
            $t->id();
            $t->foreignId('grade_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->string('icon', 40)->default('book');
            $t->string('color', 20)->default('cyan');
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::table('units', function (Blueprint $t) {
            $t->foreignId('subject_id')->nullable()->after('grade_id')->constrained()->nullOnDelete();
            $t->text('description')->nullable()->after('color');
        });

        Schema::table('lessons', function (Blueprint $t) {
            $t->unsignedSmallInteger('duration_minutes')->default(0)->after('description');
            $t->text('objectives')->nullable()->after('duration_minutes');
            $t->boolean('is_published')->default(true)->after('is_free');
        });

        Schema::create('lesson_resources', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->string('type', 20)->default('file');
            $t->string('url', 500);
            $t->timestamps();
        });

        // ---------- enrollments (طلبات الاشتراك) ----------
        Schema::create('enrollments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('grade_id')->nullable()->constrained()->nullOnDelete();
            $t->string('status', 20)->default('pending');
            $t->unsignedInteger('amount')->default(0);
            $t->text('note')->nullable();
            $t->timestamp('approved_at')->nullable();
            $t->timestamp('expires_at')->nullable();
            $t->timestamps();
        });

        // ---------- announcements ----------
        Schema::create('announcements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('grade_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title');
            $t->text('body');
            $t->boolean('is_pinned')->default(false);
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });

        // ---------- assignments ----------
        Schema::create('assignments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('subject_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('grade_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('lesson_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title');
            $t->text('instructions')->nullable();
            $t->timestamp('due_at')->nullable();
            $t->unsignedSmallInteger('max_score')->default(10);
            $t->boolean('is_published')->default(true);
            $t->timestamps();
        });

        Schema::create('assignment_submissions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->text('content')->nullable();
            $t->string('link', 500)->nullable();
            $t->timestamp('submitted_at')->nullable();
            $t->unsignedSmallInteger('score')->nullable();
            $t->text('feedback')->nullable();
            $t->timestamp('graded_at')->nullable();
            $t->timestamps();
            $t->unique(['assignment_id', 'user_id']);
        });

        // ---------- quizzes ----------
        Schema::create('quizzes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('subject_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('lesson_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title');
            $t->text('description')->nullable();
            $t->unsignedSmallInteger('duration_minutes')->default(10);
            $t->unsignedSmallInteger('pass_score')->default(50);
            $t->boolean('is_published')->default(true);
            $t->timestamps();
        });

        Schema::create('quiz_questions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $t->text('question');
            $t->json('options');
            $t->unsignedTinyInteger('correct_index')->default(0);
            $t->unsignedSmallInteger('points')->default(1);
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::create('quiz_attempts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->timestamp('started_at')->nullable();
            $t->timestamp('finished_at')->nullable();
            $t->unsignedSmallInteger('score')->default(0);
            $t->unsignedSmallInteger('max_score')->default(0);
            $t->json('answers')->nullable();
            $t->timestamps();
        });

        // ---------- reviews ----------
        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('rating')->default(5);
            $t->text('comment')->nullable();
            $t->boolean('is_approved')->default(false);
            $t->timestamps();
            $t->unique(['user_id', 'subject_id']);
        });

        // ---------- progress extras ----------
        Schema::table('lesson_progress', function (Blueprint $t) {
            $t->unsignedInteger('last_position')->default(0)->after('lesson_id');
            $t->timestamp('last_watched_at')->nullable()->after('last_position');
        });

        // ---------- packages extras ----------
        Schema::table('packages', function (Blueprint $t) {
            $t->text('description')->nullable()->after('title');
            $t->string('duration_label', 60)->nullable()->after('price');
            $t->unsignedSmallInteger('access_days')->default(0)->after('duration_label');
            $t->boolean('is_active')->default(true)->after('is_popular');
            $t->json('grade_slugs')->nullable()->after('is_active');
        });

        // ---------- student profile extras ----------
        Schema::table('users', function (Blueprint $t) {
            $t->string('avatar')->nullable()->after('grade_slug');
            $t->text('bio')->nullable()->after('avatar');
            $t->timestamp('last_seen_at')->nullable()->after('bio');
        });

        // ---------- password reset requests (phone based) ----------
        Schema::create('password_reset_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('phone', 20);
            $t->string('status', 20)->default('pending');
            $t->text('note')->nullable();
            $t->timestamp('handled_at')->nullable();
            $t->timestamps();
        });

        // ---------- notifications ----------
        Schema::create('notifications', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('type');
            $t->morphs('notifiable');
            $t->text('data');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('password_reset_requests');
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['avatar', 'bio', 'last_seen_at']);
        });
        Schema::table('packages', function (Blueprint $t) {
            $t->dropColumn(['description', 'duration_label', 'access_days', 'is_active', 'grade_slugs']);
        });
        Schema::table('lesson_progress', function (Blueprint $t) {
            $t->dropColumn(['last_position', 'last_watched_at']);
        });
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('quiz_attempts');
        Schema::dropIfExists('quiz_questions');
        Schema::dropIfExists('quizzes');
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('lesson_resources');
        Schema::table('lessons', function (Blueprint $t) {
            $t->dropColumn(['duration_minutes', 'objectives', 'is_published']);
        });
        Schema::table('units', function (Blueprint $t) {
            $t->dropColumn(['subject_id', 'description']);
        });
        Schema::dropIfExists('subjects');
    }
};
