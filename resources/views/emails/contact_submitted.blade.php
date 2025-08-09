<h2>New Contact Form Submission</h2>

<p><strong>Name:</strong> {{ $contact->name }}</p>
<p><strong>Email:</strong> {{ $contact->email }}</p>
<p><strong>Phone:</strong> {{ $contact->phone }}</p>
<p><strong>Program:</strong> {{ $contact->program }}</p>
<p><strong>Courses:</strong></p>
<ul>
    @foreach (json_decode($contact->courses, true) as $course)
        <li>{{ $course }}</li>
    @endforeach
</ul>
<p><strong>Address:</strong> {{ $contact->address }}</p>
@if($contact->profile)
    <p><strong>Profile Picture:</strong> Attached separately or view in admin panel.</p>
@endif
