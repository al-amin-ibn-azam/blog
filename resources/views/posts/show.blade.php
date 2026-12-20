<x-blog-layout>
    <a href="{{ route('posts.index') }}" class="text-sm text-slate-500 hover:text-indigo-600">&larr; All posts</a>
    <article class="mt-4 rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="break-words text-3xl font-bold tracking-tight text-slate-900">{{ $post->title }}</h1>
        <p class="mt-2 text-sm text-slate-500">{{ $post->user->name }} &middot; {{ $post->created_at->toFormattedDateString() }}</p>
        <div class="mt-6 whitespace-pre-line break-words border-t border-slate-100 pt-6 leading-relaxed text-slate-700">{{ $post->body }}</div>
    </article>
    @can('update', $post)
        <div class="mt-4 flex justify-end gap-3 text-sm">
            <a href="{{ route('posts.edit', $post) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 font-medium hover:bg-slate-100">Edit</a>
            <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                @csrf @method('DELETE')
                <button class="rounded-lg border border-red-200 bg-white px-4 py-2 font-medium text-red-600 hover:bg-red-50">Delete</button>
            </form>
        </div>
    @endcan
</x-blog-layout>
