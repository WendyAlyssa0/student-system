<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

<h1>Add Student</h1>

<a href="/students">Back</a>

<form action="/students" method="POST">
    @csrf

    <p>
        Name:
        <input type="text" name="name" required>
    </p>

    <p>
        Course:
        <input type="text" name="course" required>
    </p>

    <p>
        Year Level:
        <input type="text" name="year_level" required>
    </p>

    <p>
        Email:
        <input type="email" name="email" required>
    </p>

    <button type="submit">Save</button>
</form>

</body>
</html>