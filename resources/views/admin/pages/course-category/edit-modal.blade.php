<div class="modal modal-blur fade" id="modal-edit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="edit-form" action="" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="url_fixed" id="url_fixed" value="{{ old('url_fixed') }}">
                <div class="modal-header">
                    <h5 class="modal-title">Update Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" id="edit-name"
                            class="form-control">
                        <x-error-validation field="name" bag="updateBag" />
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="parent_id" class="form-select" id="edit-category">
                            <option value="">None</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-error-validation field="parent_id" bag="updateBag" />

                    </div>



                    <div class="mb-3">
                        <label class="form-label">icon</label>
                        <input type="text" name="icon" id="edit-icon" value="{{ old('icon') }}"
                            class="form-control">
                        <x-error-validation field="icon" bag="updateBag" />
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" id="edit-image-input" class="form-control"
                            accept="image/*">

                        <div class="mt-3">
                            <div id="current-image-section">
                                <small class="text-muted d-block mb-1">Current Image:</small>
                                <img id="edit-image-preview" src="" alt="Current Image"
                                    style="max-width: 120px; border-radius: 8px; border: 1px solid #eee;">
                            </div>
                        </div>
                        <x-error-validation field="image" bag="updateBag" />
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" role="switch" name="is_active"
                                    id="edit-status-checkbox" value="1">
                                <label class="form-check-label" for="edit-status-checkbox">Active</label>
                            </div>
                            <x-error-validation field="is_active" bag="updateBag" />
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Show at Trending</label>
                            <div class="form-check form-switch">
                                <input type="hidden" name="show_at_trending" value="0">
                                <input class="form-check-input" type="checkbox" role="switch" name="show_at_trending"
                                    id="edit-trending-checkbox" value="1">
                                <label class="form-check-label" for="edit-trending-checkbox">Active</label>
                            </div>
                            <x-error-validation field="show_at_trending" bag="updateBag" />
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update
                        Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
