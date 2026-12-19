<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\HonorStudent;
use App\Models\Lesson;
use App\Models\Package;
use App\Models\Setting;
use App\Models\Stage;
use App\Models\Unit;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds the platform with the real content that already exists in
 * mahmoudnegm-dev/al-qoptan-learning-platform. Nothing here is invented:
 * every grade, unit, lesson, video, package, honor student and contact
 * detail comes from that repo. Fields the original left empty (lesson
 * video / question bank / answer model links, schedule) stay empty so the
 * teacher can fill them from the dashboard.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $grades = $this->grades();
        $this->lessons($grades);
        $this->subjects($grades);
        $this->videos();
        $this->packages();
        $this->honor();
        $this->admin();
    }

    private function settings(): void
    {
        $settings = [
            'brand' => 'القبطان',
            'brand_full' => 'منصة القبطان',
            'teacher_name' => 'مستر محمد كمال العطار',
            'teacher_title' => 'خبير الدراسات الاجتماعية',
            'teacher_place' => 'كفر الزيات - أبو الغر',
            'tagline' => 'التاريخ والجغرافيا في جيبك',
            'hero_subtitle' => 'استعد للدرجة النهائية مع أقوى شرح تفصيلي ومراجعات ليلة الامتحان. منصة الأستاذ محمد العطار بوابتك للتميز.',
            'about_title' => 'ليه تختار منصة م. محمد العطار؟',
            'about_body' => 'المنصة التعليمية الرسمية لمستر محمد كمال العطار (القبطان). شروحات ومراجعات مادة الدراسات الاجتماعية، التاريخ، والجغرافيا من الصف السادس الابتدائي حتى الثالث الثانوي بكفر الزيات.',
            'phone' => '01029674176',
            'whatsapp' => '201029674176',
            'facebook' => 'https://www.facebook.com/share/181LXrvtss/',
            'youtube' => 'https://youtube.com/@mr.mohamedalattar',
            'address' => 'أبو الغر، كفر الزيات، الغربية',
            'map_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1017.6841209341492!2d30.85412727187122!3d30.76356973024887!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14f6336d9f161f35%3A0x39c8942007d3b10b!2zQWJ1IEFsIEdoYXJyLCDYtNio2LHYp9ix2YrYsywgS2FmciBFbCBaYXlhdCwgR2hhcmJpYSBHb3Zlcm5vcmF0ZQ!5e0!3m2!1sen!2seg!4v1706631120000!5m2!1sen!2seg',
            'stat_1_value' => '3000',
            'stat_1_label' => 'طالب متفوق',
            'stat_2_value' => '1200',
            'stat_2_label' => 'ساعة شرح مسجلة',
            'stat_3_value' => '98',
            'stat_3_label' => 'نسبة رضاء الطلاب %',
            'feature_1_title' => 'قناص الخرائط',
            'feature_1_body' => 'الجغرافيا مع القبطان مش مجرد تضاريس، دي "لعبة فك شفرات". هتعرف إزاي تحلل أصغر تفصيلة في الخريطة وتطلع منها نواتج تعلم تخليك سابق الامتحان بخطوات.',
            'feature_2_title' => 'محاكي التاريخ',
            'feature_2_body' => 'هنرجع بالزمن ونعيش الأحداث كأننا جزء منها. التاريخ مع العطار "حدوتة" ممتعة بتبدأ من الفهم العميق للروابط التاريخية وبتنتهي بتقفيل المادة بكل سهولة.',
            'feature_3_title' => 'تكنولوجيا القمة',
            'feature_3_body' => 'إحنا سلحناك بأقوى بنك أسئلة إلكتروني، ومتابعة لحظية بتعرفك نقاط قوتك وضعفك. هدفنا إنك تدخل اللجنة وأنت واثق إنك "القائد" اللي مفيش سؤال هيغلبه.',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    /** @return array<string, Grade> */
    private function grades(): array
    {
        $stages = [
            'primary' => ['name' => 'المرحلة الابتدائية', 'position' => 1],
            'prep' => ['name' => 'المرحلة الإعدادية', 'position' => 2],
            'secondary' => ['name' => 'المرحلة الثانوية', 'position' => 3],
        ];

        $models = [];
        foreach ($stages as $slug => $data) {
            $models[$slug] = Stage::updateOrCreate(['slug' => $slug], $data);
        }

        $grades = [
            ['4-primary', 'الصف الرابع الابتدائي', 'primary', 'المرحلة الابتدائية - الترم الأول', 1],
            ['5-primary', 'الصف الخامس الابتدائي', 'primary', 'المرحلة الابتدائية - الترم الأول', 2],
            ['6-primary', 'الصف السادس الابتدائي', 'primary', 'المرحلة الابتدائية - الترم الأول', 3],
            ['1-prep', 'الصف الأول الإعدادي', 'prep', 'المرحلة الإعدادية - الترم الأول', 4],
            ['2-prep', 'الصف الثاني الإعدادي', 'prep', 'المرحلة الإعدادية - الترم الأول', 5],
            ['3-prep', 'الصف الثالث الإعدادي', 'prep', 'المرحلة الإعدادية - الترم الأول', 6],
            ['1-sec', 'الصف الأول الثانوي', 'secondary', 'المرحلة الثانوية - الترم الأول', 7],
            ['2-sec', 'الصف الثاني الثانوي', 'secondary', 'المرحلة الثانوية - الترم الأول', 8],
            ['3-sec', 'الصف الثالث الثانوي', 'secondary', 'المرحلة الثانوية - الترم الأول', 9],
        ];

        $covers = [
            'img/lessons/01-location.jpg', 'img/lessons/02-sources.jpg', 'img/lessons/03-egypt-world.jpg',
            'img/lessons/04-governorates.jpg', 'img/lessons/05-flag.jpg', 'img/lessons/06-national-days.jpg',
            'img/lessons/07-our-land.jpg', 'img/lessons/08-climate.jpg', 'img/lessons/09-environments.jpg',
        ];

        $out = [];
        foreach ($grades as [$slug, $name, $stage, $badge, $position]) {
            $out[$slug] = Grade::updateOrCreate(['slug' => $slug], [
                'stage_id' => $models[$stage]->id,
                'name' => $name,
                'badge' => $badge,
                'tagline' => 'ستكشف عالم الدراسات الاجتماعية بمتعة وتشويق مع القبطان! بأحدث طرق التعلم التفاعلية والخرائط الذكية.',
                'intro' => 'استكشف منهج الدراسات الاجتماعية لل'.$name.' 2026',
                'image' => $covers[($position - 1) % count($covers)],
                'position' => $position,
            ]);
        }

        return $out;
    }

    /**
     * One subject per grade, built from the platform's real curriculum:
     * the three original units of that grade belong to it. The teacher can
     * add more subjects (تاريخ / جغرافيا) from the dashboard.
     *
     * @param  array<string, Grade>  $grades
     */
    private function subjects(array $grades): void
    {
        $colors = ['cyan', 'gold', 'green'];
        $i = 0;

        foreach ($grades as $slug => $grade) {
            $subject = \App\Models\Subject::updateOrCreate(
                ['slug' => 'social-'.$slug],
                [
                    'grade_id' => $grade->id,
                    'name' => 'الدراسات الاجتماعية',
                    'description' => 'منهج الدراسات الاجتماعية ل'.$grade->name.' — شرح وافي، وحدات مرتبة، ودروس بالفيديو والموارد.',
                    'icon' => 'globe',
                    'color' => $colors[$i % 3],
                    'position' => 1,
                ]
            );

            \App\Models\Unit::where('grade_id', $grade->id)->whereNull('subject_id')
                ->update(['subject_id' => $subject->id]);

            $i++;
        }
    }

    /** @param array<string, Grade> $grades */
    private function lessons(array $grades): void
    {
        $units = [
            ['الوحدة الأولى: رموز بلدي', 'blue', 1],
            ['الوحدة الثانية: أرضنا ومواردها', 'gold', 2],
            ['الوحدة الثالثة: الموارد والخدمات في بلدنا', 'green', 3],
        ];

        $lessons = [
            [1, 'أدوات تحديد الموقع', 'تعلم مهارات قراءة الخرائط، وردة البوصلة، واستخدام الصور الجوية والفضائية.', 'img/lessons/01-location.jpg'],
            [1, 'المصادر الأولية والثانوية', 'رحلة للبحث عن الحقيقة وكيفية التمييز بين المصادر التاريخية والآراء الشخصية.', 'img/lessons/02-sources.jpg'],
            [1, 'موقع مصر بالنسبة للعالم', 'اكتشف عبقرية موقع مصر في قلب قارات العالم القديم وأهمية قناة السويس.', 'img/lessons/03-egypt-world.jpg'],
            [2, 'محافظات مصر', 'تعرف على تقسيم محافظات مصر، الحدود الإدارية، وعاصمة بلادنا القاهرة.', 'img/lessons/04-governorates.jpg'],
            [2, 'علم مصر', 'قصة الألوان والنسر، ومظاهر احترام العلم كرمز للدولة المصرية.', 'img/lessons/05-flag.jpg'],
            [2, 'الأعياد القومية للمحافظات', 'لماذا تحتفل كل محافظة بعيد خاص بها؟ وما هي رموز شعارات المحافظات؟', 'img/lessons/06-national-days.jpg'],
            [3, 'جمال أرضنا', 'وصف مظاهر السطح في مصر من جبال وهضاب وسهول ومنخفضات رائعة.', 'img/lessons/07-our-land.jpg'],
            [3, 'الطقس والمناخ', 'كيف نقيس الحرارة والرياح والأمطار؟ والفرق الجوهري بين الطقس والمناخ.', 'img/lessons/08-climate.jpg'],
            [3, 'البيئات المصرية ومواردها', 'تنوع البيئات في مصر من صحراوية وزراعية وساحلية وما تقدمه لنا من موارد.', 'img/lessons/09-environments.jpg'],
        ];

        foreach ($grades as $grade) {
            $unitModels = [];
            foreach ($units as [$name, $color, $position]) {
                $unitModels[$position] = Unit::updateOrCreate(
                    ['grade_id' => $grade->id, 'position' => $position],
                    ['name' => $name, 'color' => $color]
                );
            }

            $i = 1;
            foreach ($lessons as [$unitPosition, $title, $description, $image]) {
                Lesson::updateOrCreate(
                    ['unit_id' => $unitModels[$unitPosition]->id, 'title' => $title],
                    [
                        'description' => $description,
                        'image' => $image,
                        'position' => $i++,
                        'is_free' => true,
                        // The original site left these three empty. The teacher fills
                        // them from the dashboard; we never invent a link.
                        'video_url' => null,
                        'bank_url' => null,
                        'answer_url' => null,
                    ]
                );
            }
        }
    }

    private function videos(): void
    {
        $videos = [
            ['المناخ والنبات الطبيعي في العالم', 'الصف الثالث الاعدادي 2026 | الاقاليم المناخية', 'dnzr35bAfjc'],
            ['الاخطار التي واجهت الدولة الإسلامية في المدينة النبوية', 'الدرس الرابع | الصف الثاني الثانوي', 'jq3t1Cvtygw'],
            ['نماذج لحضارات بلاد اليمن القديمة', 'الصف الثاني الاعدادي | الترم الاول 2026', 'dN5yI1nXZbc'],
            ['حضارة شبة الجزيرة العربية قبل ظهور الاسلام', 'الدرس الاول | الصف الثاني الثانوي', 'GJIYqjomNjo'],
            ['عوامل قيام الحضارات', 'الدرس الثالث | الصف الأول الثانوي 2026', 'JAMtGq7NDhE'],
        ];

        foreach ($videos as $i => [$title, $grade, $youtubeId]) {
            Video::updateOrCreate(
                ['youtube_id' => $youtubeId],
                ['title' => $title, 'grade_label' => $grade, 'position' => $i + 1, 'is_featured' => true]
            );
        }
    }

    private function packages(): void
    {
        Package::updateOrCreate(['title' => 'كورس الترم الأول الشامل'], [
            'price' => 300,
            'currency' => 'ج.م',
            'badge' => 'الأكثر طلباً',
            'description' => 'الدخول الكامل لكل دروس ووحدات الترم الأول لصفك، مع بنك الأسئلة والملخصات والمتابعة.',
            'duration_label' => 'الترم الأول كامل',
            'access_days' => 150,
            'is_active' => true,
            'features' => "شرح المنهج الجديد كاملاً\nبنك أسئلة (أكثر من 1000 سؤال)\nملخصات PDF حصرية لكل درس\nمتابعة دورية عبر الواتساب",
            'cta_url' => 'https://wa.me/201029674176',
            'is_popular' => true,
            'position' => 1,
        ]);

        Package::updateOrCreate(['title' => 'بااقة الامتحانات النهائية'], [
            'price' => 75,
            'currency' => 'ج.م',
            'badge' => null,
            'description' => 'مراجعة مركزة على امتحانات المحافظات وتوقعات الخريطة، تفتح قبل الامتحانات وتفضل معاك لآخر السنة.',
            'duration_label' => 'حتى الامتحان النهائي',
            'access_days' => 120,
            'is_active' => true,
            'features' => "حل امتحانات الـ 27 محافظة\nمراجعات ليلة الامتحان المسربة\nأقوى توقعات الخريطة\nاختبارات إلكترونية لا نهائية",
            'cta_url' => 'https://wa.me/201029674176',
            'is_popular' => false,
            'position' => 2,
        ]);
    }

    private function honor(): void
    {
        $students = [
            ['أحمد محمد علي', '50 / 50', 'الأول'],
            ['سارة محمود حسن', '49.5 / 50', 'الثاني'],
            ['ياسين إبراهيم', '49 / 50', 'الثالث'],
        ];

        foreach ($students as $i => [$name, $score, $rank]) {
            HonorStudent::updateOrCreate(['name' => $name], [
                'score' => $score,
                'rank' => $rank,
                'position' => $i + 1,
            ]);
        }
    }

    private function admin(): void
    {
        // The owner account. The password is set by the deployment step and
        // handed to the teacher through the vault, never written in chat.
        User::updateOrCreate(['phone' => '01029674176'], [
            'name' => 'مستر محمد كمال العطار',
            'email' => null,
            'password' => Hash::make(bin2hex(random_bytes(16))),
            'role' => 'admin',
        ]);
    }
}
