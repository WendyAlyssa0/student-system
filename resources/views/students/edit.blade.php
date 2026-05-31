<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h1>Edit Student</h1>

<a href="/students">Back</a>

<form action="/students/{{ $student->id }}" method="POST">
    @csrf
    @method('PUT')

    <p>
        Name:
        <input type="text" name="name" value="{{ $student->name }}">
    </p>

    <p>
        Course:
        <input type="text" name="course" value="{{ $student->course }}">
    </p>

    <p>
        Year Level:
        <input type="text" name="year_level" value="{{ $student->year_level }}">
    </p>

    <p>
        Email:
        <input type="email" name="email" value="{{ $student->email }}">
    </p>

    <button type="submit">Update</button>
</form>

</body>
</html>