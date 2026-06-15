<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Todo App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">To-Do List</h1>
            <a href="{{ route('todos.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">Add Todo</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <ul class="space-y-3">
            @forelse($todos as $todo)
                <li class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <div class="flex items-center space-x-3">
                        <form action="{{ route('todos.update', $todo->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="title" value="{{ $todo->title }}">
                            <input type="checkbox" name="is_completed" value="1" {{ $todo->is_completed ? 'checked' : '' }} onchange="this.form.submit()" class="h-5 w-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        </form>
                        <span class="{{ $todo->is_completed ? 'line-through text-gray-400' : 'text-gray-700' }} font-medium">
                            {{ $todo->title }}
                        </span>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('todos.edit', $todo->id) }}" class="text-yellow-500 hover:text-yellow-600 text-sm font-semibold">Edit</a>
                        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-600 text-sm font-semibold">Delete</button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="text-center py-8 text-gray-500">No tasks found. Add some!</li>
            @endforelse
        </ul>
    </div>
</body>
</html>