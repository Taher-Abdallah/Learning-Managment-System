<?php

namespace App\Actions\Course;

use App\Models\CourseChapterLesson;

class LessonActions
{
    public function create(array $data, int $chapterId): CourseChapterLesson
    {
        $lastOrder = CourseChapterLesson::where('chapter_id', $chapterId)->max('order') ?? 0;
        $data['order'] = $lastOrder + 1;

        return CourseChapterLesson::create($data);
    }

    public function update(int $lessonId, array $data): bool
    {
        return CourseChapterLesson::find($lessonId)->update($data);
    }

    public function delete(int $lessonId): bool
    {
        return CourseChapterLesson::findOrFail($lessonId)->delete();
    }

    public function reorder(array $items): void
    {
        foreach ($items as $item) {
            CourseChapterLesson::where('id', $item['id'])
                ->update(['order' => $item['order']]);
        }
    }
}
