<x-layouts.admin>

    <div class="flex justify-between items center mb-4">
        <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}" wire:navigate>Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.posts.index') }}" wire:navigate>Posts</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="#">Edit</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    <form action="{{ route('admin.posts.update', $post) }}" method="post" class="bg-red px-6 py-8 rounded-lg shadow space-y-4 text-black-500">
        @csrf
        @method('PUT')

        <flux:input label="Title" name="title" description="This will be a title post displayed." value="{{ old('title', $post->title) }}" />
        <flux:input label="Slug" name="slug" description="This will be a slug post displayed." value="{{ old('slug', $post->slug) }}" />

        <flux:select label="Category" name="category_id" placeholder="Choose category...">
            @foreach ($categories as $category)
                <flux:select.option value="{{ $category->id }}" :selected="$category->id == old('category_id', $post->category_id)">{{ $category->name }}</flux:select.option>
            @endforeach
        </flux:select>

        <div class="flex justify-end">
            <flux:button type="submit">Save</flux:button>
        </div>
    </form>

</x-layouts.admin>
