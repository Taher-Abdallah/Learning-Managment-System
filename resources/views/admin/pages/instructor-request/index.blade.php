@extends('admin.layouts.master')

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Instructor Requests</h3>
                </div>
                <div class="card-body">
                    <div class="card">
                        <div class="card-body">
                            <div id="table-default" class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th><button class="table-sort" data-sort="sort-name">Name</button></th>
                                            <th><button class="table-sort" data-sort="sort-city">Email</button></th>
                                            <th><button class="table-sort" data-sort="sort-type">Status</button></th>
                                            <th><button class="table-sort" data-sort="sort-score">Document</button></th>
                                            <th><button class="table-sort" data-sort="sort-date">Action</button></th>
                                        </tr>
                                    </thead>

                                    <tbody class="table-tbody">
                                        @forelse($instructors as $instructor)
                                            <tr>
                                                <td class="sort-name">{{ $instructor->name }}</td>
                                                <td class="sort-city">{{ $instructor->email }}</td>
                                                {{-- Approve Status    --}}
                                                <td class="sort-type">
                                                    <span
                                                        class="badge {{ $instructor->approve_status == 'approved'
                                                            ? 'bg-green text-green-fg'
                                                            : ($instructor->approve_status == 'rejected'
                                                                ? 'bg-red text-red-fg'
                                                                : 'bg-yellow text-yellow-fg') }}">{{ $instructor->approve_status }}</span>
                                                </td>
                                                <td class="sort-score">
                                                    <a href="{{ route('admin.instructor-request.download', $instructor->id) }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="icon icon-tabler icons-tabler-outline icon-tabler-download">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                                            <path d="M7 11l5 5l5 -5" />
                                                            <path d="M12 4l0 12" />
                                                        </svg>
                                                    </a>
                                                </td>

                                                {{-- Action  --}}
                                                <td class="sort-date" data-date="1628071164">
                                                    <form
                                                        action="{{ route('admin.instructor-request.update', $instructor->id) }}"
                                                        method="POST" id="form_{{ $instructor->id }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <select name="approve_status"
                                                            id="approve_status_{{ $instructor->id }}" class="form-select"
                                                            onchange="document.getElementById('form_{{ $instructor->id }}').submit()">
                                                            <option value="Approved" @selected($instructor->approve_status == 'approved')>Approved
                                                            </option>
                                                            <option value="Rejected" @selected($instructor->approve_status == 'rejected')>Rejected
                                                            </option>
                                                            <option value="pending" @selected($instructor->approve_status == 'pending')>Pending
                                                            </option>
                                                        </select>
                                                    </form>


                                                </td>
                                            </tr>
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
@endsection
