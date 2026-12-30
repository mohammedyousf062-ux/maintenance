<x-app-layout>
    <div class="max-w-2xl mx-auto p-4 space-y-6">
        <div class="flex flex-wrap gap-3 justify-between">
            <a href="{{ route('tasks.create') }}" class="rounded bg-gray-800 text-white px-4 py-3">{{ __('+ Add task') }}</a>
            <a href="{{ route('history.export') }}" class="underline py-3">{{ __('Export history (CSV)') }}</a>
            <a href="{{ route('preferences.edit') }}" class="underline py-3">{{ __('Reminders') }}</a>
            <a href="{{ route('household.show') }}" class="underline py-3">{{ __('Household') }}</a>
        </div>
        @foreach ($errors->all() as $error)
            <p class="text-red-600">{{ $error }}</p>
        @endforeach
        <form method="GET">
            <label>{{ __('Category') }}
                <select name="category" onchange="this.form.submit()" class="rounded border-gray-300">
                    <option value="">{{ __('All') }}</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c }}" @selected($category === $c)>{{ __(ucfirst($c)) }}</option>
                    @endforeach
                </select>
            </label>
        </form>

        @foreach (['overdue' => [__('Overdue'), 'text-red-700'], 'due_soon' => [__('Due Soon'), 'text-amber-700'], 'upcoming' => [__('Upcoming'), 'text-green-700']] as $key => [$title, $color])
            <section class="space-y-2">
                <h2 class="text-xl font-bold {{ $color }}">{{ $title }}</h2>
                @forelse ($groups->get($key, []) as $task)
                    <div class="bg-white rounded shadow p-4 space-y-2">
                        <p class="font-semibold">{{ $task->name }}</p>
                        <p class="text-sm text-gray-600">{{ __('Due :date', ['date' => $task->next_due_date]) }} · {{ __(ucfirst($task->category)) }} · {{ $task->assignee->name ?? __('Unassigned') }}</p>
                        <form method="POST" action="{{ route('tasks.done', $task) }}" class="space-y-2">
                            @csrf
                            <x-primary-button>{{ __('Done') }}</x-primary-button>
                            <details>
                                <summary class="py-2 cursor-pointer">{{ __('Date, note or cost (optional)') }}</summary>
                                <label class="block">{{ __('Date') }}
                                    <input type="date" name="done_on" value="{{ now('Africa/Tripoli')->toDateString() }}" required class="block w-full rounded border-gray-300">
                                </label>
                                <label class="block">{{ __('Note') }}
                                    <input name="note" maxlength="1000" class="block w-full rounded border-gray-300">
                                </label>
                                <label class="block">{{ __('Cost') }}
                                    <input type="number" name="cost" min="0" step="0.01" class="block w-full rounded border-gray-300">
                                </label>
                            </details>
                        </form>
                        <p><a href="{{ route('tasks.history', $task) }}" class="underline me-4">{{ __('History') }}</a>
                        <a href="{{ route('tasks.edit', $task) }}" class="underline">{{ __('Edit') }}</a></p>
                    </div>
                @empty
                    <p class="text-gray-500">{{ __('Nothing here.') }}</p>
                @endforelse
            </section>
        @endforeach
    </div>
</x-app-layout>
