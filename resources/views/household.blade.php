<x-app-layout>
    <div class="max-w-xl mx-auto p-6 space-y-6">
        @foreach ($errors->all() as $error)
            <p class="text-red-600">{{ $error }}</p>
        @endforeach

        @if ($household)
            <h1 class="text-2xl font-bold">{{ $household->name }}</h1>
            <p>{{ __('Invite code:') }} <strong>{{ $household->invite_code }}</strong></p>
            <ul class="list-disc pl-6">
                @foreach ($household->members as $member)
                    <li>{{ $member->name }}</li>
                @endforeach
            </ul>
        @else
            <form method="POST" action="{{ route('household.store') }}" class="space-y-2">
                @csrf
                <label class="block">{{ __('New household name') }}
                    <input name="name" required class="block w-full rounded border-gray-300">
                </label>
                <x-primary-button>{{ __('Create') }}</x-primary-button>
            </form>
            <form method="POST" action="{{ route('household.join') }}" class="space-y-2">
                @csrf
                <label class="block">{{ __('Or enter an invite code') }}
                    <input name="invite_code" required class="block w-full rounded border-gray-300">
                </label>
                <x-primary-button>{{ __('Join') }}</x-primary-button>
            </form>
        @endif
    </div>
</x-app-layout>
