<?php

use App\Models\Level;
use App\Models\Course;
use Livewire\Component;
use App\Models\Category;
use App\Models\Language;
use App\Traits\FileUpload;
use App\Models\CourseLevel;
use Illuminate\Support\Str;
use App\Models\CourseChapter;
use Livewire\WithFileUploads;
use App\Models\CourseLanguage;
use App\Models\CourseChapterLesson;
use Illuminate\Validation\ValidationException;

new class extends Component {
    use FileUpload, WithFileUploads;

    /* ========= Wizard Control ========= */
    public int $step = 1;
    /* ========= Models Data (Lists) ========= */
    public $categories, $levels, $languages, $chapters, $lessons;
    /* ========= Form Fields (Step 1) ========= */
    public $course; // The draft model
    public $title, $slug, $seo_description, $thumbnail, $price, $discount, $description, $demo_video_storage, $demo_video_source;

    /* ========= Form Fields (Step 2) ========= */
    public $capacity, $duration, $category_id, $level_id, $language_id;
    public $qna = false,
        $certificate = false,
        $others = false;
    /* ========= Form Fields (Step 3) ========= */
    public $chapter_title, $chapter_order;
    /* ========= Form Fields (Step 3 - Lessons) ========= */
    public $lesson_chapter_id; // محتاجين نعرف الدرس هيتبع أنهي شابتر
    public $lesson_title, $lesson_description, $lesson_video_storage, $lesson_file_type, $lesson_type;
    public $file_path, $file_link, $finalFilePath; // الرابط اللي جاي من الـ File Manager للدرس
    public $order, $lesson_duration;
    public $is_preview = false,
        $lesson_downloadable = false,
        $lesson_status = true;

    /* ========= Form Fields (Step 4 - Finish) ========= */
    public $status, $message_for_reviewer;

    public $selected_chapter_id, $selected_lesson_id; // لتخزين ID الشابتر اللي بنعدله
    public $is_edit_mode = false; // عشان نعرف المودال إننا بنعمل تعديل مش إضافة

    public $openedChapter = null;
    public function toggleChapter($id)
    {
        if ($this->openedChapter == $id) {
            $this->openedChapter = null;
        } else {
            $this->openedChapter = $id;
        }
    }
    public function addChapter()
    {
        $this->validate([
            'chapter_title' => 'required|min:3',
        ]);

        if ($this->is_edit_mode) {
            $chapter = CourseChapter::find($this->selected_chapter_id);
            $chapter->update(['title' => $this->chapter_title]);
        } else {
            $lastOrder = CourseChapter::where('course_id', $this->course->id)->max('order') ?? 0;
            $data['order'] = $lastOrder + 1;
            CourseChapter::create([
                'title' => $this->chapter_title,
                'course_id' => $this->course->id,
                'instructor_id' => auth()->id(),
                'order' => $data['order'],
            ]);
        }

        $this->chapters = CourseChapter::where('course_id', $this->course->id)
            ->where('instructor_id', auth()->id())
            ->get();

        $this->reset(['chapter_title', 'is_edit_mode', 'selected_chapter_id']);
        // نقفل المودال ونبعت رسالة نجاح
        $this->dispatch('close-modal');
        if ($this->is_edit_mode) {
            session()->flash('success', 'Chapter Updated successfully');
        }
        session()->flash('success', 'Chapter Added successfully');
    }

    public function editChapter($id)
    {
        $this->is_edit_mode = true;
        $chapter = CourseChapter::findOrFail($id);

        $this->selected_chapter_id = $id;
        $this->chapter_title = $chapter->title; // نضع الاسم الحالي في الانبوت

        // نفتح المودال عن طريق السكريبت
        $this->dispatch('open-modal', id: 'modal-course');
    }

    public function deleteChapter($id)
    {
        $chapter = CourseChapter::where('instructor_id', auth()->id())->findOrFail($id);

        $chapter->lessons()->delete();

        // حذف الشابتر
        $chapter->delete();
        $this->chapters = CourseChapter::where('course_id', $this->course->id)
            ->where('instructor_id', auth()->id())
            ->get();
        session()->flash('success', 'Chapter Deleted successfully');
    }

    public function addLesson()
    {
        $this->validate([
            'lesson_title' => 'required|min:3',
            'lesson_description' => 'required|min:3',
            'lesson_type' => 'required|in:lesson,live',
            'lesson_file_type' => 'required|in:video,audio,pdf,image',
            'lesson_video_storage' => 'required|in:' . implode(',', array_keys(config('lesson.video_storage'))),
            // 'file_path' => $this->lesson_video_storage === 'upload' ? 'required|file|max:51200' : 'nullable',
            'file_link' => in_array($this->lesson_video_storage, ['youtube', 'vimeo', 'external_link']) ? 'required|url' : 'nullable',
            'lesson_duration' => 'nullable',
            'is_preview' => 'nullable|boolean',
            'lesson_downloadable' => 'nullable|boolean',
            'lesson_status' => 'nullable|boolean',
        ]);

        $finalFilePath = null;

        if ($this->lesson_video_storage === 'upload' && $this->file_path) {
            if ($this->is_edit_mode) {
                $oldLesson = CourseChapterLesson::find($this->selected_lesson_id);

                if ($oldLesson && $oldLesson->file_path) {
                    $this->deleteFile($oldLesson->file_path);
                }
            }
            $finalFilePath = $this->uploadFile($this->file_path, 'Uploads/lessons');
        }

        if (in_array($this->lesson_video_storage, ['youtube', 'vimeo', 'external_link'])) {
            $finalFilePath = $this->file_link;
        }

        $data = [
            'title' => $this->lesson_title,
            'description' => $this->lesson_description,
            'chapter_id' => $this->lesson_chapter_id,
            'course_id' => $this->course->id,
            'instructor_id' => auth()->id(),
            'file_path' => $finalFilePath,
            'storage' => $this->lesson_video_storage,
            'file_type' => $this->lesson_file_type,
            'downloadable' => $this->lesson_downloadable ? 1 : 0,
            'is_preview' => $this->is_preview ? 1 : 0,
            'status' => $this->lesson_status ? 1 : 0,
            'lesson_type' => $this->lesson_type,
            'duration' => $this->lesson_duration,
        ];

        if ($this->is_edit_mode) {
            CourseChapterLesson::find($this->selected_lesson_id)->update($data);
        } else {
            $lastOrder = CourseChapterLesson::where('chapter_id', $this->lesson_chapter_id)->max('order') ?? 0;
            $data['order'] = $lastOrder + 1;
            CourseChapterLesson::create($data);
        }

        $this->reset(['lesson_title', 'lesson_description', 'lesson_type', 'lesson_file_type', 'lesson_video_storage', 'file_path', 'file_link', 'lesson_duration', 'lesson_chapter_id', 'selected_lesson_id', 'is_edit_mode']);

        $this->dispatch('close-modal');

        session()->flash('success', $this->is_edit_mode ? 'Lesson updated successfully!' : 'Lesson added successfully!');
    }

    public function updatedLessonVideoStorage()
    {
        $this->file_path = null;
        $this->file_link = null;
    }

    protected $listeners = ['lessonsSorted', 'chaptersSorted'];

    public function chaptersSorted($items)
    {
        foreach ($items as $item) {
            CourseChapter::where('id', $item['id'])->update([
                'order' => $item['order'],
            ]);
        }

        // إعادة تحميل
        $this->chapters = CourseChapter::with('lessons')
            ->where('course_id', $this->course->id)
            ->where('instructor_id', auth()->id())
            ->orderBy('order')
            ->get();
    }
    public function lessonsSorted($items)
    {
        foreach ($items as $item) {
            CourseChapterLesson::where('id', $item['id'])->update(['order' => $item['order']]);
        }
    }

    public function editLesson($id)
    {
        $this->is_edit_mode = true;
        $this->selected_lesson_id = $id;

        $lesson = CourseChapterLesson::findOrFail($id);

        // ملء جميع الحقول بالبيانات الحالية
        $this->lesson_title = $lesson->title;
        $this->lesson_description = $lesson->description;
        $this->lesson_chapter_id = $lesson->chapter_id;
        $this->lesson_type = $lesson->lesson_type;
        $this->lesson_file_type = $lesson->file_type;
        $this->lesson_video_storage = $lesson->storage;
        $this->file_path = $lesson->file_path;
        $this->lesson_duration = $lesson->duration;
        $this->order = $lesson->order;
        $this->is_preview = (bool) $lesson->is_preview;
        $this->lesson_downloadable = (bool) $lesson->downloadable;
        $this->lesson_status = (bool) $lesson->status;
    }

    public function deleteLesson($id)
    {
        $lesson = CourseChapterLesson::findOrFail($id);
        $lesson->delete();
        $this->chapters = CourseChapter::where('course_id', $this->course->id)
            ->where('instructor_id', auth()->id())
            ->with('lessons')
            ->get();
        session()->flash('success', 'Lesson Deleted successfully');
    }

    public function cancel()
    {
        if ($this->course && $this->course->exists) {
            $this->course->delete();
        }

        return redirect()->route('instructor.courses.index');
    }

    public function mount($course = null)
    {
        if ($course) {
            $this->course = $course;
        } else {
            $this->course = Course::firstOrCreate(
                [
                    'instructor_id' => auth('web')->id(),
                    'status' => 'draft',
                    
                ],
                [],
            );
        }

        $this->fill($this->course->only(['title', 'slug', 'seo_description', 'price', 'discount', 'description', 'capacity', 'duration', 'category_id', 'level_id', 'language_id', 'qna', 'certificate', 'others', 'demo_video_storage', 'demo_video_source']));

        $this->categories = Category::all();
        $this->levels = CourseLevel::where('is_active', 1)->get();
        $this->languages = CourseLanguage::where('is_active', 1)->get();
        $this->chapters = CourseChapter::with('lessons')
            ->where('course_id', $this->course->id)
            ->where('instructor_id', auth()->id())
            ->get();
    }

    public function updatedDemoVideoStorage()
    {
        $this->demo_video_source = null;
    }

    protected function stepOneData(): array
    {
        $step = [
            'title' => $this->title,
            'slug' => $this->slug,
            'price' => $this->price,
            'demo_video_storage' => $this->demo_video_storage,
            'demo_video_source' => $this->demo_video_source,
            'discount' => $this->discount,
            'description' => $this->description,
            'seo_description' => $this->seo_description,
            'thumbnail' => $this->handleThumbnail(),
        ];

        return $step;
    }

    protected function stepTwoData(): array
    {
        return [
            'capacity' => $this->capacity,
            'duration' => $this->duration,
            'category_id' => $this->category_id,
            'level_id' => $this->level_id,
            'language_id' => $this->language_id,
            'qna' => $this->qna,
            'certificate' => $this->certificate,
        ];
    }

    protected function allRules()
    {
        return [
            // Step 1
            'title' => 'required|min:5|max:255',
            'slug' => 'required|unique:courses,slug,' . $this->course->id,
            'price' => 'required|numeric|min:0',
            'description' => 'required|min:20',
            'seo_description' => 'required|min:20',
            'demo_video_storage' => 'required',
            'thumbnail' => 'nullable|image|max:2048',

            // Step 2
            'duration' => 'required|numeric|min:1',
            'category_id' => 'required|exists:categories,id',
            'level_id' => 'required|exists:course_levels,id',
            'language_id' => 'required|exists:course_languages,id',

            // Step 4
            'status' => 'required|in:draft,pending,active,rejected',
            'message_for_reviewer' => 'nullable|string|max:1000',
        ];
    }
    protected function rules()
    {
        if ($this->step === 1) {
            $rules = [
                'title' => 'required|min:5|max:255',
                'slug' => 'required|unique:courses,slug,' . $this->course->id,
                'price' => 'required|numeric|min:0',
                'description' => 'required|min:20',
                'seo_description' => 'required|min:20',
                'demo_video_storage' => 'required',
                'thumbnail' => 'nullable|image|max:2048',
            ];

            if (in_array($this->demo_video_storage, ['youtube', 'vimeo', 'external_link'])) {
                $rules['demo_video_source'] = 'required|url';
            }

            return $rules;
        }

        if ($this->step === 2) {
            return [
                'duration' => 'required|numeric|min:1',
                'category_id' => 'required|exists:categories,id',
                'level_id' => 'required|exists:course_levels,id',
                'language_id' => 'required|exists:course_languages,id',
            ];
        }

        if ($this->step === 4) {
            return [
                'status' => 'required|in:draft,pending,active,rejected',
                'message_for_reviewer' => 'nullable|string|max:1000',
            ];
        }

        return [];
    }

    public function nextStep()
    {
        $this->validate();
        if ($this->step === 1) {
            $this->course->update($this->stepOneData());
        } elseif ($this->step === 2) {
            $this->course->update($this->stepTwoData());
        }

        $this->step++;
    }

    public function backStep()
    {
        if ($this->step > 1) {
            $this->step--;
            $this->dispatch('sync-tabs', step: $this->step);
        }
    }

    protected function handleThumbnail()
    {
        if (!$this->thumbnail) {
            return $this->course->thumbnail;
        }

        if ($this->course->thumbnail && file_exists(public_path($this->course->thumbnail))) {
            unlink(public_path($this->course->thumbnail));
        }

        return $this->uploadFile($this->thumbnail, 'Uploads/courses');
    }

    protected function goToStepWithError($errors)
    {
        $fields = array_keys($errors->toArray());

        foreach ($fields as $field) {
            // Step 1
            if (in_array($field, ['title', 'slug', 'price', 'description', 'seo_description', 'demo_video_storage', 'demo_video_source', 'thumbnail'])) {
                $this->step = 1;
                return;
            }

            // Step 2
            if (in_array($field, ['duration', 'category_id', 'level_id', 'language_id'])) {
                $this->step = 2;
                return;
            }

            // Step 4
            if (in_array($field, ['status', 'message_for_reviewer'])) {
                $this->step = 4;
                return;
            }
        }
    }
    public function saveAll()
    {
        $isNew = $this->course->status === 'draft';
        try {
            $this->validate($this->allRules());
        } catch (ValidationException $e) {
            $this->goToStepWithError($e->validator->errors());

            throw $e; // مهم علشان يظهر الايرور في الواجهة
        }
        $this->course->update(
            array_merge($this->stepOneData(), $this->stepTwoData(), [
                'thumbnail' => $this->handleThumbnail(),
                'message_for_reviewer' => $this->message_for_reviewer,
                'status' => $this->status,
            ]),
        );

        $message = $isNew ? 'Course Created Successfully!' : 'Course Updated Successfully!';
        return redirect()->route('instructor.courses.index')->with('success', $message);
    }
}; ?>

