<?php

namespace App\Support;

use App\Models\Grade;
use App\Models\Lesson;
use App\Models\Subject;
use App\Models\User;

/** Progress maths shared by the public pages and both dashboards. */
class Learning
{
    public static function lessonIdsForGrade(Grade $grade): array
    {
        return Lesson::whereIn('unit_id', $grade->units()->select('id'))->pluck('id')->all();
    }

    public static function completedIds(?User $user): array
    {
        return $user ? $user->completedLessons()->pluck('lessons.id')->all() : [];
    }

    /** @return array{total:int,done:int,percent:int} */
    public static function forGrade(?User $user, Grade $grade): array
    {
        $total = count(self::lessonIdsForGrade($grade));
        $done = count(array_intersect(self::completedIds($user), self::lessonIdsForGrade($grade)));

        return ['total' => $total, 'done' => $done, 'percent' => $total > 0 ? (int) round($done / $total * 100) : 0];
    }

    /** @return array{total:int,done:int,percent:int} */
    public static function forSubject(?User $user, Subject $subject): array
    {
        $ids = $subject->lessons()->pluck('id')->all();
        $done = count(array_intersect(self::completedIds($user), $ids));

        return ['total' => count($ids), 'done' => $done, 'percent' => count($ids) > 0 ? (int) round($done / count($ids) * 100) : 0];
    }

    /** The lesson the student stopped at, for "كمّل من حيث ما وقفت". */
    public static function resumeLesson(?User $user): ?Lesson
    {
        if (! $user) {
            return null;
        }

        $view = \App\Models\LessonView::where('user_id', $user->id)
            ->where('position', '>', 0)
            ->latest('updated_at')
            ->first();

        return $view?->lesson;
    }

    /** Order lessons of a subject as a flat list (unit order, then lesson order). */
    public static function orderedLessons(Subject $subject): array
    {
        $out = [];
        foreach ($subject->units()->with(['lessons' => fn ($q) => $q->orderBy('position')])->get() as $unit) {
            foreach ($unit->lessons as $lesson) {
                $out[] = $lesson;
            }
        }

        return $out;
    }

    public static function siblings(Lesson $lesson): array
    {
        $subject = $lesson->unit?->subject;
        $list = $subject ? self::orderedLessons($subject) : [];

        $index = null;
        foreach ($list as $i => $item) {
            if ($item->id === $lesson->id) {
                $index = $i;
                break;
            }
        }

        return [
            'prev' => $index !== null && isset($list[$index - 1]) ? $list[$index - 1] : null,
            'next' => $index !== null && isset($list[$index + 1]) ? $list[$index + 1] : null,
            'index' => $index === null ? null : $index + 1,
            'total' => count($list),
        ];
    }
}
