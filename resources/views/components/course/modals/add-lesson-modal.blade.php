<div class="modal modal-blur fade" id="modal-lesson" tabindex="-1" role="dialog" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Lesson</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12 mb-3">
                        <label class="form-label">Lesson Title</label>
                        <input type="text" class="form-control" wire:model="lesson_title"
                            placeholder="e.g. Introduction to PHP">
                        <x-error-validation field="lesson_title" />
                    </div>

                    <div class="col-lg-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" rows="3" wire:model="lesson_description"
                            placeholder="Short summary of the lesson"></textarea>
                        <x-error-validation field="lesson_description" />
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Lesson Type</label>
                        <select class="form-select" wire:model="lesson_type">
                            <option value="" >Please Select</option>
                            <option value="lesson">Normal Lesson</option>
                            <option value="live">Live Class</option>
                        </select>
                        <x-error-validation field="lesson_type" />
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">File Type</label>
                        <select class="form-select" wire:model="lesson_file_type">
                            <option value="">Please Select</option>
                            @foreach (config('lesson.file_type') as $value=>$lesson)
                            <option value="{{ $value }}">{{ $lesson }}</option>
                            @endforeach
                        </select>
                        <x-error-validation field="lesson_file_type" />
                    </div>


                    <div class="col-lg-6 mb-3">
                        <div class="add_course_basic_info_imput" wire:ignore>
                            <label class="form-label">Storage <b>(optional)</b></label>
                            <select wire:model.live="lesson_video_storage" class="form-control" id="lesson_storage">
                                <option value="">Please Select</option>
                                @foreach (config('lesson.video_storage') as $value=>$storage)
                                <option value="{{ $value }}">{{ $storage }}</option>
                                @endforeach
                            </select>
                        </div>
                        <x-error-validation field="lesson_video_storage" />
                    </div>


                    @if ($lesson_video_storage === 'upload')
                    <div class="col-lg-6 mb-3" wire:key="lesson-upload-section">
                        <div class="add_course_basic_info_imput">
                            <label>Upload File</label>
                            <div class="input-group" wire:ignore>
                                <span class="input-group-btn">
                                    <a id="lfm" data-input="thumbnail" data-preview="holder"
                                        class="btn btn-primary text-white">
                                        <i class="fa fa-file"></i> Choose File
                                    </a>
                                </span>
                                <input id="thumbnail" class="form-control" type="text" name="file_path"
                                    wire:model.blur="file_path" value="{{ $file_path }}">
                            </div>
                            <div id="holder" style="margin-top:15px;max-height:100px;">
                            @if ($file_path)
                                <img id="lesson_preview_img" src="{{ $file_path }}" style="height: 5rem;">
                            @endif
                            </div>
                        </div>
                    </div>
                    @endif

                    @if (in_array($lesson_video_storage, ['youtube', 'vimeo', 'external_link']))
                    <div class="col-lg-6 mb-3" wire:key="lesson-link-section">
                        <div class="add_course_basic_info_imput">
                            <label>Video / Asset Link</label>
                            <input type="text" class="form-control" wire:model.live="file_path"
                                placeholder="Paste the link here">
                        </div>
                    </div>
                    @endif

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Duration (Optional)</label>
                        <input type="text" class="form-control" wire:model="lesson_duration" placeholder="e.g. 10:30">
                    </div>

                </div>

                <div class="row mt-2">
                    <div class="col-lg-4">
                        <label class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" wire:model="is_preview">
                            <span class="form-check-label">Free Preview</span>
                        </label>
                        <x-error-validation field="is_preview" />
                    </div>
                    <div class="col-lg-4">
                        <label class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" wire:model="lesson_downloadable">
                            <span class="form-check-label">Downloadable</span>
                        </label>
                        <x-error-validation field="lesson_downloadable" />
                    </div>
                    <div class="col-lg-4">
                        <label class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" wire:model="lesson_status" checked>
                            <span class="form-check-label">Active</span>
                        </label>
                        <x-error-validation field="lesson_status" />
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
                <button type="button" wire:click="addLesson" class="btn btn-primary">
                    <span wire:loading wire:target="addLesson" class="spinner-border spinner-border-sm me-2"></span>
                    Save Lesson
                </button>
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script>
    function initLessonFileManager() {
        // تأكد إن الزرار موجود
        if ($('#lfm').length) {
            // تشغيل الـ File Manager
            $('#lfm').filemanager('file');

            // مراقبة التغيير في الحقل النصي (لما تختار ملف)
            $('#thumbnail').on('change', function() {
                let filePath = $(this).val();

                // 1. تحديث القيمة في Livewire فوراً
                @this.set('file_path', filePath);

                // 2. تحديث الصورة في المودال يدوياً عشان تظهر "دايركت"
                // بنشوف لو العنصر موجود، نغير الـ src ونعمله show
                let previewImg = $('#lesson_preview_img');
                if (previewImg.length) {
                    previewImg.attr('src', filePath).show();
                } else {
                    // لو الـ img مش موجودة أصلاً (بسبب الـ if في الـ blade) 
                    // الـ div اللي اسمه holder هينزل جواه الصورة
                    $('#holder').html('<img id="lesson_preview_img" src="' + filePath + '" style="height: 5rem;">');
                }
            });
        }
    }

    // تشغيل عند تحميل الصفحة أول مرة
    $(document).ready(function() {
        initLessonFileManager();
    });

    // مهم جداً: إعادة التشغيل عند فتح المودال (عشان الـ DOM بيتغير)
    $(document).on('shown.bs.modal', '#modal-lesson', function () {
        initLessonFileManager();
    });

    // إعادة التشغيل بعد أي تحديث من Livewire (زي تغيير الـ Storage)
    document.addEventListener('livewire:updated', function () {
        initLessonFileManager();
    });
</script>
@endpush