<x-layouts.admin>

    <div class="flex justify-between items center mb-4">
        <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}" wire:navigate>Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.categories.index') }}" wire:navigate>Categories</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="#">New</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    <form action="{{ route('admin.categories.store') }}" method="post" class="bg-red px-6 py-8 rounded-lg shadow space-y-4 text-black-500">
        @csrf

        <flux:input label="Category" name="name" description="This will be category displayed." value="{{ old('name') }}" />

        <div class="flex justify-end">
            <flux:button type="submit">Save</flux:button>
        </div>
    </form>

</x-layouts.admin>
