<x-layouts.admin>

    <div class="flex justify-between items center mb-4">
        <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}" wire:navigate>Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.categories.index') }}" wire:navigate>Categories</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="#">Edit</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    <form action="{{ route('admin.categories.update', $category) }}" method="post" class="bg-red px-6 py-8 rounded-lg shadow space-y-4 text-black-500">
        @csrf
        @method('PUT')

        <flux:input label="Category" name="name" description="This will be category displayed." value="{{ old('name', $category->name) }}" />

        <div class="flex justify-end">
            <flux:button type="submit">Save</flux:button>
        </div>
    </form>

</x-layouts.admin>
