                {{-- Modal show  --}}
                <div class="modal modal-blur fade" id="modal-team" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <form action="{{ route('admin.categories.store') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Add a new Category</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="name" value="{{ old('name') }}"
                                            class="form-control">
                                        <x-error-validation field="name" />
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Category</label>
                                        <select name="parent_id" class="form-select">
                                            <option value="">None</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        <x-error-validation field="parent_id" />

                                    </div> 

                                    

                                    <div class="mb-3">
                                        <label class="form-label">icon</label>
                                        <input type="text" name="icon" value="{{ old('icon') }}"
                                            class="form-control">
                                        <x-error-validation field="icon" />
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Image</label>
                                        <input type="file" name="image" id="imageInput" class="form-control"
                                            accept="image/*">

                                        <div class="mt-2">
                                            <img id="imagePreview" src="#" alt="Image Preview"
                                                style="display: none; max-width: 150px; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
                                        </div>

                                        <x-error-validation field="image" />
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Status</label>
                                            <div class="form-check form-switch">
                                                <input type="hidden" name="is_active" value="0">
                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    name="is_active" id="edit-status" value="1" checked>
                                                <label class="form-check-label" for="edit-status">Active</label>
                                            </div>
                                            <x-error-validation field="is_active"  />
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Show at Trending</label>
                                            <div class="form-check form-switch">
                                                <input type="hidden" name="show_at_trending" value="0">
                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    name="show_at_trending" id="edit-trending" value="1" checked>
                                                <label class="form-check-label" for="edit-trending">Active</label>
                                            </div>
                                            <x-error-validation field="show_at_trending"  />
                                        </div>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Add Category</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
                {{-- End Modal  --}}


                <script>
                    $(document).ready(function() {
                        $('#imageInput').change(function(e) {
                            let reader = new FileReader();
                            reader.onload = function(e) {
                                // عرض الصورة وتحديث الـ src
                                $('#imagePreview').attr('src', e.target.result).show();
                            }
                            // قراءة الملف اللي تم اختياره
                            if (this.files[0]) {
                                reader.readAsDataURL(this.files[0]);
                            }
                        });
                    });
                </script>
