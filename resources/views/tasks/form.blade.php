<x-app-layout>
    <div class="max-w-xl mx-auto p-4 space-y-4">
        @foreach ($errors->all() as $error)
            <p class="text-red-600">{{ $error }}</p>
        @endforeach

        @if (! $task->exists)
            <form method="GET" action="{{ route('tasks.create') }}">
                <label class="block">Start from a template
                    <select name="template" onchange="this.form.submit()" class="block w-full rounded border-gray-300">
                        <option value="">None</option>
                        @foreach ($templates as $t)
                            <option value="{{ $t->id }}" @selected(request('template') == $t->id)>{{ $t->name }}</option>
                        @endforeach
                    </select>
                </label>
            </form>
        @endif

        <form method="POST" action="{{ $task->exists ? route('tasks.update', $task) : route('tasks.store') }}" class="space-y-3">
            @csrf
            @if ($task->exists) @method('PUT') @endif

            <label class="block">Name
                <input name="name" required value="{{ old('name', $task->name) }}" class="block w-full rounded border-gray-300">
            </label>
            <label class="block">Category
                <select name="category" class="block w-full rounded border-gray-300">
                    @foreach ($categories as $c)
                        <option value="{{ $c }}" @selected(old('category', $task->category) === $c)>{{ ucfirst($c) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">Repeat every
                <input type="number" name="interval_value" min="1" required value="{{ old('interval_value', $task->interval_value ?? 1) }}" class="block w-full rounded border-gray-300">
            </label>
            <label class="block">Unit
                <select name="interval_type" class="block w-full rounded border-gray-300">
                    @foreach (['days', 'weeks', 'months'] as $u)
                        <option value="{{ $u }}" @selected(old('interval_type', $task->interval_type ?? 'months') === $u)>{{ $u }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">Last done
                <input type="date" name="last_done_date" max="{{ $today }}" required value="{{ old('last_done_date', $task->last_done_date ?? $today) }}" class="block w-full rounded border-gray-300">
            </label>
            <label class="block">Assigned to
                <select name="assignee_id" class="block w-full rounded border-gray-300">
                    <option value="">Unassigned</option>
                    @foreach ($members as $m)
                        <option value="{{ $m->id }}" @selected(old('assignee_id', $task->assignee_id) == $m->id)>{{ $m->name }}</option>
                    @endforeach
                </select>
            </label>
            <x-primary-button>Save</x-primary-button>
            <a href="{{ route('dashboard') }}" class="underline ml-3">Cancel</a>
        </form>

        @if ($task->exists)
            <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
                @csrf
                @method('DELETE')
                <x-danger-button>Delete</x-danger-button>
            </form>
        @endif
    </div>
</x-app-layout>
