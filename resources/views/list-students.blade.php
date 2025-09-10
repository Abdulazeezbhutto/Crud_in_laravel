<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <h2 class="mb-4">📋 Students List</h2>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <table class="table table-bordered table-striped shadow-sm">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Batch</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($list as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->department }}</td>
                        <td>{{ $student->batch }}</td>
                        <td>
                            <form action="{{ url('editstudent') }}" method="POST" style="display:inline;">
                                @csrf
                                <input type="hidden" name="id" value="{{ $student->id }}">
                                <button type="submit" class="btn btn-sm btn-warning">
                                    ✏️ Edit
                                </button>
                            </form>

                            <!-- Delete Button -->
                            <form action="deletestudent" method="POST" style="display:inline;">
                                @csrf
                                <!-- @method('DELETE') -->
                                <input type="hidden" name="id" value="{{ $student->id }}">
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure?')">
                                    🗑️ Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No Students Found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Add & Welcome Buttons -->
        <div class="d-flex justify-content-between mt-4">
            <a href="addStudent" class="btn btn-success px-4 py-2 rounded-pill shadow-sm">
                ➕ Add User
            </a>
            <a href="/" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                🏠 Welcome Page
            </a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>