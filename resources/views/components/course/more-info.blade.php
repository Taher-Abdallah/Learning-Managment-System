<div class="add_course_more_info">
    <form wire:submit.prevent="saveAll">
        <div class="row">
            <div class="col-xl-6">
                <div class="add_course_more_info_input">
                    <label>Capacity</label>
                    <input type="number" wire:model="capacity" placeholder="Capacity" />
                    <p>leave blank for unlimited</p>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="add_course_more_info_input">
                    <label>Duration (Minutes)*</label>
                    <input type="number" wire:model="duration" placeholder="300" />
                    <x-error-validation field="duration" />
                </div>
            </div>

            <div class="col-xl-12">
                <div class="add_course_more_info_checkbox">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" wire:model="qna" id="q1" />
                        <label class="form-check-label" for="q1">Q&A</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" wire:model="certificate" id="c1" />
                        <label class="form-check-label" for="c1">Certificate</label>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="add_course_more_info_input">
                    <label>Category *</label>
                    <select class="form-control" wire:model="category_id">
                        <option value="">Select Category</option>
                        @foreach ($categories as $cat)
                        {{-- Parent Category disabled --}}
                        <option value="" disabled style="font-weight:bold;">
                            {{ $cat->name }}
                        </option>

                        {{-- Subcategories --}}
                        @foreach ($cat->children as $subCat)
                        <option value="{{ $subCat->id }}">
                            &nbsp;&nbsp;-- {{ $subCat->name }}
                        </option>
                        @endforeach
                        @endforeach
                    </select>
                    <x-error-validation field="category_id" />
                </div>
            </div>

            <div class="col-xl-6">
                <div class="add_course_more_info_radio_box">
                    <h3>Level</h3>
                    @foreach ($levels as $lvl)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" wire:model="level_id" value="{{ $lvl->id }}"
                            id="lvl{{ $lvl->id }}" />
                        <label class="form-check-label" for="lvl{{ $lvl->id }}">{{ $lvl->name }}</label>
                    </div>
                    @endforeach
                    <x-error-validation field="level_id" />
                </div>
            </div>

            <div class="col-xl-6">
                <div class="add_course_more_info_radio_box">
                    <h3>Language</h3>
                    @foreach ($languages as $lang)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" wire:model="language_id" value="{{ $lang->id }}"
                            id="lang{{ $lang->id }}" />
                        <label class="form-check-label" for="lang{{ $lang->id }}">{{ $lang->name }}</label>
                    </div>
                    @endforeach
                    <x-error-validation field="language_id" />
                </div>
            </div>

            <div class="col-xl-12 mt-4 d-flex justify-content-between">
                <button type="button" wire:click="backStep" class="btn btn-outline-secondary me-2">Back</button>
                <button type="button" wire:click="saveAll" class="btn btn-primary">Next And
                    Save</button>
            </div>
        </div>
    </form>
</div>