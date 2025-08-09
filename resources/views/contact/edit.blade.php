<!DOCTYPE html>
<html>
<head>
    <title>Edit Contact</title>
</head>
<body>

<h2>Edit Contact</h2>

<form action="{{ route('contact.update', $contact->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Name:</label>
    <input type="text" name="name" value="{{ $contact->name }}" required>

    <label>Profile (optional):</label>
    <input type="file" name="profile" accept="image/*">
    @if($contact->profile)
        <p>Current: <img src="{{ asset('storage/' . $contact->profile) }}" width="50"></p>
    @endif

    <label>Phone:</label>
    <input type="text" name="phone" value="{{ $contact->phone }}" required>

    <label>Email:</label>
    <input type="email" name="email" value="{{ $contact->email }}" required>

    <label>Program:</label>
    <select name="program" required id="program-select">
        @foreach ($programs as $program)
            <option value="{{ $program }}" {{ $program == $contact->program ? 'selected' : '' }}>{{ $program }}</option>
        @endforeach
    </select>

    <label>Address:</label>
    <textarea name="address" rows="3" required>{{ $contact->address }}</textarea>

    <label>Courses:</label>
    <select name="courses[]" multiple required id="courses-select">
        {{-- Will be populated by JS --}}
    </select>

    <button type="submit">Update</button>
</form>

<script>
    const programCourses = {
        "Computer Science": ["Data Structures", "Algorithms", "Web Development", "AI"],
        "Business Administration": ["Marketing", "Finance", "HR", "Business Law"],
        "Engineering": ["Thermodynamics", "Fluid Mechanics", "Statics", "Electronics"],
        "Medicine": ["Anatomy", "Physiology", "Pathology", "Pharmacology"],
        "Law": ["Criminal Law", "Property Law", "International Law", "Contract Law"],
        "Education": ["Curriculum Development", "Educational Psychology", "Assessment"],
        "Accounting": ["Financial Accounting", "Auditing", "Taxation", "Cost Accounting"],
        "Mass Communication": ["Broadcasting", "Journalism", "Media Law", "Advertising"],
        "Agriculture": ["Soil Science", "Crop Production", "Animal Science", "Agri-Economics"],
        "Pharmacy": ["Pharmaceutics", "Pharmacognosy", "Medicinal Chemistry", "Clinical Pharmacy"]
    };

    const programSelect = document.getElementById('program-select');
    const coursesSelect = document.getElementById('courses-select');
    const selectedCourses = @json(json_decode($contact->courses));

    function loadCourses() {
        const selectedProgram = programSelect.value;
        const courses = programCourses[selectedProgram] || [];
        coursesSelect.innerHTML = '';
        courses.forEach(course => {
            const option = document.createElement('option');
            option.value = course;
            option.textContent = course;
            if (selectedCourses.includes(course)) {
                option.selected = true;
            }
            coursesSelect.appendChild(option);
        });
    }

    programSelect.addEventListener('change', loadCourses);

    // Load initial courses when page loads
    window.onload = loadCourses;
</script>

</body>
</html>
