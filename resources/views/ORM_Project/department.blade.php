<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Department Form</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #f5f7fa, #c3cfe2);
    }

    .card {
      border: 2px solid black;
      border-radius: 4px;
      width: 70%;
      margin: auto;
      font-size: larger;
      font-weight: bold;
    }

    .card-header {
      background-color:gray;
      color: #ffffff;
      padding: 1.5rem;
      border-bottom: 1px solid #dee2e6;
    }

    .form-control:focus, .form-select:focus {
      border-color: #6c63ff;
      box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.25);
    }

    .btn-primary {
      background-color: green;
      border-color: black;
      color:#ffffff
    }

    .btn-primary:hover {
      background-color: grey;
      color:#f5f7fa
      border-color: black;
    }

    textarea {
      resize: none;
    }

    @media (max-width: 768px) {
      .card {
        width: 100%;
      }
    }
  </style>
</head>
<body>

  <div class="container py-5">
    <div class="card shadow-lg">
      <div class="card-header text-center">
        <h2 class="mb-0 fw-bold">Department Information</h2>
      </div>
      <div class="card-body px-4 py-5">
        <form action="{{ route('insert.dept')}}" method="POST">
          @csrf
          <!-- Department Name -->
          <div class="mb-4">
            <label for="dept_name" class="form-label">Department Name:</label>
            <input type="text" id="dept_name" name="dept_name" class="form-control" value="{{ old('dept_name')}}" placeholder="e.g. Computer Science">
            @error('dept_name')
                <p class="text-danger">{{ $message}}</p>
            @enderror
          </div>

          <!-- Department Head -->
          <div class="mb-4">
            <label for="dept_head" class="form-label">Department Head:</label>
            <input type="text" id="dept_head" name="dept_head" class="form-control" value="{{ old('dept_head')}}" placeholder="e.g. Dr. Amir Akber">
            @error('dept_head')
                <p class="text-danger">{{ $message}}</p>
            @enderror
          </div>

          <!-- Faculty Dropdown -->
          <div class="mb-4">
            <label for="faculty" class="form-label">Select Faculty:</label>
            <select id="faculty" name="dept_faculty" class="form-select">
              <option value="" selected disabled>Choose faculty...</option>
              <option value="Science & Technology" {{ old('dept_faculty') == 'Science & Technology' ? 'selected' : ''}}>Science & Technology</option>
              <option value="Arts & Humanities" {{ old('dept_faculty') == 'Arts & Humanities' ? 'selected' : ''}}>Arts & Humanities</option>
              <option value="Business & Economics" {{ old('dept_faculty') == 'Business & Economics' ? 'selected' : ''}}>Business & Economics</option>
              <option value="Social Sciences" {{ old('dept_faculty') == 'Social Sciences' ? 'selected' : ''}}>Social Sciences</option>
              <option value="Health Sciences" {{ old('dept_faculty') == 'Health Sciences' ? 'selected' : ''}}>Health Sciences</option>
            </select>
            @error('dept_faculty')
                <p class="text-warning">{{ $message}}</p>
            @enderror
          </div>

          <!-- Department Email -->
          <div class="mb-4">
            <label for="dept_email" class="form-label">Department Email:</label>
            <input type="email" id="dept_email" name="dept_email" class="form-control" value="{{ old('dept_email')}}" placeholder="e.g. dept@example.com" >
            @error('dept_email')
                <p class="text-danger">{{ $message}}</p>
            @enderror
          </div>

          <!-- Contact Number -->
          <div class="mb-4">
            <label for="dept_contact" class="form-label">Contact Number:</label>
            <input type="tel" id="dept_contact" name="dept_contact" class="form-control" value="{{ old('dept_contact')}}" placeholder="e.g. 042-12345678" >
            @error('dept_contact')
                <p class="text-danger">{{ $message}}</p>
            @enderror
          </div>


          <!-- Department Description -->
          <div class="mb-4">
            <label for="dept_description" class="form-label">Department Description:</label>
            <textarea id="dept_description" name="dept_description" rows="4" class="form-control" value="{{ old('dept_description')}}" placeholder="Briefly describe the department..." ></textarea>
            @error('dept_description')
                <p class="text-danger">{{ $message}}</p>
            @enderror
          </div>

          <!-- Submit Button -->
          <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">Submit</button>
          </div>
          <!-- Back Button -->
          <div class="d-grid mt-3">
            <a href="{{ route('fetch.dept') }}" class="btn btn-secondary btn-lg">Back to Main Page</a></div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
