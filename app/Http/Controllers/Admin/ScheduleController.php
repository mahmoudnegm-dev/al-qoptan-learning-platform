<?php

namespace App\Http\Controllers\Admin;

class ScheduleController extends ResourceController
{
    protected string $model = \App\Models\ScheduleSlot::class;
    protected string $title = 'المواعيد';
    protected string $routeName = 'admin.schedule';

    protected array $columns = [
        ['key' => 'title', 'label' => 'المجموعة'],
        ['key' => 'grade_label', 'label' => 'الصف'],
        ['key' => 'day', 'label' => 'اليوم'],
        ['key' => 'time', 'label' => 'الميعاد'],
        ['key' => 'place', 'label' => 'المكان'],
    ];

    protected array $fields = [
        ['name' => 'title', 'label' => 'اسم المجموعة', 'type' => 'text', 'col' => 6, 'required' => true],
        ['name' => 'grade_label', 'label' => 'الصف', 'type' => 'text', 'col' => 6],
        ['name' => 'day', 'label' => 'اليوم', 'type' => 'text', 'col' => 4, 'hint' => 'مثال: السبت'],
        ['name' => 'time', 'label' => 'الميعاد', 'type' => 'text', 'col' => 4, 'hint' => 'مثال: 4 العصر'],
        ['name' => 'place', 'label' => 'المكان', 'type' => 'text', 'col' => 4],
        ['name' => 'note', 'label' => 'ملاحظة', 'type' => 'text', 'col' => 12],
        ['name' => 'position', 'label' => 'الترتيب', 'type' => 'number', 'col' => 3],
    ];

    protected array $rules = [
        'title' => ['required', 'string', 'max:120'],
        'grade_label' => ['nullable', 'string', 'max:60'],
        'day' => ['nullable', 'string', 'max:40'],
        'time' => ['nullable', 'string', 'max:40'],
        'place' => ['nullable', 'string', 'max:120'],
        'note' => ['nullable', 'string', 'max:200'],
        'position' => ['nullable', 'integer', 'min:0', 'max:999'],
    ];

    protected array $attributes = ['title' => 'اسم المجموعة'];

    protected function prepare(\Illuminate\Http\Request $request, array $data): array
    {
        $data = parent::prepare($request, $data);
        $data['position'] = $data['position'] ?? 0;

        return $data;
    }
}
