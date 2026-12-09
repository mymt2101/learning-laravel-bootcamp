<x-layout>
    <x-slot:title>
        Welcome
    </x-slot:title>

    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mt-8">Latest Chirps</h1>

        <div class="space-y-4 mt-8">
            @forelse ($chirps as $chirp)
                <x-chirp :chirp="$chirp" />
            @empty
            <p class="text-center text-base-content/60 mt-8">
                No chirps yet. Be the first to chirp!
            </p>
            @endforelse
        </div>
    </div>
</x-layout>