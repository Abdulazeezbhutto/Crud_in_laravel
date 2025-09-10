<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-warning text-dark rounded-top-4">
                <h4 class="mb-0">✏️ Edit User</h4>
            </div>
            <div class="card-body p-4">

                <!-- Success/Error Messages -->
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <!-- Edit Form -->
                <form action="{{ url('updatestudent/' . $student->id) }}" method="POST">
                    @csrf
                    @method('PUT') <!-- Best practice for updating -->

                    <input type="hidden" name="id" value="{{ $student->id }}">

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" 
                               name="name" 
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $student->name) }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" 
                               name="email" 
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $student->email) }}">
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
                               value="{{ old('department', $student->department) }}">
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
                               value="{{ old('batch', $student->batch) }}">
                        @error('batch')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Update Button -->
                    <button type="submit" class="btn btn-warning w-100">💾 Update User</button>
                </form>
            </div>
        </div>

        <!-- Back to List -->
        <div class="text-center mt-4">
            <a href="{{ url('studentslist') }}" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                📋 Back to Students List
            </a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
