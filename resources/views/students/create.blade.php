<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>
    <h1>Add Student</h1>
    <a href="/students">Back to List</a>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/students" method="POST">
        @csrf
        <div>
            <label>Name:</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label>Phone:</label><br>
            <input type="text" name="phone" value="{{ old('phone') }}" required>
        </div>
        <div>
            <label>Address:</label><br>
            <textarea name="address">{{ old('address') }}</textarea>
        </div>
        <div>
            <label>Date of Birth:</label><br>
            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
        </div>
        <br>
        <button type="submit">Save Student</button>
    </form>
</body>
</html>