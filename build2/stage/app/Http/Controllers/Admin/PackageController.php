<?php

namespace App\Http\Controllers\Admin;

class PackageController extends ResourceController
{
    protected string $model = \App\Models\Package::class;
    protected string $title = 'الباكدجات';
    protected string $routeName = 'admin.packages';

    protected array $columns = [
        ['key' => 'title', 'label' => 'الباكدج'],
        ['key' => 'price', 'label' => 'السعر'],
        ['key' => 'currency', 'label' => 'العملة'],
        ['key' => 'is_popular', 'label' => 'الأكثر طلباً'],
        ['key' => 'position', 'label' => 'الترتيب'],
    ];

    protected array $fields = [
        ['name' => 'title', 'label' => 'اسم الباكدج', 'type' => 'text', 'col' => 6, 'required' => true],
        ['name' => 'price', 'label' => 'السعر', 'type' => 'number', 'col' => 3, 'required' => true],
        ['name' => 'currency', 'label' => 'العملة', 'type' => 'text', 'col' => 3],
        ['name' => 'badge', 'label' => 'الشارة (اختياري)', 'type' => 'text', 'col' => 6],
        ['name' => 'position', 'label' => 'الترتيب', 'type' => 'number', 'col' => 3],
        ['name' => 'is_popular', 'label' => 'مميز (الأكثر طلباً)', 'type' => 'checkbox', 'col' => 3],
        ['name' => 'features', 'label' => 'المميزات (كل ميزة في سطر)', 'type' => 'textarea', 'col' => 12],
        ['name' => 'cta_url', 'label' => 'لينك الاشتراك', 'type' => 'text', 'col' => 12,
            'hint' => 'لو سايبه فاضي هيستخدم رقم الواتساب تلقائياً.'],
    ];

    protected array $rules = [
        'title' => ['required', 'string', 'max:120'],
        'price' => ['required', 'integer', 'min:0', 'max:1000000'],
        'currency' => ['nullable', 'string', 'max:8'],
        'badge' => ['nullable', 'string', 'max:40'],
        'position' => ['nullable', 'integer', 'min:0', 'max:999'],
        'is_popular' => ['nullable', 'boolean'],
        'features' => ['nullable', 'string', 'max:2000'],
        'cta_url' => ['nullable', 'string', 'max:255'],
    ];

    protected array $attributes = ['title' => 'الاسم', 'price' => 'السعر'];

    protected function prepare(\Illuminate\Http\Request $request, array $data): array
    {
        $data = parent::prepare($request, $data);
        $data['position'] = $data['position'] ?? 0;
        $data['currency'] = $data['currency'] ?: 'ج.م';

        return $data;
    }
}
