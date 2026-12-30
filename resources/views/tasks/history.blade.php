<x-app-layout>
    <div class="max-w-2xl mx-auto p-4 space-y-3">
        <a href="{{ route('dashboard') }}" class="underline">{{ __('Back') }}</a>
        <h1 class="text-2xl font-bold">{{ __(':name: history', ['name' => $task->name]) }}</h1>
        @forelse ($entries as $entry)
            <div class="bg-white rounded shadow p-4">
                <p class="font-semibold">{{ $entry->done_on }} · {{ $entry->user->name }}</p>
                @if ($entry->cost !== null) <p>{{ __('Cost: :cost', ['cost' => $entry->cost]) }}</p> @endif
                @if ($entry->note) <p>{{ $entry->note }}</p> @endif
            </div>
        @empty
            <p>{{ __('Not done yet.') }}</p>
        @endforelse
    </div>
</x-app-layout>
