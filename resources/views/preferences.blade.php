<x-app-layout>
    <div class="max-w-xl mx-auto p-4 space-y-4">
        @foreach ($errors->all() as $error)
            <p class="text-red-600">{{ $error }}</p>
        @endforeach
        <form method="POST" action="{{ route('preferences.update') }}" class="space-y-3">
            @csrf
            <label class="block">Remind me by
                <select name="method" class="block w-full rounded border-gray-300">
                    <option value="email" @selected($method === 'email')>Email</option>
                    <option value="browser" @selected($method === 'browser')>Browser notification</option>
                </select>
            </label>
            <label class="block">Days before the due date
                <input type="number" name="lead_days" min="0" max="60" required value="{{ $lead }}" class="block w-full rounded border-gray-300">
            </label>
            <x-primary-button>Save</x-primary-button>
        </form>
        <button type="button" class="underline py-3" data-key="{{ config('webpush.public') }}" onclick="enablePush(this)">Enable notifications in this browser</button>
        <p id="push-status"></p>
    </div>
</x-app-layout>
