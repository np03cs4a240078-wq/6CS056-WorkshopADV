<!DOCTYPE html>
<html>
<head>
    <title>Add New Course</title>
</head>
<body>
    <h1>Add New Course</h1>
    <a href="/students">Back to List</a>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/courses" method="POST">
        @csrf
        <div>
            <label>Course Code:</label><br>
            <input type="text" name="code" value="{{ old('code') }}" required>
        </div>
        <div>
            <label>Title:</label><br>
            <input type="text" name="title" value="{{ old('title') }}" required>
        </div>
        <div>
            <label>Credits:</label><br>
            <input type="number" name="credits" value="{{ old('credits') }}" required>
        </div>
        <div>
            <label>Description:</label><br>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>
        <br>
        <button type="submit">Save Course</button>
    </form>
</body>
</html>