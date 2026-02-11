<?php

namespace App\Livewire\Instructor;

use App\Models\Course;
use App\Models\Category;
use App\Models\CourseLevel;
use App\Models\CourseLanguage;
use App\Models\CourseChapter;
use App\Models\CourseChapterLesson;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;
use App\Traits\FileUpload;
use App\Livewire\Forms\Course\BasicInfoForm;
use App\Livewire\Forms\Course\MoreInfoForm;
use App\Livewire\Forms\Course\LessonForm;
use App\Actions\Course\ChapterActions;
use App\Actions\Course\LessonActions;
use App\Livewire\Traits\HandlesCourseThumbnail;
use App\Livewire\Traits\HandlesWizardNavigation;
use Illuminate\Validation\ValidationException;

class CourseWizard extends Component
{
    use FileUpload,
        WithFileUploads,
        HandlesCourseThumbnail,
        HandlesWizardNavigation;

    // Forms
    public BasicInfoForm $basicInfo;
    public MoreInfoForm $moreInfo;
    public LessonForm $lessonForm;

    // Models
    public Course $course;
    public $categories, $levels, $languages, $chapters;

    // Chapter Form
    public $chapter_title = '';
    public $selected_chapter_id;
    public $is_edit_mode = false;

    // Lesson
    public $selected_lesson_id;

    // Step 4
    public $status, $message_for_reviewer;

    // UI State
    public $openedChapter = null;

    public function mount($course = null): void
    {
        $this->initializeCourse($course);
        $this->loadFormData();
        $this->loadLookupData();
    }

    protected function initializeCourse($course): void
    {
        $this->course = $course ?? Course::firstOrCreate([
            'instructor_id' => auth()->id(),
            'status' => 'draft',
        ]);
    }

    protected function loadFormData(): void
    {
        $this->basicInfo->fill($this->course);
        $this->moreInfo->fill($this->course);
    }

    protected function loadLookupData(): void
    {
        $this->categories = Category::all();
        $this->levels = CourseLevel::where('is_active', 1)->get();
        $this->languages = CourseLanguage::where('is_active', 1)->get();
        $this->refreshChapters();
    }

    protected function refreshChapters(): void
    {
        $this->chapters = app(ChapterActions::class)->getForCourse($this->course->id);
    }

    // ==================== Wizard Navigation ====================

    protected function validateCurrentStep(): void
    {
        match ($this->step) {
            1 => $this->basicInfo->validate(),
            2 => $this->moreInfo->validate(),
            4 => $this->validate([
                'status' => 'required|in:draft,pending,active,rejected',
                'message_for_reviewer' => 'nullable|string|max:1000',
            ]),
            default => null,
        };
    }

    protected function saveCurrentStep(): void
    {
        match ($this->step) {
            1 => $this->course->update($this->basicInfo->getData()),
            2 => $this->course->update($this->moreInfo->getData()),
            default => null,
        };
    }

    // ==================== Chapter Methods ====================

    public function toggleChapter($id): void
    {
        $this->openedChapter = $this->openedChapter == $id ? null : $id;
    }

    public function addChapter(): void
    {
        $this->validate(['chapter_title' => 'required|min:3']);

        $actions = app(ChapterActions::class);

        if ($this->is_edit_mode) {
            $actions->update($this->selected_chapter_id, $this->chapter_title);
            $message = 'Chapter updated successfully';
        } else {
            $actions->create($this->course->id, $this->chapter_title);
            $message = 'Chapter added successfully';
        }

        $this->refreshChapters();
        $this->resetChapterForm();
        $this->dispatch('close-modal');
        session()->flash('success', $message);
    }

    public function editChapter($id): void
    {
        $this->is_edit_mode = true;
        $chapter = CourseChapter::findOrFail($id);
        $this->selected_chapter_id = $id;
        $this->chapter_title = $chapter->title;
        $this->dispatch('open-modal', id: 'modal-course');
    }

    public function deleteChapter($id): void
    {
        app(ChapterActions::class)->delete($id);
        $this->refreshChapters();
        session()->flash('success', 'Chapter deleted successfully');
    }

    protected function resetChapterForm(): void
    {
        $this->reset(['chapter_title', 'is_edit_mode', 'selected_chapter_id']);
    }

    // ==================== Lesson Methods ====================

    public function addLesson(): void
    {
        $this->lessonForm->validate();

        $actions = app(LessonActions::class);
        $data = $this->lessonForm->getData($this->course->id, $this->lessonForm->lesson_chapter_id);

        if ($this->is_edit_mode) {
            $actions->update($this->selected_lesson_id, $data);
            $message = 'Lesson updated successfully!';
        } else {
            $actions->create($data, $this->lessonForm->lesson_chapter_id);
            $message = 'Lesson added successfully!';
        }

        $this->resetLessonForm();
        $this->dispatch('close-modal');
        session()->flash('success', $message);
        $this->refreshChapters();
    }

    public function editLesson($id): void
    {
        $this->is_edit_mode = true;
        $this->selected_lesson_id = $id;
        $lesson = CourseChapterLesson::findOrFail($id);
        $this->lessonForm->fillFromLesson($lesson);
    }

    public function deleteLesson($id): void
    {
        app(LessonActions::class)->delete($id);
        $this->refreshChapters();
        session()->flash('success', 'Lesson deleted successfully');
    }

    protected function resetLessonForm(): void
    {
        $this->lessonForm->reset();
        $this->reset(['selected_lesson_id', 'is_edit_mode']);
    }

    // ==================== Sorting ====================

    #[On('chaptersSorted')]
    public function chaptersSorted(array $items): void
    {
        app(ChapterActions::class)->reorder($items);
        $this->refreshChapters();
    }

    #[On('lessonsSorted')]
    public function lessonsSorted(array $items): void
    {
        app(LessonActions::class)->reorder($items);
    }

    // ==================== Demo Video ====================

    public function updatedBasicInfoDemoVideoStorage(): void
    {
        $this->basicInfo->demo_video_source = null;
    }

    // ==================== Final Save ====================

    public function saveAll()
    {
        $isNew = $this->course->status === 'draft';

        try {
            $this->validateAllSteps();
        } catch (ValidationException $e) {
            $this->goToStepWithError($e->validator->errors());
            throw $e;
        }

        $this->course->update(
            array_merge(
                $this->basicInfo->getData(),
                $this->moreInfo->getData(),
                [
                    'thumbnail' => $this->handleThumbnail(),
                    'message_for_reviewer' => $this->message_for_reviewer,
                    'status' => $this->status,
                ]
            )
        );

        $message = $isNew ? 'Course Created Successfully!' : 'Course Updated Successfully!';
        return redirect()->route('instructor.courses.index')->with('success', $message);
    }

    protected function validateAllSteps(): void
    {
        $this->basicInfo->validate();
        $this->moreInfo->validate();
        $this->validate([
            'status' => 'required|in:draft,pending,active,rejected',
            'message_for_reviewer' => 'nullable|string|max:1000',
        ]);
    }

    public function render()
    {
        return view('livewire.instructor.course-wizard');
    }
}
