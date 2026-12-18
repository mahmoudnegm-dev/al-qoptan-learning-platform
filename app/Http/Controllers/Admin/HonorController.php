<?php

namespace App\Http\Controllers\Admin;

class HonorController extends ResourceController
{
    protected string $model = \App\Models\HonorStudent::class;
    protected string $title = 'لوحة الشرف';
    protected string $routeName = 'admin.honor';

    protected array $columns = [
        ['key' => 'name', 'label' => 'الطالب'],
        ['key' => 'score', 'label' => 'الدرجة'],
        ['key' => 'rank', 'label' => 'الترتيب'],
        ['key' => 'grade_label', 'label' => 'الصف'],
    ];

    protected array $fields = [
        ['name' => 'name', 'label' => 'اسم الطالب', 'type' => 'text', 'col' => 6, 'required' => true],
        ['name' => 'score', 'label' => 'الدرجة', 'type' => 'text', 'col' => 3],
        ['name' => 'rank', 'label' => 'الترتيب', 'type' => 'text', 'col' => 3],
        ['name' => 'grade_label', 'label' => 'الصف', 'type' => 'text', 'col' => 6],
        ['name' => 'position', 'label' => 'الترتيب في العرض', 'type' => 'number', 'col' => 3],
        ['name' => 'photo', 'label' => 'رابط الصورة (اختياري)', 'type' => 'text', 'col' => 3],
    ];

    protected array $rules = [
        'name' => ['required', 'string', 'max:80'],
        'score' => ['nullable', 'string', 'max:40'],
        'rank' => ['nullable', 'string', 'max:20'],
        'grade_label' => ['nullable', 'string', 'max:60'],
        'position' => ['nullable', 'integer', 'min:0', 'max:999'],
        'photo' => ['nullable', 'string', 'max:255'],
    ];

    protected array $attributes = ['name' => 'اسم الطالب'];

    protected function prepare(\Illuminate\Http\Request $request, array $data): array
    {
        $data = parent::prepare($request, $data);
        $data['position'] = $data['position'] ?? 0;

        return $data;
    }
}
