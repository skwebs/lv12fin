<?php

use function Livewire\Volt\{state};
use App\Models\Category;

state([
    'name' => '',
    'description' => '',
    'search' => '',
    'categories' => fn() => Category::orderBy('id', 'desc')->get(),
]);

$createCategory = function () {
    $this->validate([
        'name' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string', 'max:255'],
    ]);

    Category::create([
        'name' => $this->name,
        'description' => $this->description,
    ]);

    $this->reset(['name', 'description']);

    // Refresh list
    $this->categories = Category::orderBy('id', 'desc')->get();
};

$updatedSearch = function () {
    $query = Category::query();

    if ($this->search !== '') {
        $query->where('name', 'like', "%{$this->search}%")->orWhere('description', 'like', "%{$this->search}%");
    }

    $this->categories = $query->orderBy('id', 'desc')->get();
};

?>
<div class="flex flex-col items-center justify-center px-4 py-8">

    {{-- FORM CARD --}}
    <form wire:submit.prevent="createCategory" class="w-full max-w-lg rounded-2xl border bg-white p-6 shadow-lg">

        <h2 class="mb-4 text-2xl font-semibold text-gray-800">Create Category</h2>

        {{-- Name --}}
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input wire:model="name" id="name" type="text"
                class="mt-1 w-full rounded-lg border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            @error('name')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Description --}}
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea wire:model="description" id="description" rows="2"
                class="mt-1 w-full rounded-lg border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
        </div>

        {{-- Submit --}}
        <button type="submit"
            class="w-full rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700 active:scale-95">
            Create Category
        </button>

        {{-- Success Message --}}
        @if (session()->has('success'))
            <p class="mt-3 text-center text-sm text-green-600">{{ session('success') }}</p>
        @endif
    </form>


    {{-- SEARCH --}}
    <div class="mt-6 w-full max-w-lg">
        <label for="search" class="block text-sm font-medium text-gray-700">Search Categories</label>
        <input wire:model.debounce.500ms="search" id="search" type="text"
            class="mt-1 w-full rounded-lg border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            placeholder="Search by name or description">
    </div>


    {{-- CATEGORIES LIST --}}
    <div class="mt-6 w-full max-w-lg rounded-2xl border bg-white p-4 shadow-md">

        <h2 class="mb-4 text-xl font-semibold text-gray-800">Category List</h2>

        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b bg-gray-50 text-gray-600">
                    <th class="p-3 font-medium">ID</th>
                    <th class="p-3 font-medium">Name</th>
                    <th class="p-3 font-medium">Description</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-b transition hover:bg-gray-50">
                        <td class="p-3 text-gray-800">{{ $category->id }}</td>
                        <td class="p-3">
                            <span class="rounded-md bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">
                                {{ $category->name }}
                            </span>
                        </td>
                        <td class="p-3 text-gray-700">{{ $category->description }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-4 text-center text-gray-500">
                            No categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>


{{-- <div class="flex flex-col items-center justify-center">
    <div class="">
        <form action="" wire:submit.prevent="createCategory" class="rounded-2xl border bg-gray-50 p-4 shadow-md">
            <div class="my-2">
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input wire:model="name" id="name" type="text"
                    class="mt-1 block w-full rounded-md border border-gray-300 p-2">
            </div>
            <div class="my-2 w-full">
                <label for="description" class="block">
                    <textarea wire:model="description" id="description" rows="2"
                        class="mt-1 block w-full rounded-md border border-gray-300 p-2"></textarea>
                </label>
            </div>

            <button type="submit" class="my-2 rounded-md bg-blue-500 px-4 py-2 text-white">Create Category</button>
        </form>

        <div class="my-2">
            <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
            <input wire:model="search" id="search" type="text"
                class="mt-1 block w-full rounded-md border border-gray-300 p-2">
        </div>

        <div class="my-2">
            <table class="w-full border border-gray-300">
                <thead>
                    <tr>
                        <th class="border border-gray-300 p-2">ID</th>
                        <th class="border border-gray-300 p-2">Name</th>
                        <th class="border border-gray-300 p-2">Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="border border-gray-300 p-2">{{ $category->id }}</td>
                            <td class="border border-gray-300 p-2">{{ $category->name }}</td>
                            <td class="border border-gray-300 p-2">{{ $category->description }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div> --}}
