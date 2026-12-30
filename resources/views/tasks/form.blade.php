<x-app-layout>
    <div class="max-w-xl mx-auto p-4 space-y-4">
        @foreach ($errors->all() as $error)
            <p class="text-red-600">{{ $error }}</p>
        @endforeach

        @if (! $task->exists)
            <form method="GET" action="{{ route('tasks.create') }}">
                <label class="block">{{ __('Start from a template') }}
                    <select name="template" onchange="this.form.submit()" class="block w-full rounded border-gray-300">
                        <option value="">{{ __('None') }}</option>
                        @foreach ($templates as $t)
                            <option value="{{ $t->id }}" @selected(request('template') == $t->id)>{{ __($t->name) }}</option>
                        @endforeach
                    </select>
                </label>
            </form>
        @endif

        <form method="POST" action="{{ $task->exists ? route('tasks.update', $task) : route('tasks.store') }}" class="space-y-3">
            @csrf
            @if ($task->exists) @method('PUT') @endif

            <label class="block">{{ __('Name') }}
                <input name="name" required value="{{ old('name', $task->name) }}" class="block w-full rounded border-gray-300">
            </label>
            <label class="block">{{ __('Category') }}
                <select name="category" class="block w-full rounded border-gray-300">
                    @foreach ($categories as $c)
                        <option value="{{ $c }}" @selected(old('category', $task->category) === $c)>{{ __(ucfirst($c)) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">{{ __('Repeat every') }}
                <input type="number" name="interval_value" min="1" required value="{{ old('interval_value', $task->interval_value ?? 1) }}" class="block w-full rounded border-gray-300">
            </label>
            <label class="block">{{ __('Unit') }}
                <select name="interval_type" class="block w-full rounded border-gray-300">
                    @foreach (['days', 'weeks', 'months'] as $u)
                        <option value="{{ $u }}" @selected(old('interval_type', $task->interval_type ?? 'months') === $u)>{{ __($u) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">{{ __('Last done') }}
                <input type="date" name="last_done_date" max="{{ $today }}" required value="{{ old('last_done_date', $task->last_done_date ?? $today) }}" class="block w-full rounded border-gray-300">
            </label>
            <label class="block">{{ __('Assigned to') }}
                <select name="assignee_id" class="block w-full rounded border-gray-300">
                    <option value="">{{ __('Unassigned') }}</option>
                    @foreach ($members as $m)
                        <option value="{{ $m->id }}" @selected(old('assignee_id', $task->assignee_id) == $m->id)>{{ $m->name }}</option>
                    @endforeach
                </select>
            </label>
            <x-primary-button>{{ __('Save') }}</x-primary-button>
            <a href="{{ route('dashboard') }}" class="underline ms-3">{{ __('Cancel') }}</a>
        </form>

        @if ($task->exists)
            <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('{{ __('Delete this task?') }}')">
                @csrf
                @method('DELETE')
                <x-danger-button>{{ __('Delete') }}</x-danger-button>
            </form>
        @endif
    </div>
</x-app-layout>
