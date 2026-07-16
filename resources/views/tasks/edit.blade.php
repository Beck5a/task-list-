<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<h1>Edit Task</h1>

<form action="{{ route('tasks.update', $task) }}" method="POST">

    @csrf
    @method('PUT')

    <label>Task Name</label>
    <br>

    <input
        type="text"
        name="name"
        value="{{ $task->name }}"
    >

    <br><br>

    <button type="submit">
        Update</button>

</form>

<br>

<a href="/">Back to Tasks</a>

</body>
</html>