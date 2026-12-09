<x-layout>
    <x-slot:title>
        Welcome
    </x-slot:title>

    <div class="max-w-2xl mx-auto">
        @forelse ($chirps as $chirp)
        <div class="card bg-base-100 shadow mt-8">
            <div class="card-body">
                <div class="font-semibold">{{ $chirp->user?->name ?? 'Anonymous' }}</div>
                <p>{{ $chirp->message }}</p>
                <div class="text-sm text-base-content/60">{{ $chirp->created_at->diffForHumans() }}</div>
            </div>
        </div>
        @empty
        <p class="text-center text-base-content/60 mt-8">
            No chirps yet. Be the first to chirp!
        </p>
        @endforelse
    </div>
</x-layout>