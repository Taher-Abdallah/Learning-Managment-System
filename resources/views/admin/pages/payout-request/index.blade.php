@extends('admin.layouts.master')

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Payout Request</h3>

            </div>


                <div class="card-body">
                    <div class="card">
                        <div class="card-body">
                            <div id="table-default" class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th><button class="table-sort" data-sort="sort-name">Instructor Name</button></th>
                                            <th><button class="table-sort" data-sort="sort-type">Amount</button></th>
                                            <th><button class="table-sort" data-sort="sort-type">Status</button></th>
                                            <th><button class="table-sort" data-sort="sort-date">Action</button></th>
                                        </tr>
                                    </thead>

                                    <tbody class="table-tbody">

                                        @forelse ($payouts as $payout)
                                        <tr>
                                            <td class="sort-name">{{ $payout->user->name }}</td>
                                            <td class="sort-name">$ {{ $payout->amount }}</td>
                                            <td class="sort-type">
                                                @if ($payout->status == 'approved')
                                                <span class="badge text-white bg-success">Active</span>
                                                @elseif ($payout->status ==  'rejected')
                                                <span class="badge text-white bg-danger">Inactive</span>
                                                @else
                                                <span class="badge text-white bg-warning">Pending</span>
                                                @endif
                                            </td>

                                            <td class="sort-date" data-date="1628071164">
                                                <div class="d-flex gap-2">

                                                    <a  href="{{ route('admin.payout-request.show', $payout->id) }}" class="btn btn-primary btn-sm edit-btn" >
                                                        <i class="ti ti-eye" style="font-size: 1rem;"></i>
                                                    </a>

                                                    {{-- <button type="button" class="btn btn-danger btn-sm delete-btn"
                                                        data-bs-toggle="modal" data-bs-target="#modal-delete"
                                                        data-url="{{ route('admin.course-level.destroy', $courseLevel->id) }}">
                                                        Delete
                                                    </button> --}}



                                                </div>
                                            </td>

                                        </tr>

                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center">No Data Found</td>
                                        </tr>
                                        @endforelse

                                        {{ $payouts->links() }}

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

@endsection