<div>

    <div class="dashboard_add_courses">

        {{-- tabs navigation --}}
        <ul class="nav nav-pills" id="courseWizardTabs">
            <li class="nav-item">
                <button class="nav-link {{ $step == 1 ? 'active' : '' }}" wire:click="$set('step', 1)">Basic
                    Info</button>
            </li>
            <li class="nav-item">
                <button class="nav-link {{ $step == 2 ? 'active' : '' }}" wire:click="$set('step', 2)">More
                    Info</button>
            </li>
            <li class="nav-item">
                <button class="nav-link {{ $step == 3 ? 'active' : '' }}" wire:click="$set('step', 3)">Course
                    Contents</button>
            </li>
            <li class="nav-item">
                <button class="nav-link {{ $step == 4 ? 'active' : '' }}" wire:click="$set('step', 4)">Finish</button>
            </li>
        </ul>


        <div class="tab-content mt-4">
            {{-- ===== STEP 1: Basic Info ===== --}}

            @if ($step === 1)
                @include('components.course.basic-info')
            @endif

            {{-- ===== STEP 2: More Info ===== --}}
            @if ($step === 2)
                @include('components.course.more-info')
            @endif

            {{-- ===== STEP 3: Course Content ===== --}}
            @if ($step === 3)
                @include('components.course.course-content')
            @endif

            {{-- ===== STEP 4: Finish ===== --}}
            @if ($step === 4)
                @include('components.course.finish-course')
            @endif

        </div>

    </div>

    @push('scripts')
        <script>
            // ده الكود اللي بيقفل المودال لما الـ Component يخلص شغل
            window.addEventListener('close-modal', event => {
                const modalElement = document.getElementById('modal-course');
                const modalInstance = bootstrap.Modal.getInstance(modalElement);
                if (modalInstance) {
                    modalInstance.hide();
                }

                // اختياري: لو عاوز تمسح الـ Backdrop السودا لو فضلت موجودة
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open').css('overflow', '');
            });
        </script>

        <script>
            window.addEventListener('close-modal', event => {
                // استخدم ID المودال بتاعك هنا
                $('#modal-lesson').modal('hide');
            });
        </script>
    @endpush


    {{-- script for drag items --}}
    @push('scripts')
        {{-- استدعاء المكتبة الأصلية --}}
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

        {{-- script for lessons --}}
        <script>
            function initLessonsSortable() {
                document.querySelectorAll('.sortable-list').forEach(el => {
                    el.classList.remove('initialized'); // أزل الكلاس قبل التهيئة
                    if (el.classList.contains('initialized')) return;

                    new Sortable(el, {
                        handle: '.sort-handle',
                        animation: 150,
                        ghostClass: 'bg-light',
                        onEnd: function() {
                            let items = [];
                            el.querySelectorAll('li[data-id]').forEach((li, index) => {
                                items.push({
                                    id: li.getAttribute('data-id'),
                                    order: index + 1
                                });
                            });
                            @this.call('lessonsSorted', items);
                        }
                    });

                    el.classList.add('initialized');
                });
            }

            // تشغيل لما الأكورديون يتفتح عشان نضمن إن العناصر بقت مرئية
            document.addEventListener('click', function(e) {
                if (e.target.closest('.accordion-button')) {
                    setTimeout(initLessonsSortable, 300);
                }
            });
        </script>

        {{-- script for chapters drag --}}
        <script>
            function initChaptersSortable() {

                document.querySelectorAll('.sortable-chapters').forEach(el => {

                    // امنع duplicate init
                    if (el._sortable) {
                        el._sortable.destroy();
                    }

                    el._sortable = new Sortable(el, {

                        handle: '.chapter-sort-handle',
                        animation: 150,
                        ghostClass: 'bg-light',

                        onEnd: function() {

                            let items = [];

                            el.querySelectorAll('.accordion-item[data-id]').forEach((item, index) => {
                                items.push({
                                    id: item.dataset.id,
                                    order: index + 1
                                });
                            });

                            Livewire.find(el.closest('[wire\\:id]').getAttribute('wire:id'))
                                .call('chaptersSorted', items);
                        }
                    });
                });
            }


            // أول تحميل
            document.addEventListener('DOMContentLoaded', initChaptersSortable);

            // بعد أي render من Livewire v4
            document.addEventListener('livewire:navigated', initChaptersSortable);

            // fallback مهم جداً
            setTimeout(initChaptersSortable, 500);


            // لما الأكورديون يتفتح
            document.addEventListener('click', function(e) {
                if (e.target.closest('.accordion-button')) {
                    setTimeout(initChaptersSortable, 300);
                }
            });
        </script>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('livewire:load', function() {

                document.querySelectorAll('.sortable-list').forEach(el => {

                    new Sortable(el, {
                        handle: '.sort-handle',
                        animation: 150,

                        onEnd: function() {

                            let items = [];

                            el.querySelectorAll('li[data-id]').forEach((li, index) => {
                                items.push({
                                    id: li.dataset.id,
                                    order: index
                                });
                            });

                            Livewire.emit('lessonsSorted', items);
                        }
                    });

                });

            });
        </script>
    @endpush


</div>
