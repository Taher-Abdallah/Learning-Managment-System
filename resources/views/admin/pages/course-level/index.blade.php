@extends('admin.layouts.master')

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Course Level</h3>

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

                            <form action="{{ route('admin.course-level.store') }}" method="POST">
                                @csrf

                                <div class="modal-header">
                                    <h5 class="modal-title">Add a new level</h5>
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
                                            <option value="1" selected>Active
                                            </option>
                                            <option value="0" >Inactive
                                            </option>
                                        </select>
                                        <x-error-validation field="is_active" />
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Add Level</button>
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

                                        @forelse ($courseLevels as $courseLevel)
                                            <tr>
                                                <td class="sort-name">{{ $courseLevel->name }}</td>
                                                <td class="sort-type">
                                                    @if ($courseLevel->is_active == 1)
                                                        <span class="badge text-white bg-success">Active</span>
                                                    @else
                                                        <span class="badge text-white bg-danger">Inactive</span>
                                                    @endif
                                                </td>

                                                <td class="sort-date" data-date="1628071164">
                                                    <div class="d-flex gap-2">

                                                        <button type="button" class="btn btn-primary btn-sm edit-btn"
                                                            data-bs-toggle="modal" data-bs-target="#modal-edit"
                                                            data-id="{{ $courseLevel->id }}"
                                                            data-name="{{ $courseLevel->name }}"
                                                            data-status="{{ $courseLevel->is_active }}"
                                                            data-url="{{ route('admin.course-level.update', $courseLevel->id) }}">
                                                            Edit
                                                        </button>

                                                        <button type="button" class="btn btn-danger btn-sm delete-btn"
                                                            data-bs-toggle="modal" data-bs-target="#modal-delete"
                                                            data-url="{{ route('admin.course-level.destroy', $courseLevel->id) }}">
                                                            Delete
                                                        </button>



                                                    </div>
                                                </td>

                                            </tr>

                                            {{-- Modal Edit show  --}}
                                            @include('admin.pages.course-level.edit-modal')
                                            {{-- End Modal  --}}


                                            {{-- Modal Delete --}}
                                            @include('admin.pages.course-level.delete-modal')
                                            {{-- End Modal Delete --}}

                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">No Data Found</td>
                                            </tr>    
                                        @endforelse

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
