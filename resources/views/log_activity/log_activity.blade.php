@extends('layouts.admin')

@section('main')
<div class="container">
    <h1 class="my-4">Log Aktivitas</h1>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Description</th>
                <th>Terjadi Pada</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($farhan_logs as $log)
                <tr>
                    <td>{{ $log->id }}</td>
                    <td>{{ $log->description }}</td>
                    <td>{{ $log->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
