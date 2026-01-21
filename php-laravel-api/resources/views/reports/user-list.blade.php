
@extends('layouts.report')
@section('content')
<div id="report-title"><h1>User</h1></div>
<table class="table table-sm table-striped">
    <thead>
        <tr>
            <th>Username</th>
            <th>Email</th>
            <th>Telephone</th>
            <th>Photo</th>
            <th>User Role Id</th>
            <th>Parent Id</th>
            <th>Student Id</th>
            <th>Mentor Id</th>
        </tr>
    </thead>
    <tbody>
        @foreach($records as $record)
        <tr>
            <td>{{ $record->username }}</td>
            <td>{{ $record->email }}</td>
            <td>{{ $record->telephone }}</td>
            <td>{{ $record->photo }}</td>
            <td>{{ $record->user_role_id }}</td>
            <td>{{ $record->parent_id }}</td>
            <td>{{ $record->student_id }}</td>
            <td>{{ $record->mentor_id }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
