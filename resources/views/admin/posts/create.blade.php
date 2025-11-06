<x-layouts.admin>

    <div class="flex justify-between items center mb-4">
        <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}" wire:navigate>Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.posts.index') }}" wire:navigate>Posts</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="#">New</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    <form action="{{ route('admin.posts.store') }}" method="post" class="bg-red px-6 py-8 rounded-lg shadow space-y-4 text-black-500">
        @csrf

        <flux:input label="Title" name="title" description="This will be post title displayed." value="{{ old('title') }}" oninput="string_to_slug(this.value, '#slug')" />
        <flux:input label="Slug" name="slug" id="slug" description="This will be post slug displayed." value="{{ old('slug') }}" />
        <flux:input label="Extract" name="extract" description="This will be post extract displayed." value="{{ old('extract') }}" />
        <flux:input label="Body" name="body" description="This will be post body displayed." value="{{ old('body') }}" />

        <flux:select label="Category" name="category_id" placeholder="Choose category...">
            @foreach ($categories as $category)
                <flux:select.option value="{{ $category->id }}">{{ $category->name }}</flux:select.option>
            @endforeach
        </flux:select>

        <div class="flex justify-end">
            <flux:button type="submit">Save</flux:button>
        </div>
    </form>

</x-layouts.admin>
