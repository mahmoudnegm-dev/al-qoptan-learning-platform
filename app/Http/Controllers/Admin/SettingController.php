<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SettingController extends Controller
{
    /** Every editable site-wide text, grouped for the settings screen. */
    public const GROUPS = [
        'الهوية' => ['brand', 'brand_full', 'teacher_name', 'teacher_title', 'teacher_place', 'tagline', 'hero_subtitle'],
        'عن المستر' => ['about_title', 'about_body'],
        'التواصل' => ['phone', 'whatsapp', 'facebook', 'youtube', 'address', 'map_embed'],
        'الأرقام' => ['stat_1_value', 'stat_1_label', 'stat_2_value', 'stat_2_label', 'stat_3_value', 'stat_3_label'],
        'المميزات' => ['feature_1_title', 'feature_1_body', 'feature_2_title', 'feature_2_body', 'feature_3_title', 'feature_3_body'],
    ];

    public const LABELS = [
        'brand' => 'اسم البراند المختصر',
        'brand_full' => 'الاسم الكامل للمنصة',
        'teacher_name' => 'اسم المستر',
        'teacher_title' => 'لقب المستر',
        'teacher_place' => 'المنطقة',
        'tagline' => 'العنوان الرئيسي في الرئيسية',
        'hero_subtitle' => 'الوصف تحت العنوان',
        'about_title' => 'عنوان قسم "عن المستر"',
        'about_body' => 'نص "عن المستر"',
        'phone' => 'رقم التليفون',
        'whatsapp' => 'رقم الواتساب (بكود الدولة)',
        'facebook' => 'لينك فيسبوك',
        'youtube' => 'لينك قناة اليوتيوب',
        'address' => 'العنوان',
        'map_embed' => 'لينك خريطة جوجل (embed)',
        'stat_1_value' => 'الرقم 1', 'stat_1_label' => 'وصف الرقم 1',
        'stat_2_value' => 'الرقم 2', 'stat_2_label' => 'وصف الرقم 2',
        'stat_3_value' => 'الرقم 3', 'stat_3_label' => 'وصف الرقم 3',
        'feature_1_title' => 'عنوان الميزة 1', 'feature_1_body' => 'وصف الميزة 1',
        'feature_2_title' => 'عنوان الميزة 2', 'feature_2_body' => 'وصف الميزة 2',
        'feature_3_title' => 'عنوان الميزة 3', 'feature_3_body' => 'وصف الميزة 3',
    ];

    public function edit(): View
    {
        return view('admin.settings', [
            'groups' => self::GROUPS,
            'labels' => self::LABELS,
            'values' => Setting::all_cached(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $keys = array_merge(...array_values(self::GROUPS));
        $data = $request->validate(
            collect($keys)->mapWithKeys(fn ($k) => [$k => ['nullable', 'string', 'max:2000']])->all(),
            [],
            self::LABELS
        );

        foreach ($keys as $key) {
            if (array_key_exists($key, $data)) {
                Setting::updateOrCreate(['key' => $key], ['value' => $data[$key]]);
            }
        }

        Cache::forget('settings.all');

        return back()->with('status', 'الإعدادات اتحفظت.');
    }
}
