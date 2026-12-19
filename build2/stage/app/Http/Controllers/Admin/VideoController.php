<?php

namespace App\Http\Controllers\Admin;

class VideoController extends ResourceController
{
    protected string $model = \App\Models\Video::class;
    protected string $title = 'الفيديوهات';
    protected string $routeName = 'admin.videos';

    protected array $columns = [
        ['key' => 'title', 'label' => 'العنوان'],
        ['key' => 'grade_label', 'label' => 'الصف'],
        ['key' => 'youtube_id', 'label' => 'YouTube ID'],
        ['key' => 'position', 'label' => 'الترتيب'],
    ];

    protected array $fields = [
        ['name' => 'title', 'label' => 'عنوان الفيديو', 'type' => 'text', 'col' => 6, 'required' => true],
        ['name' => 'grade_label', 'label' => 'الصف / الوصف', 'type' => 'text', 'col' => 6],
        ['name' => 'youtube_id', 'label' => 'YouTube Video ID', 'type' => 'text', 'col' => 6, 'required' => true,
            'hint' => 'الجزء اللي بعد v= في اللينك، مثال: dnzr35bAfjc'],
        ['name' => 'position', 'label' => 'الترتيب', 'type' => 'number', 'col' => 3],
        ['name' => 'is_featured', 'label' => 'يظهر في الرئيسية', 'type' => 'checkbox', 'col' => 3],
        ['name' => 'description', 'label' => 'وصف مختصر', 'type' => 'textarea', 'col' => 12],
    ];

    protected array $rules = [
        'title' => ['required', 'string', 'max:180'],
        'grade_label' => ['nullable', 'string', 'max:120'],
        'youtube_id' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]{6,20}$/'],
        'position' => ['nullable', 'integer', 'min:0', 'max:999'],
        'is_featured' => ['nullable', 'boolean'],
        'description' => ['nullable', 'string', 'max:500'],
    ];

    protected array $attributes = ['title' => 'العنوان', 'youtube_id' => 'YouTube ID'];

    protected function prepare(\Illuminate\Http\Request $request, array $data): array
    {
        $data = parent::prepare($request, $data);
        $data['position'] = $data['position'] ?? 0;

        return $data;
    }
}
