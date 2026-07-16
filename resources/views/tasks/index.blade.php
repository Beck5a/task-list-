<!DOCTYPE html>
<html>
<head>
    <div class="container">
    <title>Task Manager</title>
<link rel="stylesheet" href="/css/style.css">
<meta name="csrf-token" content="{{ csrf_token() }}">

</head>
<body>

    <h1>Task Manager</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <label for="name">Task Name</label>
        <br>

        <input
            type="text"
            id="name"
            name="name"
            placeholder="Enter a task"
        >

        <br><br>

        <button type="submit">
            Add Task
        </button>
    </form>

    <hr>

    <h2>Tasks</h2>

  <div id="task-list" class="list js-list">

    @foreach($tasks as $task)

        <div
            class="list__item is-idle js-item"
            data-id="{{ $task->id }}"
        >
            <span>
                {{ $task->priority }}.
                {{ $task->name }}
            </span>

            <a href="{{ route('tasks.edit', $task) }}">
                Edit
            </a>

            <form
                action="{{ route('tasks.archive', $task) }}"
                method="POST"
                style="display: inline;"
            >
                @csrf
                @method('PATCH')

                <button type="submit">
                    Delete
                </button>
            </form>

            <div class="drag-handle js-drag-handle"></div>
        </div>

    @endforeach

</div>
 <form action="{{ route('tasks.reorder') }}" method="POST">
    @csrf

    <input type="hidden" name="tasks" id="taskOrder">

    <button type="submit">
        Save Order
    </button>
</form>
</div>
<script src="/js/app.js"></script>
</body>
</html>