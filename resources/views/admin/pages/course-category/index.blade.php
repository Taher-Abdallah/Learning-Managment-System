@extends('admin.layouts.master')

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Course Category</h3>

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

                @include('admin.pages.course-category.create-modal')



                <div class="card-body">
                    <div class="card">
                        <div class="card-body">
                            <div id="table-default" class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th><button class="table-sort" data-sort="sort-name">Name</button></th>
                                            <th><button class="table-sort" data-sort="sort-name">Icon</button></th>
                                            <th><button class="table-sort" data-sort="sort-name">Category Type</button></th>
                                            <th><button class="table-sort" data-sort="sort-name">Trending</button></th>
                                            <th><button class="table-sort" data-sort="sort-type">Status</button></th>
                                            <th><button class="table-sort" data-sort="sort-date">Action</button></th>
                                        </tr>
                                    </thead>

                                    <tbody class="table-tbody">

                                        @forelse ($categories as $category)
                                            <tr>
                                                <td class="sort-name"><a href="{{ route('admin.sub-categories.index', $category->slug) }}" style="color: blue;">{{ $category->name }}</a></td>
                                                <td class="sort-name">{{ $category->icon }}</td>
                                                <td class="sort-name">
                                                    {{ $category->parent_id == null ? 'Main' : $category->parent->name }}
                                                </td>
                                                <td class="sort-name">
                                                    @if ($category->show_at_trending == 1)
                                                        <span class="badge text-white bg-success">Active</span>
                                                    @else
                                                        <span class="badge text-white bg-danger">Inactive</span>
                                                    @endif
                                                </td>
                                                <td class="sort-type">
                                                    @if ($category->is_active == 1)
                                                        <span class="badge text-white bg-success">Active</span>
                                                    @else
                                                        <span class="badge text-white bg-danger">Inactive</span>
                                                    @endif
                                                </td>

                                                <td class="sort-date" data-date="1628071164">
                                                    <div class="d-flex gap-2">

                                                        <button type="button" class="btn btn-primary btn-sm edit-btn"
                                                            data-bs-toggle="modal" data-bs-target="#modal-edit"
                                                            data-id="{{ $category->id }}" data-name="{{ $category->name }}"
                                                            data-icon="{{ $category->icon }}"
                                                            data-category="{{ $category->parent_id }}"
                                                            data-status="{{ $category->is_active }}"
                                                            data-trending="{{ $category->show_at_trending }}"
                                                            data-image = "{{ asset($category->image) }}"
                                                            data-url="{{ route('admin.categories.update', $category->slug) }}">
                                                            Edit
                                                        </button>

                                                        <button type="button" class="btn btn-danger btn-sm delete-btn"
                                                            data-bs-toggle="modal" data-bs-target="#modal-delete"
                                                            data-url="{{ route('admin.categories.destroy', $category->id) }}">
                                                            Delete
                                                        </button>



                                                    </div>
                                                </td>

                                            </tr>

                                            {{-- Modal Edit show  --}}
                                            @include('admin.pages.course-category.edit-modal')
                                            {{-- End Modal  --}}


                                            {{-- Modal Delete --}}
                                            @include('admin.pages.course-category.delete-modal')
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
                $('#edit-status-checkbox').prop('checked', "{{ old('is_active') }}" == "1");
                $('#edit-trending-checkbox').prop('checked', "{{ old('show_at_trending') }}" == "1");
                $('#edit-icon').val("{{ old('icon') }}");
                $('#edit-category').val("{{ old('parent_id') }}");
                $('#edit-image').attr('src', "{{ old('image') }}");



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
                let icon = $(this).data('icon');
                let trending = $(this).data('trending');
                let category = $(this).data('category');
                let imageUrl = $(this).data('image');
                let url = $(this).data('url');

                $('#url_fixed').val(url); // تخزين الـ URL هنا

                // 2. تحديث الـ Action بتاع الفورم
                $('#edit-form').attr('action', url);

                // 3. توزيع البيانات جوه الـ Inputs بتاعة المودال
                if (imageUrl) {
                    $('#edit-image-preview').attr('src', imageUrl).show();
                } else {
                    $('#edit-image-preview').hide();
                }
                $('#edit-name').val(name);
                $('#edit-icon').val(icon);
                $('#edit-status-checkbox').prop('checked', status == 1);
                $('#edit-trending-checkbox').prop('checked', trending == 1);
                $('#edit-category').val(category);
            });
        });

        $('#edit-image-input').change(function() {
            let reader = new FileReader();
            reader.onload = function(e) {
                $('#edit-image-preview').attr('src', e.target.result).show();
            }
            if (this.files[0]) {
                reader.readAsDataURL(this.files[0]);
            }
        });
    </script>
@endsection
