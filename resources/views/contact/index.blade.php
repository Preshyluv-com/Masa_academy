<!DOCTYPE html>
<html>
<head>
    <title>MASA Academic - Contact Submissions</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background: #f4f4f4;
        }
        img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>
<body>

<h2>Contact Form Submissions</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Profile</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Program</th>
            <th>Courses</th>
            <th>Address</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($contacts as $contact)
        <tr>
        <td>
         <a href="{{ route('contact.edit', $contact->id) }}">Edit</a> |
            <form action="{{ route('contact.destroy', $contact->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </td>
            <td>{{ $contact->id }}</td>
            <td>
                @if($contact->profile)
                    <img src="{{ asset('storage/' . $contact->profile) }}" alt="Profile">
                @else
                    N/A
                @endif
            </td>
            <td>{{ $contact->name }}</td>
            <td>{{ $contact->phone }}</td>
            <td>{{ $contact->email }}</td>
            <td>{{ $contact->program }}</td>
            <td>
                @foreach(json_decode($contact->courses, true) as $course)
                    <span>{{ $course }}</span><br>
                @endforeach
            </td>
            <td>{{ $contact->address }}</td>
            <td>{{ $contact->created_at->format('Y-m-d') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
