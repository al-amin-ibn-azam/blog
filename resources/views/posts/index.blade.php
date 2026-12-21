<x-blog-layout>
    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">Latest posts Update v1</h1>
    <div class="space-y-4">
        @forelse ($posts as $post)
            <article class="relative rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-indigo-300 hover:shadow-md">
                <div class="mb-3 flex items-center gap-3 text-sm text-slate-500">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 font-semibold text-indigo-700">{{ Str::upper(Str::substr($post->user->name, 0, 1)) }}</span>
                    <span class="font-medium text-slate-700">{{ $post->user->name }}</span>
                    <span>{{ $post->created_at->diffForHumans() }}</span>
                </div>
                <h2 class="break-words text-xl font-semibold text-slate-900">
                    <a href="{{ route('posts.show', $post) }}" class="after:absolute after:inset-0">{{ $post->title }}</a>
                </h2>
                <p class="mt-2 break-words leading-relaxed text-slate-600">{{ Str::limit($post->body, 180) }}</p>
            </article>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <p class="text-slate-500">No posts yet.</p>
                <a href="{{ route('posts.create') }}" class="mt-3 inline-block font-medium text-indigo-600 hover:underline">Write the first one</a>
            </div>
        @endforelse
    </div>
    <div class="mt-8">{{ $posts->links() }}</div>
</x-blog-layout>
