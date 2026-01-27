@extends('admin.layouts.master')

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Course Language</h3>

                    <div class="card-actions">
                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-team">
                            <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M12 5l0 14"></path>
                                <path d="M5 12l14 0"></path>
                            </svg>
                            Add new
                        </a>
                    </div>
                </div>



                {{-- Modal show  --}}
                <div class="modal modal-blur fade" id="modal-team" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <form action="{{ route('admin.course-language.store') }}" method="POST">
                                @csrf

                                <div class="modal-header">
                                    <h5 class="modal-title">Add a new Language</h5>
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
                                        <label class="form-label">Status</label>
                                        <select name="is_active" class="form-select">
                                            <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Inactive
                                            </option>
                                        </select>
                                        <x-error-validation field="is_active" />
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Add Language</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
                {{-- End Modal  --}}



                <div class="card-body">
                    <div class="card">
                        <div class="card-body">
                            <div id="table-default" class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th><button class="table-sort" data-sort="sort-name">Name</button></th>
                                            <th><button class="table-sort" data-sort="sort-type">Status</button></th>
                                            <th><button class="table-sort" data-sort="sort-date">Action</button></th>
                                        </tr>
                                    </thead>

                                    <tbody class="table-tbody">

                                        @foreach ($courseLanguages as $courseLanguage)
                                            <tr>
                                                <td class="sort-name">{{ $courseLanguage->name }}</td>
                                                <td class="sort-type">
                                                    @if ($courseLanguage->is_active == 1)
                                                        <span class="badge text-white bg-success">Active</span>
                                                    @else
                                                        <span class="badge text-white bg-danger">Inactive</span>
                                                    @endif
                                                </td>

                                                <td class="sort-date" data-date="1628071164">
                                                    <div class="d-flex gap-2">

                                                        <button type="button" class="btn btn-primary btn-sm edit-btn"
                                                            data-bs-toggle="modal" data-bs-target="#modal-edit"
                                                            data-id="{{ $courseLanguage->id }}"
                                                            data-name="{{ $courseLanguage->name }}"
                                                            data-status="{{ $courseLanguage->is_active }}"
                                                            data-url="{{ route('admin.course-language.update', $courseLanguage->id) }}">
                                                            Edit
                                                        </button>

                                                        <button type="button" class="btn btn-danger btn-sm delete-btn"
                                                            data-bs-toggle="modal" data-bs-target="#modal-delete"
                                                            data-url="{{ route('admin.course-language.destroy', $courseLanguage->id) }}">
                                                            Delete
                                                        </button>



                                                    </div>
                                                </td>

                                            </tr>

                                            {{-- Modal Edit show  --}}
                                            <div class="modal modal-blur fade" id="modal-edit" tabindex="-1"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <form id="edit-form" action="" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="url_fixed" id="url_fixed"
                                                                value="{{ old('url_fixed') }}">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Update Language</h5>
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

                                                                <div class="mb-3">
                                                                    <label class="form-label">Status</label>
                                                                    <select name="is_active" id="edit-status"
                                                                        class="form-select">
                                                                        <option value="1">Active</option>
                                                                        <option value="0">Inactive</option>
                                                                    </select>
                                                                    <x-error-validation field="is_active"
                                                                        bag="updateBag" />
                                                                </div>
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn me-auto"
                                                                    data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary">Update
                                                                    Language</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- End Modal  --}}
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>




    {{-- Modal Delete --}}
    <div class="modal modal-blur fade" id="modal-delete" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-status bg-danger"></div>
                <div class="modal-body text-center py-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24"
                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 9v4" />
                        <path d="M12 17h.01" />
                        <path
                            d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" />
                    </svg>
                    <h3>Are you sure?</h3>
                    <div class="text-muted">Do you really want to remove this language? This action cannot be undone.</div>
                </div>
                <div class="modal-footer">
                    <div class="w-100">
                        <div class="row">
                            <div class="col">
                                <a href="#" class="btn w-100" data-bs-dismiss="modal">Cancel</a>
                            </div>
                            <div class="col">
                                <form id="delete-form" method="POST"
                                    action="{{ route('admin.course-language.destroy', $courseLanguage->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger w-100">Yes, Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    {{-- افتح مودال التعديل لو فيه أخطاء في شنطة الأبديت --}}
    @if ($errors->updateBag->any())
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const modalEdit = new bootstrap.Modal(document.getElementById('modal-edit'));

                $('#edit-form').attr('action', "{{ old('url_fixed') }}"); // سنحتاج لإرسال الـ URL مع الفورم
                $('#edit-name').val("{{ old('name') }}");
                $('#edit-status').val("{{ old('is_active') }}");

                modalEdit.show();
            });
        </script>
    @endif

    {{-- افتح مودال الكرييت لو فيه أخطاء في الشنطة العادية --}}
    @if ($errors->default->any())
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                new bootstrap.Modal(document.getElementById('modal-team')).show();
            });
        </script>
    @endif
    <script>
        $(document).ready(function() {
            $('.edit-btn').on('click', function() {
                // 1. جلب البيانات من الـ attributes بتاعة الزرار اللي اتضغط عليه
                let id = $(this).data('id');
                let name = $(this).data('name');
                let status = $(this).data('status');
                let url = $(this).data('url');

                $('#url_fixed').val(url); // تخزين الـ URL هنا

                // 2. تحديث الـ Action بتاع الفورم
                $('#edit-form').attr('action', url);

                // 3. توزيع البيانات جوه الـ Inputs بتاعة المودال
                $('#edit-name').val(name);
                $('#edit-status').val(status);
            });
        });
    </script>
@endsection
