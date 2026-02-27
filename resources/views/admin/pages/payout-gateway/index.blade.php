@extends('admin.layouts.master')

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Payout Gateway</h3>

                <div class="card-actions">
                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-team">
                        <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M12 5l0 14"></path>
                            <path d="M5 12l14 0"></path>
                        </svg>
                        Add new
                    </a>
                </div>
            </div>



            {{-- Modal show --}}
            @include('admin.pages.payout-gateway.create-modal')
            {{-- End Modal --}}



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

                                    @forelse ($payouts as $payout)
                                    <tr>
                                        <td class="sort-name">{{ $payout->name }}</td>
                                        <td class="sort-type">
                                            @if ($payout->status == 1)
                                            <span class="badge text-white bg-success">Active</span>
                                            @else
                                            <span class="badge text-white bg-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td class="sort-date" data-date="1628071164">
                                            <div class="d-flex gap-2">

                                                <button type="button" class="btn btn-primary btn-sm edit-btn"
                                                    data-bs-toggle="modal" data-bs-target="#modal-edit-gateway"
                                                    data-id="{{ $payout->id }}" data-name="{{ $payout->name }}"
                                                    data-status="{{ $payout->status }}"
                                                    data-description="{{ $payout->description }}"
                                                    data-url="{{ route('admin.payout-settings.update', $payout->id) }}">
                                                    Edit
                                                </button>

                                                <button type="button" class="btn btn-danger btn-sm delete-btn"
                                                    data-bs-toggle="modal" data-bs-target="#modal-delete-gateway"
                                                    data-url="{{ route('admin.payout-settings.destroy', $payout->id) }}">
                                                    Delete
                                                </button>



                                            </div>
                                        </td>

                                    </tr>

                                    {{-- Modal Edit show --}}
                                    @include('admin.pages.payout-gateway.edit-modal')
                                    {{-- End Modal --}}


                                    {{-- Modal Delete --}}
                                    @include('admin.pages.payout-gateway.delete-modal')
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
                const modalEdit = new bootstrap.Modal(document.getElementById('modal-edit-gateway'));

                $('#edit-form').attr('action', "{{ old('url_fixed') }}"); // سنحتاج لإرسال الـ URL مع الفورم
                $('#edit-name').val("{{ old('name') }}");
                $('#edit-description').val("{{ old('description') }}");
                $('#edit-status').val("{{ old('status') }}");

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
                let description = $(this).data('description');
                let url = $(this).data('url');

                $('#url_fixed').val(url); // تخزين الـ URL هنا

                // 2. تحديث الـ Action بتاع الفورم
                $('#edit-form').attr('action', url);

                // 3. توزيع البيانات جوه الـ Inputs بتاعة المودال
                $('#edit-name').val(name);
                $('#edit-description').val(description);
                $('#edit-status').val(status);
            });
        });
</script>
@endsection