<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

<h1>Student List</h1>

@if(session('success'))
    <p style="color:green">
        {{ session('success') }}
    </p>
@endif

<a href="{{ route('students.create') }}">
    Add Student
</a>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Student Number</th>
            <th>Name</th>
            <th>Email</th>
            <th>Enrollments</th>
        </tr>
    </thead>

    <tbody>
        @foreach($students as $student)
        <tr>
            <td>{{ $student->student_number }}</td>

            <td>
                {{ $student->first_name }}
                {{ $student->last_name }}
            </td>

            <td>{{ $student->email }}</td>

            <td>
                {{ $student->enrollments->count() }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $students->links() }}

</body>
</html> 