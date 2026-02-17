@extends('admin.layouts.master')

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"> Course Module </h3>
                <div class="card-actions">
                </div>
            </div>
            <div class="card-body">
                <div class="card">
                    <div class="card-body">
                        <div id="table-default" class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th><button class="table-sort" data-sort="sort-name">Course-Title</button></th>
                                        <th><button class="table-sort" data-sort="sort-city">Price</button></th>
                                        <th><button class="table-sort" data-sort="sort-type">Status For
                                                Instructor</button></th>
                                        <th><button class="table-sort" data-sort="sort-type">Status By Admin</button>
                                        </th>
                                        <th><button class="table-sort" data-sort="sort-score">Instructor Name</button>
                                        </th>
                                        <th><button class="table-sort" data-sort="sort-date">Action For Approve
                                                Course</button></th>
                                        <th><button class="table-sort" data-sort="sort-date">Actions</button></th>
                                    </tr>
                                </thead>

                                <tbody class="table-tbody">
                                    @forelse($courses as $course)
                                    <tr>
                                        <td class="sort-name">{{ $course->title }}</td>
                                        <td class="sort-city">{{ $course->price }}</td>
                                        {{-- Approve Status --}}
                                        <td class="sort-type">
                                            <span
                                                class="badge {{ $course->status == 'active' ? 'bg-green text-green-fg'
                                            : ($course->status == 'inactive'? 'bg-red text-red-fg': 'bg-yellow text-yellow-fg') }}">
                                                {{$course->status }}</span>
                                        </td>
                                        <td class="sort-type">
                                            <span class="badge {{ $course->is_approved == 'approved'
                                                            ? 'bg-green text-green-fg'
                                                            : ($course->is_approved == 'rejected'
                                                                ? 'bg-red text-red-fg'
                                                                : 'bg-yellow text-yellow-fg') }}">{{
                                                $course->is_approved }}</span>
                                        </td>


                                        <td class="sort-name">{{ $course->instructor->name ?? 'N/A' }}</td>

                                        {{-- Is Approved By Admin --}}
                                        <td class="sort-date" data-date="1628071164">
                                            <form action="{{ route('admin.courses.update', $course->id) }}"
                                                method="POST" id="form_{{ $course->id }}">
                                                @csrf
                                                @method('PUT')
                                                <select name="is_approved" id="is_approved_{{ $course->id }}"
                                                    class="form-select"
                                                    onchange="document.getElementById('form_{{ $course->id }}').submit()">
                                                    <option value="Approved" @selected($course->is_approved ==
                                                        'approved')>Approved
                                                    </option>
                                                    <option value="Rejected" @selected($course->is_approved ==
                                                        'rejected')>Rejected
                                                    </option>
                                                    <option value="pending" @selected($course->is_approved ==
                                                        'pending')>Pending
                                                    </option>
                                                </select>
                                            </form>


                                        </td>

                                        <td>
                                            <a href="{{ route('admin.courses.show', $course->id) }}"
                                                class="btn btn-sm btn-info">View</a>
                                            <a href="{{ route('admin.courses.edit', $course->id) }}"
                                                class="btn btn-sm btn-primary">Edit</a>
                                            <form action="{{ route('admin.courses.destroy', $course->id) }}"
                                                method="POST" style="display: inline-block;"
                                                onsubmit="return confirm('Are you sure you want to delete this course?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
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
                    {{-- Pagination Links --}}
                    <div class="d-flex justify-content-center">
                        {!! $courses->links('pagination::bootstrap-4') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection