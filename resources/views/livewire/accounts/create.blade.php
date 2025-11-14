<?php

use function Livewire\Volt\{state};
use Illuminate\Support\Facades\Auth;
use App\Models\Account;
use App\Models\AccountType;

state([
    'name' => '',
    'account_type_id' => null,
    'user' => Auth::user(),

    // Load account types (id => name)
    'accountTypes' => fn() => AccountType::pluck('name', 'id'),

    // Load only logged-in user's accounts
    'accounts' => fn() => Account::with('accountType')->where('user_id', Auth::id())->latest()->get(),
]);

$createAccount = function () {
    $this->validate([
        'name' => ['required', 'string', 'max:255'],
        'account_type_id' => ['required', 'integer', 'exists:account_types,id'],
    ]);

    Account::create([
        'name' => $this->name,
        'user_id' => $this->user->id,
        'account_type_id' => $this->account_type_id,
    ]);

    // Reset input fields
    $this->reset(['name', 'account_type_id']);

    // Refresh accounts list
    $this->accounts = Account::with('accountType')->where('user_id', Auth::id())->latest()->get();

    session()->flash('success', 'Account created successfully!');
};
?>

<div class="flex w-full justify-center px-6 py-10">
    <div class="w-full max-w-xl">

        {{-- CREATE FORM --}}
        <form wire:submit.prevent="createAccount" class="rounded-2xl border bg-white p-8 shadow-lg">

            <h1 class="mb-6 text-2xl font-semibold text-gray-800">Create Account</h1>

            @if (session('success'))
                <p class="mb-4 text-sm text-green-600">{{ session('success') }}</p>
            @endif

            {{-- Account Name --}}
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Account Name</label>
                <input type="text" wire:model="name" id="name" placeholder="Enter account name"
                    class="mt-1 block w-full rounded-lg border border-gray-300 p-2 focus:border-blue-500 focus:ring-blue-500">
                @error('name')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Account Type --}}
            <div class="mb-6">
                <label for="account_type_id" class="block text-sm font-medium text-gray-700">Account Type</label>
                <select wire:model="account_type_id" id="account_type_id"
                    class="mt-1 block w-full rounded-lg border border-gray-300 p-2 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Select --</option>
                    @foreach ($accountTypes as $id => $typeName)
                        <option value="{{ $id }}">{{ $typeName }}</option>
                    @endforeach
                </select>
                @error('account_type_id')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <button type="submit"
                class="w-full rounded-lg bg-blue-600 py-2 font-semibold text-white transition hover:bg-blue-700 active:scale-95">
                Create Account
            </button>
        </form>

        {{-- LIST ACCOUNTS --}}
        <div class="mt-8 rounded-2xl border bg-white p-6 shadow-md">
            <h2 class="mb-4 text-xl font-semibold text-gray-800">Your Accounts</h2>

            @forelse ($accounts as $account)
                <div class="mb-3 flex justify-between border-b pb-2">
                    <div>
                        <p class="font-medium text-gray-800">{{ $account->name }}</p>
                        <p class="text-sm text-gray-500">
                            Type: <span class="font-medium text-blue-600">{{ $account->accountType?->name }}</span>
                        </p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500">No accounts created yet.</p>
            @endforelse
        </div>

    </div>
</div>

<?php
