<div align="center">

# ⚓ منصة القبطان التعليمية

**المنصة التعليمية الرسمية للأستاذ محمد كمال العطار (القبطان)** — الدراسات الاجتماعية · كفر الزيات / أبو الغر، الغربية

منصة تعليمية كاملة: موقع عام للطلاب + حساب لكل طالب بمتابعة تقدمه وواجباته واختباراته + لوحة تحكم منفصلة للمستر يدير منها المحتوى كله.

[![Live Demo](https://img.shields.io/badge/▶_View_Live-alqobtan--academy-0aa2b8?style=for-the-badge)](https://alqobtan-academy.infinityfreeapp.com)
[![Source](https://img.shields.io/badge/⌘_View_Source-GitHub-1f2328?style=for-the-badge&logo=github&logoColor=white)](https://github.com/mahmoudnegm-dev/al-qoptan-learning-platform)

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?logo=php&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-3-003B57?logo=sqlite&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-templates-B4A7F5)
![Tests](https://img.shields.io/badge/tests-49_passing-2ea043)
![No build step](https://img.shields.io/badge/build_step-none-6e7781)

</div>

---

## 1. نظرة عامة على المشروع (Project overview)

منصة القبطان موقع تعليمي عربي كامل (RTL) بيغطي دورة التعليم كاملة: الزائر يتصفح الصفوف والمواد والدروس، الطالب بيسجل ويبقى له حساب يتابع فيه تقدمه، والمستر بيدير المحتوى والطلاب والاشتراكات من لوحة منفصلة.

المحتوى حقيقي وخاص بالمستر: **9 صفوف** (ابتدائي 4–6، إعدادي 1–3، ثانوي 1–3) في 3 مراحل، مادة لكل صف (الدراسات الاجتماعية)، **3 وحدات** و**9 دروس** لكل صف = **81 درس**، **5 فيديوهات يوتيوب** من قناته، وباقتين (300 ج.م / 75 ج.م).

- **الموقع العام:** رئيسية، الصفوف والمراحل، المواد والمناهج، صفحة درس، مكتبة فيديو، الباقات، عن المستر، الأسئلة الشائعة، التواصل والحجز.
- **لوحة الطالب:** نسبة الإنجاز، «كمّل من حيث وقفت»، كورساتي، الواجبات، الاختبارات، النتائج، الإشعارات، الحساب.
- **لوحة المستر `/admin`:** 21 شاشة لإدارة المحتوى والطلاب والاشتراكات والتفاعل وإعدادات الموقع.

> **مهم:** مفيش بوابة دفع أونلاين. الاشتراك بيتم بطلب من الطالب → المستر بيأكد الدفع مع الطالب → بيفعّل الاشتراك من اللوحة.

## 2. الفيتشرز الأساسية (Key features)

**للطالب**
- تسجيل برقم الموبايل واختيار الصف، ودخول آمن، واستعادة باسورد بطلب للمستر.
- تتبع تقدم لكل درس ولكل مادة، و«كمّل من حيث وقفت».
- صفحة درس كاملة: فيديو، وصف وأهداف، موارد، واجبات واختبارات مرتبطة، زرار «علّمه كمكتمل»، الدرس السابق/التالي.
- واجبات بتسليم ودرجة وملاحظات، واختبارات إلكترونية بمؤقت وتصحيح فوري ومراجعة إجابات.
- إشعارات، تقييم المواد، متابعة حالة الاشتراك، وبحث وفلترة وترتيب.

**للمستر**
- إدارة كاملة: صفوف، وحدات، مواد، دروس، موارد، فيديوهات، باقات.
- الطلاب: بحث، ملف طالب، تعيين باسورد، تغيير الصف.
- الاشتراكات: تفعيل أو رفض بعد تأكيد الدفع، وحالة كل طلب.
- الواجبات والتصحيح، الاختبارات وأسئلتها، النتائج.
- الإعلانات، آراء الطلبة (بموافقة قبل النشر)، طلبات الحجز، المواعيد، لوحة الشرف، طلبات استعادة الباسورد.
- إعدادات الموقع: نصوص الرئيسية والأرقام وروابط التواصل من غير كود.

## 3. صور من الموقع (Screenshots)

كل الصور مأخوذة من الموقع اللايف نفسه ومحفوظة في الريبو داخل `docs/screenshots/`.

| | |
|:---:|:---:|
| **الرئيسية**<br>![الرئيسية](docs/screenshots/01-home.webp) | **الصفوف والمراحل**<br>![الصفوف](docs/screenshots/02-grades.webp) |
| **صفحة صف**<br>![صفحة صف](docs/screenshots/03-grade-page.webp) | **صفحة درس**<br>![درس](docs/screenshots/04-lesson.webp) |
| **مكتبة الفيديو**<br>![فيديو](docs/screenshots/05-videos.webp) | **الباقات**<br>![الباقات](docs/screenshots/06-packages.webp) |

**لوحة المستر (`/admin`)**

![لوحة المستر](docs/screenshots/07-teacher-dashboard.webp)

## 4. لينك اللايف (Live Demo)

**▶ https://alqobtan-academy.infinityfreeapp.com**

| الصفحة | اللينك |
| --- | --- |
| الرئيسية | https://alqobtan-academy.infinityfreeapp.com/ |
| الصفوف | https://alqobtan-academy.infinityfreeapp.com/grades |
| المواد | https://alqobtan-academy.infinityfreeapp.com/courses |
| مكتبة الفيديو | https://alqobtan-academy.infinityfreeapp.com/videos |
| الباقات | https://alqobtan-academy.infinityfreeapp.com/packages |
| دخول الطالب | https://alqobtan-academy.infinityfreeapp.com/login |
| لوحة المستر | https://alqobtan-academy.infinityfreeapp.com/admin |

## 5. التقنيات (Technology stack)

| الطبقة | التقنية |
| --- | --- |
| Backend | PHP 8.3+ / **Laravel 13** |
| Frontend | **Blade** + CSS مكتوب يدوي (design system كامل، بدون framework) + JavaScript صغير |
| الحركة | **GSAP + ScrollTrigger + Lenis + Three.js** — محفوظين محليًا في `public/assets/lib` (مش CDN) |
| Database | **SQLite** (ملف واحد، مناسب للاستضافة المشتركة) |
| Auth | جلسات Laravel + bcrypt |
| Tests | **PHPUnit** — 49 تست / 205 assertion |
| خطوط | Cairo + Tajawal |

مفيش build step: مفيش npm ولا Vite ولا Tailwind في المشروع — الملفات اللي بتترفع هي نفسها اللي في الريبو، فالنشر بسيط ومفيش خطوة بناء ممكن تفشل.

## 6. المعمارية (Architecture)

Laravel MVC عادي، مقسوم بثلاث مجموعات مسارات واضحة:

- **`routes/web.php`** مقسوم لثلاث بلوكات: مسارات الموقع العام (`Site\*`)، مسارات الطالب (`Student\*` ومحمية بـ`auth`)، ومسارات المستر (`Admin\*` ومحمية بـ`auth` + `admin`).
- **الكونترولرات** في `app/Http/Controllers/{Site,Student,Admin,Auth}` — كل كونترولر مسؤول عن مجال واحد.
- **الموديلات** في `app/Models` (23 موديل): `Grade`, `Stage`, `Subject`, `Unit`, `Lesson`, `LessonResource`, `LessonView`, `Package`, `Enrollment`, `Assignment`, `AssignmentSubmission`, `Quiz`, `QuizQuestion`, `QuizAttempt`, `Review`, `Testimonial`, `Announcement`, `Booking`, `ScheduleSlot`, `HonorStudent`, `PasswordResetRequest`, `Setting`, `User`.
- **الإعدادات** في جدول `settings` (مفتاح/قيمة) مع `app/Support/Site.php` كواجهة قراءة + كاش — عشان المستر يعدّل نصوص وأرقام الموقع من اللوحة من غير نشر.
- **ملكية البيانات متحققة على السيرفر:** الطالب ميشوفش تسليم أو محاولة اختبار مش بتاعته (404)، وكل مسارات `/admin` محمية بـmiddleware مش بإخفاء زرار.
- **بدون Queue/Jobs:** كل حاجة بتتنفذ في الطلب نفسه، لأن الاستضافة المشتركة المجانية مفيهاش workers.

## 7. هيكل المجلدات (Folder structure)

```
app/
  Http/Controllers/    Site | Student | Admin | Auth  — كونترولرات مقسومة بالمجال
  Models/              23 موديل (صفوف، دروس، واجبات، اختبارات، اشتراكات، إعدادات…)
  Support/Site.php     قراءة إعدادات الموقع + نسخ الأصول (asset versioning)
  Notifications/       إشعارات المنصة
config/                إعدادات Laravel
database/
  migrations/          سكيما قاعدة البيانات
  seeders/             محتوى المنصة الحقيقي (9 صفوف، 81 درس، 5 فيديوهات، باقتين)
public/
  css/app.css          الـdesign system كامل (توكنات، مكوّنات، شِل اللوحات، RTL)
  js/app.js            التفاعلات الأساسية (نافبار، توست، عدّادات، نماذج)
  js/motion.js         طبقة الحركة (GSAP/ScrollTrigger/Lenis + كرة الهيرو 3D)
  assets/lib/          مكتبات الحركة محليًا (gsap, ScrollTrigger, lenis, three)
  img/                 صور المستر والدروس والفيديوهات واللوجو
resources/views/
  site/                صفحات الموقع العام (12 صفحة)
  student/             لوحة الطالب (7 شاشات)
  admin/               لوحة المستر (21 شاشة)
  auth/                تسجيل ودخول واستعادة باسورد
  layouts/             قوالب التخطيط (app, dashboard, admin)
routes/web.php         كل المسارات
tests/Feature/         تستات PHPUnit
docs/                  الموقع القديم محفوظ كأرشيف + صور الشاشات
scripts/               سكربتات تجهيز حزمة النشر
DEPLOY-RUNBOOK.md      خطوات النشر على InfinityFree
```

## 8. التثبيت (Installation)

```bash
composer install
cp .env.example .env
php artisan key:generate

# قاعدة البيانات (SQLite)
touch database/database.sqlite     # وفي .env: DB_CONNECTION=sqlite

php artisan migrate --seed         # ينشئ الجداول + محتوى المنصة
php artisan captain:admin-password "باسورد-قوي"   # يضبط باسورد المستر
php artisan serve                  # http://127.0.0.1:8000
```

المتطلبات: PHP 8.3+ مع إضافات `pdo_sqlite` و`mbstring` و`openssl`، وComposer. مفيش Node ولا npm مطلوبين.

## 9. متغيرات البيئة (Environment variables)

| المتغير | الوظيفة | القيمة في الإنتاج |
| --- | --- | --- |
| `APP_NAME` | اسم المنصة | `منصة القبطان` |
| `APP_ENV` | بيئة التشغيل | `production` |
| `APP_KEY` | مفتاح التشفير | يُولَّد بـ`key:generate` (سر — مش في الريبو) |
| `APP_DEBUG` | عرض تفاصيل الأخطاء | `false` |
| `APP_URL` | رابط الموقع | `https://alqobtan-academy.infinityfreeapp.com` |
| `APP_TIMEZONE` | التوقيت | `Africa/Cairo` |
| `APP_LOCALE` | اللغة | `ar` |
| `DB_CONNECTION` | نوع القاعدة | `sqlite` |
| `DB_DATABASE` | مسار ملف SQLite | مسار مطلق داخل مجلد التطبيق |
| `SESSION_DRIVER` | تخزين الجلسات | `file` |
| `CACHE_STORE` | الكاش | `file` |
| `QUEUE_CONNECTION` | الطابور | `sync` |
| `MAIL_MAILER` | البريد | `log` (مفيش إرسال بريد في النسخة الحالية) |

ملف `.env` الحقيقي مش في الريبو، ومفيش أي سر أو مفتاح أو كلمة سر متسجلين في الكود.

## 10. أوامر التطوير (Development commands)

```bash
php artisan serve                      # سيرفر تطوير محلي
php artisan migrate --seed             # تهيئة قاعدة البيانات والمحتوى
php artisan captain:admin-password "…" # تعيين باسورد المستر
php artisan test                       # تشغيل التستات
php artisan route:list                 # كل المسارات
php artisan config:clear && php artisan cache:clear   # بعد تعديل .env
bash scripts/package.sh                # حزمة تحديث للنشر
bash scripts/package-full.sh           # حزمة تثبيت كاملة
```

## 11. توثيق الـAPI (API documentation)

المنصة **مفيهاش API خارجي عام** — كل التفاعل عبر مسارات الويب (Blade + فورمات + طلبات POST بجلسة وCSRF)، لأن الاستخدام كله من المتصفح.

المسارات المتاحة للفحص:

| المسار | الوصف |
| --- | --- |
| `GET /up` | فحص صحة التطبيق (health check) — بيرجع 200 لو التطبيق شغال |
| `GET /dashboard` · `/my/*` | مسارات الطالب (محمية بـ`auth`) |
| `GET /admin/*` | مسارات المستر (محمية بـ`auth` + `admin`) |
| `POST /lessons/{lesson}/toggle` | تعليم/إلغاء درس كمكتمل (الطالب) |
| `POST /packages/{package}/enroll` | إرسال طلب اشتراك (الطالب) |

## 12. التستات (Testing instructions)

```bash
php artisan test
```

**49 تست / 205 assertion** وبتغطي: التسجيل والدخول والصلاحيات (الطالب بياخد 403 على `/admin`)، ملكية بيانات الطالب، الدروس وتتبع التقدم وحساب النسبة، الواجبات والاختبارات، الاشتراكات، طلبات الحجز، وإعدادات الموقع.

كل التستات بتشتغل على قاعدة بيانات SQLite منفصلة، ومش بتلمس بيانات الإنتاج.

## 13. النشر (Deployment instructions)

الموقع منشور على **InfinityFree** (استضافة مجانية) — التفاصيل الكاملة في [`DEPLOY-RUNBOOK.md`](DEPLOY-RUNBOOK.md).

باختصار:
1. ارفع ملفات التطبيق، وخلي محتوى `public/` هو جذر الموقع (أو اضبط `public/` كـweb root).
2. شغّل الترحيل مرة واحدة بسكربت مؤقت (`_upgrade.php`) بيعمل `migrate` + `config:cache`، وبعدها امسح السكربت.
3. اضبط `.env` للإنتاج: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` الصح، وقاعدة SQLite بمسار مطلق.

قيود الاستضافة اللي الموقع مبني عشانها:
- **`/vendor/` محجوب على السيرفر** → مكتبات الجافاسكريبت محفوظة في `public/assets/lib` مش `public/vendor`.
- **رفع FTP بحد 2MB للملف** → الحزم الكبيرة بتتقسّم وتتجمّع على السيرفر.
- **`filemtime(public_path())` مش شغال** لما محتوى `public` يبقى في الجذر → استبدلناه بـ`Site::assetVersion()` عشان كسر الكاش يشتغل في الحالتين.

## 14. الأمان (Security information)

- كل مسارات `/admin` محمية بـ`auth` + `admin` middleware (مش إخفاء زرار في الواجهة)، والطالب بياخد 403.
- ملكية البيانات متحققة على السيرفر: الطالب ميشوفش تسليم أو محاولة اختبار لحد تاني (404).
- كل الفورمات CSRF، وتسجيل الدخول واستعادة الباسورد عليهم rate limiting.
- الباسوردات بـbcrypt، ومفيش أي سر في الريبو (`.env` و`*.sqlite` في `.gitignore`، ومفيش توكنات ولا مفاتيح في تاريخ الكوميتات).
- Security headers: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`، وHSTS على HTTPS.
- `APP_DEBUG=false` في الإنتاج، ورسائل الأخطاء مش بتكشف تفاصيل داخلية.

## 15. تطويرات مستقبلية (Future improvements)

- رفع لينك فيديو الشرح لكل درس من اللوحة (81 درس مستنيين) — الصفحة جاهزة لاستقباله.
- بنك أسئلة كامل ونموذج إجابة لكل درس.
- إشعارات SMS/واتساب (دلوقتي الإشعارات داخل المنصة بس).
- مؤقت اختبار من السيرفر بدل المتصفح (أقوى ضد الغش).
- بوابة دفع أونلاين اختيارية لو المستر حب يفعّل الاشتراك تلقائيًا.
- تصدير تقارير PDF لنتائج الطلاب.

## 16. الترخيص (License)

**كل الحقوق محفوظة (All rights reserved).** المشروع ملك الأستاذ محمد كمال العطار — الكود منشور للاطلاع والتعلم، ومفيش ترخيص مفتوح المصدر (لا MIT ولا غيرها)، ومينفعش إعادة استخدامه أو نشره أو تشغيله كمنصة تانية بدون إذن كتابي من صاحب المشروع.

---

<div align="center">

صُنع بعناية بواسطة **Eng. Mahmoud Negm**

</div>
