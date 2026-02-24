@extends('admin.layouts.master')

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"> Orders Module </h3>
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
                                        <th><button class="table-sort" data-sort="sort-name">No.</button></th>
                                        <th><button class="table-sort" data-sort="sort-name">Name</button></th>
                                        <th><button class="table-sort" data-sort="sort-name">Amount</button></th>
                                        <th><button class="table-sort" data-sort="sort-name">Paid Amount</button></th>
                                        <th><button class="table-sort" data-sort="sort-name">Currency</button></th>
                                        <th><button class="table-sort" data-sort="sort-name">Status</button></th>
            
                                        <th><button class="table-sort" data-sort="sort-date">Actions</button></th>
                                    </tr>
                                </thead>

                                <tbody class="table-tbody">
                                    @forelse($orders as $order)
                                    <tr>
                                        <td class="sort-name">{{ ($orders->currentPage() - 1) * $orders->perPage() + $loop->index + 1 }}</td>
                                        <td class="sort-name">
                                            <div>{{ $order->user->name }} </div>
                                            <small class="text-muted">{{ $order->user->email }}</small>
                                        </td>

                                        <td class="sort-city">{{ $order->total_amount }}</td>
                                        <td class="sort-city">{{ $order->paid_amount }}</td>
                                        <td class="sort-city">{{ $order->currency }}</td>
                                        <td class="sort-type">
                                            <span
                                                class="badge {{ $order->status == 'completed' ? 'bg-green text-green-fg'
                                            : ($order->status == 'pending'? 'bg-yellow text-yellow-fg': 'bg-red text-red-fg') }}">
                                                {{$order->status }}</span>
                                        </td>





                                        <td>
                                            <a href="{{ route('admin.orders.show', $order->id) }}"
                                                class="btn btn-sm btn-info">View</a>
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
                    {{-- Pagination Links --}}
                    <div class="d-flex justify-content-center">
                        {!! $orders->links('pagination::bootstrap-4') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection