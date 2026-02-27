                                            <div class="modal modal-blur fade" id="modal-edit-gateway" tabindex="-1"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <form id="edit-form" action="" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="url_fixed" id="url_fixed"
                                                                value="{{ old('url_fixed') }}">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Update Gateway</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"></button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Name</label>
                                                                    <input type="text" name="name" id="edit-name"
                                                                        class="form-control">
                                                                    <x-error-validation field="name" bag="updateBag" />
                                                                </div>

                                                                {{-- description --}}
                                                                <div class="mb-3">
                                                                    <label class="form-label">Description</label>
                                                                    <textarea name="description" id="edit-description" class="form-control" rows="5"></textarea>
                                                                    <x-error-validation field="description" bag="updateBag" />
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label">Status</label>
                                                                    <select name="status" id="edit-status"
                                                                        class="form-select">
                                                                        <option value="1">Active</option>
                                                                        <option value="0">Inactive</option>
                                                                    </select>
                                                                    <x-error-validation field="status"
                                                                        bag="updateBag" />
                                                                </div>
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn me-auto"
                                                                    data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary">Update
                                                                    Gateway</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>