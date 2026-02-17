<div class="add_course_basic_info">
    <form wire:submit.prevent="nextStep">
        <div class="row">


            <div class="col-xl-12">
                <div class="add_course_basic_info_imput">
                    <label>Title *</label>
                    <input type="text" wire:model.blur="title" placeholder="Title" />
                    <x-error-validation field="title" />
                </div>
            </div>
            <div class="col-xl-12">
                <div class="add_course_basic_info_imput">
                    <label>SEO Description *</label>
                    <textarea wire:model.blur="seo_description" placeholder="SEO Description" rows="5"></textarea>
                    <x-error-validation field="seo_description" />
                </div>
            </div>


            <div class="col-xl-12">
                <div class="add_course_basic_info_imput">
                    <label>Thumbnail *</label>
                    <input type="file" wire:model="thumbnail" id="thumb_input" class="form-control" />

                    <div wire:loading wire:target="thumbnail" class="text-primary mt-2">
                        <span class="spinner-border spinner-border-sm"></span> Uploading...
                    </div>

                    @if ($thumbnail)
                        {{-- حاوية الصورة مع زر الحذف --}}
                        <div class="mt-3 position-relative d-inline-block">
                            {{-- الصورة --}}
                            <img src="{{ $thumbnail->temporaryUrl() }}"
                                style="width: 120px !important; height: 80px !important; object-fit: cover !important; position: static !important; display: block !important;"
                                class="rounded border shadow-sm">

                            {{-- زرار الـ X --}}
                            <button type="button" wire:click="$set('thumbnail', null)"
                                class="btn btn-danger btn-sm position-absolute"
                                style="top: -10px; right: -10px; border-radius: 50%; padding: 2px 7px; font-size: 12px; line-height: 1.5;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif

                    <x-error-validation field="thumbnail" />
                </div>
            </div>

            <div class="col-xl-6">
                <div class="add_course_basic_info_imput" wire:ignore>
                    <label>Demo Video Storage <b>(optional)</b></label>

                    <select wire:model.live="demo_video_storage" class="form-control" id="demo_video_storage">
                        <option value="">Please Select</option>
                        <option value="upload">Upload</option>
                        <option value="youtube">Youtube</option>
                        <option value="vimeo">Vimeo</option>
                        <option value="external_link">External Link</option>
                    </select>
                </div>

                {{-- Livewire listener --}}
                <input type="hidden" wire:model.live="demo_video_storage">

                <x-error-validation field="demo_video_storage" />
            </div>




            {{-- لو Upload --}}
            @if ($demo_video_storage === 'upload')
                <div class="col-xl-6" wire:key="lfm-upload-section">
                    <div class="add_course_basic_info_imput">
                        <label>Upload Video</label>
                        <div class="input-group" wire:ignore>
                            <span class="input-group-btn">
                                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                                    <i class="fa fa-picture-o"></i> Choose
                                </a>
                            </span>
                            <input id="thumbnail" class="form-control" type="text" name="filepath"
                                value="{{ $demo_video_source }}">
                        </div>
                        <div id="holder" style="margin-top:15px;max-height:100px;">
                            @if ($demo_video_source)
                                <img src="{{ $demo_video_source }}" style="height: 5rem;">
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            {{-- لو لينك --}}
            @if (in_array($demo_video_storage, ['youtube', 'vimeo', 'external_link']))
                <div class="col-xl-6">
                    <div class="add_course_basic_info_imput">
                        <label>Video Link</label>
                        <input type="text" class="form-control" wire:model.live="demo_video_source"
                            placeholder="Paste video link here">
                    </div>
                </div>
                <x-error-validation field="demo_video_source" />
            @endif



            <div class="col-xl-6">
                <div class="add_course_basic_info_imput">
                    <label>Price *</label>
                    <input type="number" wire:model="price" placeholder="Price" />
                    <x-error-validation field="price" />
                </div>
            </div>
            <div class="col-xl-6">
                <div class="add_course_basic_info_imput">
                    <label>Discount Price</label>
                    <input type="number" wire:model="discount" placeholder="Discount" />
                    <x-error-validation field="discount" />
                </div>
            </div>
            <div class="col-xl-12">
                <div class="add_course_basic_info_imput">
                    <label>Description</label>
                    <textarea rows="6" wire:model="description" placeholder="Description"></textarea>
                    <x-error-validation field="description" />
                    <button wire:click="cancel" type="button" class="common_btn mt_20" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="common_btn mt_20" style="float:right;">Next Step</button>
                </div>
            </div>
        </div>
    </form>
</div>



@push('scripts')
    <script>
        // دالة موحدة لتشغيل كل حاجة
        function initFilemanager() {
            if ($('#lfm').length) {
                // تفعيل الزرار
                $('#lfm').filemanager('file');

                // ربط الـ Change بالـ Livewire
                // بنستخدم off عشان منكررش الـ event لو الدالة اشتغلت كذا مرة
                $('#thumbnail').off('change').on('change', function() {
                    let val = $(this).val();
                    @this.set('demo_video_source', val);
                });
            }
        }

        $(document).ready(function() {
            initFilemanager();
        });

        // السر هنا: بنقول للايف واير "كل ما تخلص تحديث (DOM update) شغل السكربت تاني"
        document.addEventListener('livewire:initialized', () => {
            // لـ Livewire 3
            Livewire.hook('morph.updated', ({
                el,
                component
            }) => {
                initFilemanager();
            });
        });

        // عشان الـ Back و الـ Navigation
        document.addEventListener('livewire:navigated', () => {
            initFilemanager();
        });

        // حل "الطوارئ": لو الزرار لسه ملقطش، هيلقط اول ما تدوس عليه
        $(document).on('click', '#lfm', function() {
            if (!$(this).data('activated')) {
                $(this).filemanager('file');
                $(this).data('activated', true);
                // بنربط الـ change برضه احتياطي
                $('#thumbnail').on('change', function() {
                    @this.set('demo_video_source', $(this).val());
                });
            }
        });
    </script>
@endpush
