<x-layout>
    <div class="max-w-3xl mx-auto px-4 py-10">

        <a href="{{ route('posts.index') }}"
           class="text-sm text-indigo-600 hover:underline mb-6 inline-block">
            ← Wróć do listy postów
        </a>

        <h1 class="text-4xl font-bold tracking-tight mb-3">
            {{ $post->title }}
        </h1>

        <div class="flex items-center gap-4 text-sm text-gray-500 mb-8">
            <span>By <strong>{{ $post->author ?? 'Unknown' }}</strong></span>
            <span>{{ $post->created_at->format('d M Y') }}</span>
            <span>💬 {{ $post->comments_count }} comment(s)</span>
        </div>

        @if($post->photo)
            <img src="{{ asset('storage/' . $post->photo) }}"
                 class="w-full rounded-xl mb-8 object-cover max-h-80" alt="{{ $post->title }}">
        @endif

        <div class="prose max-w-none mb-10 text-gray-800 leading-relaxed">
            {!! nl2br(e($post->content)) !!}
        </div>

        <form method="POST" action="{{ route('posts.like', $post->slug) }}" class="mb-10">
            @csrf
            <button type="submit"
                class="inline-flex items-center gap-2 border rounded-full px-5 py-2 text-sm hover:bg-red-50 hover:border-red-300 transition">
                ❤️ Lubię to &nbsp;<span class="font-semibold">{{ $post->likes }}</span>
            </button>
        </form>

        <hr class="mb-8">

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-3 mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <h2 class="text-2xl font-semibold mb-6">
            Komentarze ({{ $post->comments->count() }})
        </h2>

        @forelse($post->comments as $comment)
            <div class="border-l-4 border-indigo-200 pl-4 mb-6">
                <div class="text-sm text-gray-500 mb-1">
                    <strong>{{ $comment->author_name ?? 'Anonymous' }}</strong>
                    · {{ $comment->created_at->diffForHumans() }}
                </div>
                <p class="text-gray-800 text-sm">{{ $comment->body }}</p>
            </div>
        @empty
            <p class="text-gray-400 text-sm mb-6">Brak komentarzy. Bądź pierwszy!</p>
        @endforelse

        <div class="mt-8 bg-gray-50 rounded-xl p-6">
            <h3 class="text-lg font-semibold mb-4">Dodaj komentarz</h3>

            <form method="POST" action="{{ route('posts.comments.store', $post->slug) }}">
                @csrf

                <div class="mb-4">
                    <label for="author_name" class="block text-sm font-medium text-gray-700 mb-1">
                        Twoje imię
                    </label>
                    <input
                        type="text"
                        id="author_name"
                        name="author_name"
                        value="{{ old('author_name') }}"
                        placeholder="Anonymous"
                        class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    />
                </div>

                <div class="mb-4">
                    <label for="body" class="block text-sm font-medium text-gray-700 mb-1">
                        Komentarz <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="body"
                        name="body"
                        rows="4"
                        placeholder="Napisz komentarz…"
                        class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-2 rounded-lg text-sm hover:bg-indigo-700 transition">
                    Wyślij komentarz
                </button>
            </form>
        </div>

    </div>
</x-layout>