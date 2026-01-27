                                            <div class="modal modal-blur fade" id="modal-delete" tabindex="-1"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-sm modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                        <div class="modal-status bg-danger"></div>
                                                        <div class="modal-body text-center py-4">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="icon mb-2 text-danger icon-lg" width="24"
                                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                                stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M12 9v4" />
                                                                <path d="M12 17h.01" />
                                                                <path
                                                                    d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" />
                                                            </svg>
                                                            <h3>Are you sure?</h3>
                                                            <div class="text-muted">Do you really want to remove this
                                                                language? This action cannot be undone.</div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <div class="w-100">
                                                                <div class="row">
                                                                    <div class="col">
                                                                        <a href="#" class="btn w-100"
                                                                            data-bs-dismiss="modal">Cancel</a>
                                                                    </div>
                                                                    <div class="col">
                                                                        <form id="delete-form" method="POST"
                                                                            action="{{ route('admin.course-language.destroy', $courseLanguage->id) }}">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="submit"
                                                                                class="btn btn-danger w-100">Yes,
                                                                                Delete</button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>