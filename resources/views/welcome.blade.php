<x-layout>
    <x-slot:title>
        Welcome
    </x-slot:title>

    <p class="mt-2 text-sm text-gray-600">Now this is live on the internet! 🎉</p>

    <div class="max-w-2xl mx-auto">
        <!-- Mulai perulangan data dari controller -->
        @foreach ($chirps as $chirp)
            <div class="card bg-base-100 shadow mt-8">
                <div class="card-body">
                    <div>
                        <div class="font-semibold">{{ $chirp['author'] }}</div>
                        <div class="mt-1">{{ $chirp['message'] }}</div>
                        <div class="text-sm text-gray-500 mt-2">{{ $chirp['time'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
        <!-- Selesai perulangan -->
    </div>
</x-layout>