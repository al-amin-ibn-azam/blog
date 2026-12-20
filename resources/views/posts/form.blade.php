<x-blog-layout>
    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">{{ $post->exists ? 'Edit post' : 'New post' }}</h1>
    <form method="POST" action="{{ $post->exists ? route('posts.update', $post) : route('posts.store') }}" class="space-y-5 rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
        @csrf
        @if ($post->exists) @method('PUT') @endif
        <div>
            <label for="title" class="block text-sm font-medium text-slate-700">Title</label>
            <input id="title" name="title" value="{{ old('title', $post->title) }}" required maxlength="255" class="mt-1 block w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="body" class="block text-sm font-medium text-slate-700">Body</label>
            <textarea id="body" name="body" rows="12" required class="mt-1 block w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('body', $post->body) }}</textarea>
            @error('body') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="flex justify-end gap-3">
            <a href="{{ $post->exists ? route('posts.show', $post) : route('posts.index') }}" class="rounded-lg px-4 py-2 text-slate-600 hover:bg-slate-100">Cancel</a>
            <button class="rounded-lg bg-indigo-600 px-5 py-2 font-medium text-white hover:bg-indigo-700">{{ $post->exists ? 'Save changes' : 'Publish' }}</button>
        </div>
    </form>
</x-blog-layout>
