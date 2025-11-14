<?php

use function Livewire\Volt\{state};
use Illuminate\Support\Facades\Auth;
use App\Models\AccountType;

state([
    'name' => '',
    'accountTypes' => fn() => AccountType::orderBy('id', 'desc')->get(),
]);

$createAccountType = function () {
    $this->validate([
        'name' => ['required', 'string', 'max:255', 'unique:account_types,name'],
    ]);

    AccountType::create([
        'name' => $this->name,
    ]);

    $this->reset('name');

    // Refresh list
    $this->accountTypes = AccountType::orderBy('id', 'desc')->get();

    session()->flash('success', 'Account Type created successfully!');
};
?>

<div class="flex w-full justify-center px-4 py-10">
    <form wire:submit.prevent="createAccountType" class="w-full max-w-xl rounded-2xl border bg-white p-8 shadow-lg">

        <h1 class="mb-6 text-3xl font-semibold text-gray-800">Create Account Type</h1>

        {{-- Success Message --}}
        @if (session('success'))
            <p class="mb-4 text-sm font-medium text-green-600">
                {{ session('success') }}
            </p>
        @endif

        {{-- Account Type Name --}}
        <div class="mb-5">
            <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Name</label>
            <input type="text" wire:model="name" id="name" placeholder="e.g. Savings, Wallet, Credit Card"
                class="mt-1 block w-full rounded-xl border border-gray-300 p-3 shadow-sm focus:border-blue-500 focus:ring-blue-500" />

            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full rounded-xl bg-blue-600 py-3 font-semibold text-white shadow-md transition hover:bg-blue-700 active:scale-95">
            Create Account Type
        </button>

        {{-- Account Types List --}}
        <div class="mt-8">
            <h2 class="mb-3 text-xl font-semibold text-gray-800">Existing Account Types</h2>

            <div class="rounded-xl border bg-gray-50 shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b bg-gray-100 text-gray-600">
                            <th class="p-3 font-medium">ID</th>
                            <th class="p-3 font-medium">Name</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($accountTypes as $type)
                            <tr class="border-b transition hover:bg-gray-100">
                                <td class="p-3">{{ $type->id }}</td>
                                <td class="p-3">
                                    <span class="rounded-lg bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                                        {{ $type->name }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="p-3 text-center text-sm text-gray-500">
                                    No account types found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </form>
</div>
