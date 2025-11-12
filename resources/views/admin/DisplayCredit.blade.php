@extends('layouts.app')

@section('content')
<style>
    .table {
        font-size: 13px;
    }
    .table th, .table td {
        padding: 8px;
    }
</style>

<div class="container-fluid py-2">
    <h5 class="page-title">Stored Credit Periods</h5>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Credit Period</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($creditPeriods as $creditPeriod)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $creditPeriod->credit }}&nbsp;{{ $creditPeriod->period }}</td>
                    <td>{{ ucfirst($creditPeriod->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
