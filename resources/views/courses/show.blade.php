<!DOCTYPE html>
<html>
<head>
    <title>Course Detail</title>
</head>
<body>
    <h1>Course Detail</h1>
    <a href="/students">Back to List</a>
    <br><br>

    <p><strong>ID:</strong> {{ $course->id }}</p>
    <p><strong>Code:</strong> {{ $course->code }}</p>
    <p><strong>Title:</strong> {{ $course->title }}</p>
    <p><strong>Credits:</strong> {{ $course->credits }}</p>
    <p><strong>Description:</strong> {{ $course->description ?? 'N/A' }}</p>

    <a href="/courses/{{ $course->id }}/edit">Edit Course</a>
</body>
</html>