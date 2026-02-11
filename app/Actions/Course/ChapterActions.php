<?php

namespace App\Actions\Course;

use App\Models\CourseChapter;

class ChapterActions
{
    public function create(int $courseId, string $title): CourseChapter
    {
        $lastOrder = CourseChapter::where('course_id', $courseId)->max('order') ?? 0;

        return CourseChapter::create([
            'title' => $title,
            'course_id' => $courseId,
            'instructor_id' => auth()->id(),
            'order' => $lastOrder + 1,
        ]);
    }

    public function update(int $chapterId, string $title): bool
    {
        return CourseChapter::find($chapterId)->update(['title' => $title]);
    }

    public function delete(int $chapterId): bool
    {
        $chapter = CourseChapter::where('instructor_id', auth()->id())
            ->findOrFail($chapterId);

        $chapter->lessons()->delete();
        return $chapter->delete();
    }

    public function reorder(array $items): void
    {
        foreach ($items as $item) {
            CourseChapter::where('id', $item['id'])
                ->update(['order' => $item['order']]);
        }
    }

    public function getForCourse(int $courseId): \Illuminate\Database\Eloquent\Collection
    {
        return CourseChapter::with('lessons')
            ->where('course_id', $courseId)
            ->where('instructor_id', auth()->id())
            ->orderBy('order')
            ->get();
    }
}
