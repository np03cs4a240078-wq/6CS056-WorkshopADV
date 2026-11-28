<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>
    <h1>Edit Course</h1>
    <a href="/students">Back to List</a>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/courses/{{ $course->id }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Course Code:</label><br>
            <input type="text" name="code" value="{{ old('code', $course->code) }}" required>
        </div>
        <div>
            <label>Title:</label><br>
            <input type="text" name="title" value="{{ old('title', $course->title) }}" required>
        </div>
        <div>
            <label>Credits:</label><br>
            <input type="number" name="credits" value="{{ old('credits', $course->credits) }}" required>
        </div>
        <div>
            <label>Description:</label><br>
            <textarea name="description">{{ old('description', $course->description) }}</textarea>
        </div>
        <br>
        <button type="submit">Update Course</button>
    </form>
</body>
</html>