@extends('admin.layouts.master')

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Payout Details</h3>

            </div>


            <div class="card-body">
                <div class="card">
                    <div class="card-body">
                        <div id="table-default" class="table-responsive">
                            <table class="table table-vcenter card-table">

                                <tbody>
                                    <tr>
                                        <td>Instructor Details</td>
                                        <td>
                                            <div> {{ $withdraw->user->name }} </div>

                                        <span> {{ $withdraw->user->email }}</span>
                                        </td>
                                    
                                    </tr>
                                    <tr>
                                        <td>Payout Amount</td>
                                        <td>${{ $withdraw->amount }}</td>
                                    </tr>
                                    <tr>
                                        <td>Current Wallet Balance</td>
                                        <td>${{ $withdraw->user->wallet }}</td>
                                    </tr>

                                    <tr>
                                        <td>Status </td>
                                        <td>
                                            @if ($withdraw->status == 'approved')
                                            <span class="badge bg-green text-green-fg">Approved</span>
                                            @elseif($withdraw->status == 'rejected')
                                            <span class="badge bg-red text-red-fg">Rejected</span>
                                            @else
                                            <span class="badge bg-yellow text-yellow-fg">Pending</span>
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <td> Action </td>
                                        <td>
                                            <div>
                                                <form action="{{ route('admin.payout-request.update', $withdraw->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <select name="status" id="status" class="form-control" {{ $withdraw->status != 'pending' ? 'disabled' : ''  }}>
                                                        <option value="approved" @selected($withdraw->status == 'approved')>Approved</option>
                                                        <option value="pending" @selected($withdraw->status == 'pending')>Pending</option>
                                                        <option value="rejected" @selected($withdraw->status == 'rejected')>Rejected</option>
                                                    </select>
                                                    <br>
                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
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