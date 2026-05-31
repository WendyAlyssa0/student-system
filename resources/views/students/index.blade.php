<!DOCTYPE html>
<html>
<head>
    <title>Students</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body {
            overflow-x: hidden;
            background: #f8f9fa;
        }

        /* SIDEBAR */
        .sidebar {
            width: 220px;
            height: 100vh;
            position: fixed;
            background: #212529;
            color: white;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #343a40;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 220px;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 18px 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

    </style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h3 class="text-center mb-4">
        Student
            <span class="text-primary">
                Management system
            </span>
        </h3>

    <a href="/dashboard">
        Home
    </a>

    <a href="/students">
        Students
    </a>

    <a href="/students/create">
        Add Student
    </a>

</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <!-- TOPBAR -->
    <div class="topbar">

        <h4 class="mb-0">
            Students
        </h4>

    </div>

    <!-- PAGE CONTENT -->
    <div class="container-fluid p-4">

        <!-- ADD BUTTON -->
        <div class="mb-3">

            <a href="/students/create" class="btn btn-primary">
                + Add Student
            </a>

        </div>

        <!-- TABLE CARD -->
        <div class="card shadow border-0">

            <div class="card-body">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Course</th>
                            <th>Year Level</th>
                            <th>Email</th>
                            <th width="130">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($students as $student)

                        <tr>

                            <td>{{ $student->id }}</td>

                            <td>{{ $student->name }}</td>

                            <td>{{ $student->course }}</td>

                            <td>{{ $student->year_level }}</td>

                            <td>{{ $student->email }}</td>

                            <td>

                                <!-- EDIT -->
                                <a href="/students/{{ $student->id }}/edit"
                                   class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <!-- DELETE -->
                                <form action="/students/{{ $student->id }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this student?')">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6" class="text-center text-muted">
                                No students found
                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>