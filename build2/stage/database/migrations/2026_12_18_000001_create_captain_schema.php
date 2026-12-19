<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });

        Schema::create('stages', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::create('grades', function (Blueprint $t) {
            $t->id();
            $t->foreignId('stage_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('badge')->nullable();
            $t->string('tagline')->nullable();
            $t->text('intro')->nullable();
            $t->string('image')->nullable();
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::create('units', function (Blueprint $t) {
            $t->id();
            $t->foreignId('grade_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('color', 20)->default('blue');
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::create('lessons', function (Blueprint $t) {
            $t->id();
            $t->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('image')->nullable();
            $t->string('video_url')->nullable();
            $t->string('bank_url')->nullable();
            $t->string('answer_url')->nullable();
            $t->boolean('is_free')->default(true);
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::create('videos', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('grade_label')->nullable();
            $t->string('youtube_id', 32);
            $t->text('description')->nullable();
            $t->boolean('is_featured')->default(true);
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::create('packages', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->unsignedInteger('price');
            $t->string('currency', 8)->default('ج.م');
            $t->string('badge')->nullable();
            $t->text('features')->nullable();
            $t->string('cta_url')->nullable();
            $t->boolean('is_popular')->default(false);
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::create('honor_students', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('score')->nullable();
            $t->string('rank')->nullable();
            $t->string('grade_label')->nullable();
            $t->string('photo')->nullable();
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('grade_label')->nullable();
            $t->text('body');
            $t->boolean('is_approved')->default(false);
            $t->timestamps();
        });

        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('phone', 20);
            $t->string('grade_label')->nullable();
            $t->string('preferred_time')->nullable();
            $t->text('note')->nullable();
            $t->string('status', 20)->default('new');
            $t->timestamps();
        });

        Schema::create('schedule_slots', function (Blueprint $t) {
            $t->id();
            $t->string('grade_label')->nullable();
            $t->string('title');
            $t->string('day')->nullable();
            $t->string('time')->nullable();
            $t->string('place')->nullable();
            $t->string('note')->nullable();
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['schedule_slots', 'bookings', 'testimonials', 'honor_students', 'packages', 'videos', 'lessons', 'units', 'grades', 'stages', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
