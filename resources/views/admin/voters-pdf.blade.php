<!DOCTYPE html>
<html>
<head>
    <title>Voters List</title>
    <style>
        body {
            font-family: sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
            text-align: left;
        }
    </style>
</head>
<body>
    <h1>Voters List</h1>
    <table>
        <thead>
            <tr>
                <th>Student Number</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Date of Birth</th>
                <th>Course</th>
                <th>Address</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($voters as $voter)
                <tr>
                    <td>{{ $voter->student_number }}</td>
                    <td>{{ $voter->first_name }} {{ $voter->last_name }}</td>
                    <td>{{ $voter->gender }}</td>
                    <td>{{ $voter->date_of_birth }}</td>
                    <td>{{ $voter->course }}</td>
                    <td>{{ $voter->address }}</td>
                    <td>{{ $voter->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
