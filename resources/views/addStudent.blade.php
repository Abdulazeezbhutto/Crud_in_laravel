<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add New User</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-header bg-primary text-white rounded-top-4">
        <h4 class="mb-0">➕ Add New User</h4>
      </div>
      <div class="card-body p-4">

        <!--  Success Message -->
        @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        <!--  Error Message -->
        @if (session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        <!--  Validation Errors -->
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="addstudent" method="post">
          @csrf
          <!-- Name -->
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
              value="{{ old('name') }}" placeholder="Enter full name">
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
              value="{{ old('email') }}" placeholder="Enter email">
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Password -->
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
              placeholder="Enter password">
            @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Department -->
          <div class="mb-3">
            <label class="form-label">Department</label>
            <input type="text" name="department" class="form-control @error('department') is-invalid @enderror"
              value="{{ old('department') }}" placeholder="Enter department">
            @error('department')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Batch -->
          <div class="mb-3">
            <label class="form-label">Batch</label>
            <input type="text" name="batch" class="form-control @error('batch') is-invalid @enderror"
              value="{{ old('batch') }}" placeholder="Enter batch">
            @error('batch')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <button type="submit" class="btn btn-success w-100">Add User</button>
        </form>
      </div>
    </div>
    <a href="studentslist" style="display:inline-block; 
          text-decoration:none; 
          color:white; 
          background-color:#4a90e2; 
          padding:12px 24px; 
          border-radius:30px; 
          font-size:16px; 
          font-weight:500; 
          transition: all 0.3s ease;">
      view All user
    </a>

    <!-- Welcome Button -->
    <div class="text-center mt-4">
      <a href="/" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
        🏠 Welcome Page
      </a>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>