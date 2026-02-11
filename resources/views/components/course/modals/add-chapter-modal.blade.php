<div wire:ignore.self class="modal modal-blur fade" id="modal-course" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $is_edit_mode ? 'Edit Chapter' : 'Add New Chapter' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label">Name</label>
                        <input wire:model="chapter_title" type="text"
                            class="form-control @error('chapter_title') is-invalid @enderror">
                        @error('chapter_title')
                        <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
                <button type="button" wire:click="addChapter" class="btn btn-primary">
                    <span wire:loading wire:target="addChapter" class="spinner-border spinner-border-sm"></span>
                    {{ $is_edit_mode ? 'Update' : 'Save' }}
                 </button>
            </div>
        </div>
    </div>
</div>