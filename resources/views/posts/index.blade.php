<x-layout>
    <div class="max-w-6xl mx-auto px-4 py-10">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <h1 class="text-3xl font-bold tracking-tight">Blog</h1>

            <form method="GET" action="{{ route('posts.index') }}" class="flex gap-2">
                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Search posts…"
                    class="border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                />
                <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition">
                    Search
                </button>
                @if($search)
                    <a href="{{ route('posts.index') }}"
                       class="px-4 py-2 text-sm rounded-lg border hover:bg-gray-50 transition">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        {{-- Sortowanie --}}
        <div class="flex gap-2 mb-6">
            @foreach(['latest' => '🕒 Najnowsze', 'popular' => '❤️ Popularne', 'comments' => '💬 Komentarze'] as $val => $label)
                <a href="{{ route('posts.index', array_merge(request()->query(), ['sort' => $val])) }}"
                   class="px-3 py-1.5 text-xs rounded-full border transition
                       {{ ($sort ?? 'latest') === $val ? 'bg-indigo-600 text-white border-indigo-600' : 'hover:bg-gray-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if($search)
            <p class="text-sm text-gray-500 mb-6">
                {{ $posts->total() }} result(s) for <strong>"{{ $search }}"</strong>
            </p>
        @endif

        @forelse($posts as $post)
            <article class="border rounded-xl p-6 mb-6 hover:shadow-md transition bg-white">
                <a href="{{ route('posts.show', $post->slug) }}"
                   class="text-xl font-semibold hover:text-indigo-600 transition">
                    @if($search)
                        {!! preg_replace('/(' . preg_quote(e($search), '/') . ')/iu', '<mark class="bg-yellow-200 rounded px-0.5">$1</mark>', e($post->title)) !!}
                    @else
                        {{ $post->title }}
                    @endif
                </a>

                <p class="mt-2 text-gray-600 text-sm">
                    @php $excerpt = Str::limit(strip_tags($post->lead ?? $post->content), 180); @endphp
                    @if($search)
                        {!! preg_replace('/(' . preg_quote(e($search), '/') . ')/iu', '<mark class="bg-yellow-200 rounded px-0.5">$1</mark>', e($excerpt)) !!}
                    @else
                        {{ $excerpt }}
                    @endif
                </p>

                <div class="flex items-center gap-4 mt-4 text-xs text-gray-400">
                    <span>By <strong>{{ $post->author ?? 'Unknown' }}</strong></span>
                    <span>{{ $post->created_at->diffForHumans() }}</span>
                    <span>💬 {{ $post->comments_count }} comment(s)</span>
                    <span>❤️ {{ $post->likes }}</span>
                    <span>👁️ {{ $post->views ?? 0 }}</span>
                </div>
            </article>
        @empty
            <div class="text-center py-20 text-gray-400">
                <p class="text-lg">No posts found.</p>
                @if($search)
                    <a href="{{ route('posts.index') }}" class="text-indigo-500 underline mt-2 inline-block">
                        View all posts
                    </a>
                @endif
            </div>
        @endforelse

        @if($posts->hasPages())
            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        @endif

    </div>
</x-layout>