<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit User</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      border-radius: 18px;
    }
    .card-header {
      border-radius: 18px 18px 0 0 !important;
    }
    .btn-custom {
      border-radius: 10px;
      font-weight: 600;
      transition: 0.3s ease-in-out;
    }
    .btn-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .form-label {
      font-weight: 600;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-lg-7 col-md-9">
      <div class="card shadow border-0">
        <div class="card-header bg-warning text-dark d-flex align-items-center">
          <h4 class="mb-0">✏️ Edit Student</h4>
        </div>
        <div class="card-body p-4">

          <!-- Success/Error Messages -->
          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              ✅ {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif
          @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              ❌ {{ session('error') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif

          <!-- Edit Form -->
          <form action="{{ url('updatestudent') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $student->id }}">

            <!-- Name -->
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" 
                     name="name" 
                     class="form-control @error('name') is-invalid @enderror" 
                     value="{{ old('name', $student->name) }}" 
                     placeholder="Enter student's full name">
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input type="email" 
                     name="email" 
                     class="form-control @error('email') is-invalid @enderror" 
                     value="{{ old('email', $student->email) }}" 
                     placeholder="example@domain.com">
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Department -->
            <div class="mb-3">
              <label class="form-label">Department</label>
              <input type="text" 
                     name="department" 
                     class="form-control @error('department') is-invalid @enderror" 
                     value="{{ old('department', $student->department) }}" 
                     placeholder="Enter department name">
              @error('department')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Batch -->
            <div class="mb-3">
              <label class="form-label">Batch</label>
              <input type="text" 
                     name="batch" 
                     class="form-control @error('batch') is-invalid @enderror" 
                     value="{{ old('batch', $student->batch) }}" 
                     placeholder="e.g. 2023">
              @error('batch')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Update Button -->
            <button type="submit" class="btn btn-warning btn-custom w-100">💾 Update Student</button>
          </form>
        </div>
      </div>

      <!-- Back to List -->
      <div class="text-center mt-4">
        <a href="{{ url('studentslist') }}" class="btn btn-primary btn-custom px-4 py-2">
          📋 Back to Students List
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
