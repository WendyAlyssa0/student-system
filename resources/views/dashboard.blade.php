<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body {
            overflow-x: hidden;
        }

        .sidebar {
            height: 100vh;
            background: #0f2e4d;
            color: white;
            position: fixed;
            width: 220px;
            padding-top: 20px;
        }

        .sidebar a {
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #466f98;
            border-radius: 10px;
        }

        .sidebar h4 {
            font-weight: 600;
        }
        a nav-link {
            font-size: 18px;
            font-weight: 500;
        }
        a nav-link.active {
            background: #466f98;
            border-radius: 10px;
            font-weight: 600;
        }


        .main-content {
            margin-left: 220px;
        }

        .topbar {
            background: white;
            padding: 15px 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

    </style>

</head>

<body class="bg-light">

<!-- SIDEBAR -->
<div class="sidebar">

    <!-- LOGO / TITLE -->
    <h4 class="text-center mb-4">
        Student<br>
        <span style="font-size: 18px; opacity: 1.0;">
            Management System
        </span>
    </h4>

    <!-- NAV LINKS -->
    <a href="/dashboard" class="nav-link">
        <i class="bi bi-house-door-fill me-2"></i>
        Home
    </a>

    <a href="/students" class="nav-link">
        <i class="bi bi-people-fill me-2"></i>
        Students
    </a>

    <a href="/students/create" class="nav-link">
        <i class="bi bi-person-plus-fill me-2"></i>
        Add Student
    </a>

</div>
<!-- MAIN CONTENT -->
    <div class="main-content">

    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between align-items-center">

        <h4 class="mb-0">
            Dashboard
        </h4>

        <span>
            Welcome Admin
        </span>

    </div>

    <!-- PAGE CONTENT -->
    <div class="container-fluid p-4">

<!-- DASHBOARD CARDS -->
<div class="row g-4 mb-4">

    <!-- TOTAL STUDENTS -->
    <div class="col-md-6">
        <div class="card bg-primary text-white shadow border-0 h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5>Total Students</h5>
                    <h1>{{ $totalStudents }}</h1>
                </div>

                <i class="bi bi-people-fill" style="font-size: 60px;"></i>

            </div>

        </div>

    </div>

    <!-- TOTAL COURSES -->
    <div class="col-md-6">

        <div class="card bg-success text-white shadow border-0 h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <h5>Total Courses</h5>
                    <h1>{{ $totalCourses }}</h1>
                </div>

                <i class="bi bi-book-fill" style="font-size: 60px;"></i>

            </div>

        </div>

    </div>

</div>

<!-- CHART -->
<div class="card shadow border-0 mb-4">

    <div class="card-header">
        Students Per Course
    </div>

    <div class="card-body">

        <div style="height: 400px;">

            <canvas id="courseChart"></canvas>

        </div>

    </div>

</div>

<!-- RECENT STUDENTS -->
<div class="card shadow border-0">

    <div class="card-header">
        Recent Students
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-hover">

            <thead class="table-light">

                <tr>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Email</th>
                </tr>

            </thead>

            <tbody>

                @foreach($recentStudents as $student)

                <tr>

                    <td>{{ $student->name }}</td>

                    <td>{{ $student->course }}</td>

                    <td>{{ $student->email }}</td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('courseChart');

const courseLabels = {!! json_encode($courseData->pluck('course')) !!};

const courseTotals = {!! json_encode($courseData->pluck('total')) !!};

new Chart(ctx, {
    type: 'bar',

    data: {
        labels: courseLabels,

        datasets: [{
            label: 'Students Per Course',
            data: courseTotals,

            backgroundColor: [
                '#0d6efd',
                '#198754',
                '#dc3545',
                '#ffc107',
                '#6f42c1'
            ],

            borderWidth: 1
        }]
    },

    options: {
        responsive: true,

        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

</script>

</body>
</html>