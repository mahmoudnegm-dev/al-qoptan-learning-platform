<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\HonorStudent;
use App\Models\Package;
use App\Models\Stage;
use App\Models\Unit;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Guards the promise that the platform carries the original site's content
 * unchanged: the same grades, units, lessons, videos, packages and honor roll.
 */
class SeededContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_the_nine_grades_are_present_across_three_stages(): void
    {
        $this->assertSame(3, Stage::count());
        $this->assertSame(9, Grade::count());
        $this->assertSame(
            ['4-primary', '5-primary', '6-primary', '1-prep', '2-prep', '3-prep', '1-sec', '2-sec', '3-sec'],
            Grade::orderBy('position')->pluck('slug')->all()
        );
    }

    public function test_every_grade_has_three_units_and_nine_lessons(): void
    {
        $this->assertSame(27, Unit::count());

        foreach (Grade::all() as $grade) {
            $this->assertSame(3, $grade->units()->count(), $grade->slug.' units');
            $this->assertSame(9, \App\Models\Lesson::whereIn('unit_id', $grade->units()->pluck('id'))->count(), $grade->slug.' lessons');
        }
    }

    public function test_the_three_units_keep_their_original_names(): void
    {
        $this->assertSame(
            ['الوحدة الأولى: رموز بلدي', 'الوحدة الثانية: أرضنا ومواردها', 'الوحدة الثالثة: الموارد والخدمات في بلدنا'],
            Unit::where('grade_id', Grade::first()->id)->orderBy('position')->pluck('name')->all()
        );
    }

    public function test_the_five_original_youtube_videos_are_kept(): void
    {
        $this->assertSame(5, Video::count());
        $this->assertSame(
            ['dnzr35bAfjc', 'jq3t1Cvtygw', 'dN5yI1nXZbc', 'GJIYqjomNjo', 'JAMtGq7NDhE'],
            Video::orderBy('position')->pluck('youtube_id')->all()
        );
    }

    public function test_the_two_original_packages_keep_their_prices(): void
    {
        $this->assertSame(2, Package::count());
        $this->assertSame(300, (int) Package::where('title', 'كورس الترم الأول الشامل')->value('price'));
        $this->assertSame(75, (int) Package::where('title', 'بااقة الامتحانات النهائية')->value('price'));
    }

    public function test_the_honor_roll_keeps_its_three_students(): void
    {
        $this->assertSame(3, HonorStudent::count());
        $this->assertSame('أحمد محمد علي', HonorStudent::orderBy('position')->first()->name);
    }

    public function test_no_lesson_link_is_invented(): void
    {
        $this->assertSame(0, \App\Models\Lesson::whereNotNull('video_url')->count());
        $this->assertSame(0, \App\Models\Lesson::whereNotNull('bank_url')->count());
        $this->assertSame(0, \App\Models\Lesson::whereNotNull('answer_url')->count());
    }
}
