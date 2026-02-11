<div class="tab-content" id="pills-tabContent">
    {{-- session alert --}}
    @if (session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    {{-- End session alert --}}
    <div class="add_course_content">
        <div class="add_course_content_btn_area d-flex flex-wrap justify-content-between">
            {{-- Add New Chapter Button --}}
            <button class="common_btn" data-bs-toggle="modal" data-bs-target="#modal-course">Add New Chapter</button>
            <a class="common_btn" href="#">Short Chapter</a>
        </div>
        <div class="accordion sortable-chapters" id="accordionExample">
            @forelse ($chapters as $chapter)
            <div class="accordion-item" data-id="{{ $chapter->id }}" wire:key="chapter-{{ $chapter->id }}">
                <h2 class="accordion-header chapter-sort-handle">

                    <button class="accordion-button collapsed flex-grow-1" type="button" data-bs-toggle="collapse"
                        wire:click="toggleChapter({{ $chapter->id }})" data-bs-target="#collapse-{{ $chapter->id }}"
                        aria-expanded="false" aria-controls="collapse-{{ $chapter->id }}">
                        {{ $chapter->title }}
                    </button>

                    <div class="add_course_content_action_btn">
                        <div class="dropdown">
                            <div class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="far fa-plus" aria-hidden="true"></i>
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" data-bs-toggle="modal"
                                        wire:click="$set('lesson_chapter_id', {{ $chapter->id }})"
                                        data-bs-target="#modal-lesson" href="javascript:void(0);">Add Lesson</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#">Add Document</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#">Add Quiz</a>
                                </li>
                            </ul>
                        </div>

                        <a class="arrow chapter-sort-handle" href="javascript:void(0);">
                            <i class="fas fa-arrows-alt fa-lg "></i>
                        </a>
                        {{-- edit button --}}
                        <a class="edit" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modal-course"
                            wire:click="editChapter({{ $chapter->id }})">
                            <i class="far fa-edit" aria-hidden="true"></i>
                        </a>
                        {{-- delete button --}}
                        <a class="del" wire:click="deleteChapter({{ $chapter->id }})"
                            wire:confirm="Are you sure you want to delete this chapter and all its lessons?"
                            href="javascript:void(0);"><i class="fas fa-trash-alt" aria-hidden="true"></i></a>
                    </div>
                </h2>
                <div id="collapse-{{ $chapter->id }}"
                    class="accordion-collapse collapse {{ $openedChapter == $chapter->id ? 'show' : '' }}"
                    data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        {{-- 1. ضيف كلاس sortable-list للـ ul --}}
                        <ul class="item_list sortable-list" data-chapter-id="{{ $chapter->id }}">
                            @forelse ($chapter->lessons as $lesson)

                            {{-- 2. ضيف data-id للـ li عشان نعرف ده أنهي درس --}}
                            <li class="sort-handle" data-id="{{ $lesson->id }}" wire:key="lesson-{{ $lesson->id }}">
                                <span>{{ $lesson->title }}</span>
                                <div class="add_course_content_action_btn">

                                    {{-- edit lesson --}}
                                    <a class="edit" wire:click="editLesson({{ $lesson->id }})" data-bs-toggle="modal"
                                        data-bs-target="#modal-lesson" href="javascript:void(0);"><i
                                            class="far fa-edit"></i></a>

                                    {{-- delete lesson --}}
                                    <a class="del" wire:click="deleteLesson({{ $lesson->id }})"
                                        wire:confirm="Are you sure?" href="javascript:void(0);"><i
                                            class="fas fa-trash-alt"></i></a>

                                    {{-- 3. ضيف كلاس sort-handle للأيقونة --}}
                                    <a class="arrow sort-handle" href="javascript:void(0);"><i
                                            class="fas fa-arrows-alt"></i></a>
                                </div>
                            </li>
                            @empty
                            <li class="no-drag">No Lessons Found</li>
                            @endforelse
                        </ul>
                        <div class="accordion accordion-flush" id="accordionFlushExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseOne" aria-expanded="false"
                                        aria-controls="flush-collapseOne">
                                        <span>Accordion Item #1</span>
                                    </button>
                                    <div class="add_course_content_action_btn">
                                        <div class="dropdown">
                                            <div class="btn btn-secondary dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="far fa-plus" aria-hidden="true"></i>
                                            </div>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="#">Add
                                                        Lesson</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#">Add
                                                        Document</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#">Add
                                                        Quiz</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <a class="edit" href="#"><i class="far fa-edit" aria-hidden="true"></i></a>
                                        <a class="del" href="#"><i class="fas fa-trash-alt" aria-hidden="true"></i></a>
                                    </div>
                                </h2>
                                <div id="flush-collapseOne" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        Placeholder content for this accordion,
                                        which is intended to demonstrate the
                                        <code>.accordion-flush</code> class. This
                                        is the first item's accordion body.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="card">
                <div class="card-body">
                    <div class="empty">
                        <div class="empty-img"><img src="{{ asset('assets/img/illustrations/page-not-found.svg') }}"
                                height="128" alt=""></div>
                        <p class="text-muted">No data found</p>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>


@include('components.course.modals.add-chapter-modal')

@include('components.course.modals.add-lesson-modal')