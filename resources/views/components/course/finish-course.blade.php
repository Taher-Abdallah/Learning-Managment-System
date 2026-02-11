<div class="dashboard_add_course_finish">
    <form action="#">
        <div class="row">
            <div class="col-xl-12">
                <div class="add_course_more_info_input">
                    <label for="#">Message for Reviewer</label>
                    <textarea wire:model="message_for_reviewer" rows="7" placeholder="Message for Reviewer"></textarea>
                    <x-error-validation field="message_for_reviewer" />
                </div>
            </div>
            <div class="col-xl-12">
                <div class="add_course_more_info_input mb-0">
                    <label for="#">Status *</label>
                    <select wire:model="status" class="form-select">
                        <option value="">Please Select</option>
                        @foreach (config('lesson.status') as $value=>$status)
                        <option value="{{ $value }}">{{ $status }}</option>
                        @endforeach

                    </select>
                    <x-error-validation field="status" />
                    <button type="submit" wire:click.prevent="saveAll" class="common_btn mt_25">
                        save
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>