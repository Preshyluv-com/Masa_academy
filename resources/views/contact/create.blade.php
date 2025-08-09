<!DOCTYPE html>
<html>
<head>
    <title>MASA Academic Contact Form</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        form {
            max-width: 600px;
            margin: 30px auto;
        }
        label {
            display: block;
            margin-top: 15px;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">MASA Academic Contact Form</h2>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="name">Full Name:</label>
        <input type="text" name="name" required>

        <label for="profile">Profile Picture (optional):</label>
        <input type="file" name="profile" accept="image/*">

        <label for="phone">Phone Number:</label>
        <input type="text" name="phone" required>

        <label for="email">Email Address:</label>
        <input type="email" name="email" required>

        <label for="program">Select Program:</label>
        <select name="program" required id="program-select">
            <option value="">-- Select Program --</option>
            @foreach ($programs as $program)
                <option value="{{ $program }}">{{ $program }}</option>
            @endforeach
        </select>

        <label for="address">Address:</label>
        <textarea name="address" rows="3" required></textarea>

        <label for="courses">Select Courses (hold Ctrl/Cmd to select multiple):</label>
        <select name="courses[]" multiple required id="courses-select">
            {{-- This will be dynamically updated with JS --}}
        </select>

        <button type="submit" style="margin-top: 20px;">Submit</button>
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

        programSelect.addEventListener('change', function () {
            const selectedProgram = this.value;
            const courses = programCourses[selectedProgram] || [];

            // Clear existing options
            coursesSelect.innerHTML = '';

            // Populate new options
            courses.forEach(course => {
                const option = document.createElement('option');
                option.value = course;
                option.textContent = course;
                coursesSelect.appendChild(option);
            });
        });
    </script>
</body>
</html>
