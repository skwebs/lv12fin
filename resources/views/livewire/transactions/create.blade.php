<?php

use function Livewire\Volt\{state};
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Transaction;

state([
    'amount' => '',
    'from_account_id' => '',
    'to_account_id' => '',
    'date' => '',
    'time' => '',
    'category_id' => '',
    'description' => '',
    'categories' => fn() => Category::all(),
    'accounts' => fn() => Auth::user()->accounts,
    'transactions' => fn() => Transaction::with('category', 'debitedAccount', 'creditedAccount')->get(),
]);

$submitTransaction = function () {
    $this->validate(
        [
            'amount' => ['required', 'numeric', 'min:1'],
            'from_account_id' => ['required', 'integer'],
            'to_account_id' => ['required', 'integer', 'different:from_account_id'],
            'date' => ['required', 'date'],
            'time' => ['required'],
            'category_id' => ['required', 'integer'],
            'description' => ['nullable', 'string', 'max:255'],
        ],
        [
            'to_account_id.different' => 'Debit From Account and Credit To Account must not be the same.',
        ],
    );

    Transaction::create([
        'user_id' => Auth::id(),
        'amount' => $this->amount,
        'debited_account_id' => $this->from_account_id,
        'credited_account_id' => $this->to_account_id,
        'date' => $this->date,
        'time' => $this->time,
        'category_id' => $this->category_id,
        'description' => $this->description,
    ]);

    // Reset fields
    $this->reset(['amount', 'from_account_id', 'to_account_id', 'date', 'time', 'category_id', 'description']);

    // Refresh list
    $this->transactions = Transaction::latest()->get();

    session()->flash('success', 'Transaction created successfully!');
};

?>


<div class="flex flex-col items-center justify-center p-6">

    <div class="w-full max-w-2xl rounded-2xl border bg-white p-6 shadow-lg">

        <h2 class="mb-4 text-2xl font-bold text-gray-800">Create Transaction</h2>

        {{-- Success Message --}}
        @if (session('success'))
            <p class="mb-4 text-sm font-medium text-green-600">
                {{ session('success') }}
            </p>
        @endif

        <form wire:submit.prevent="submitTransaction">

            {{-- Amount --}}
            <div class="mb-3">
                <label for="amount" class="text-sm font-medium text-gray-700">Amount</label>
                <input wire:model="amount" type="number" id="amount"
                    class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                @error('amount')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">

                {{-- From Account --}}
                <div class="w-full">
                    <label class="text-sm font-medium text-gray-700">Debit From Account</label>
                    <select wire:model="from_account_id" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                        <option value="">Select Account</option>
                        @foreach ($accounts as $acc)
                            <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                        @endforeach
                    </select>
                    @error('from_account_id')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- To Account --}}
                <div class="w-full">
                    <label class="text-sm font-medium text-gray-700">Credit To Account</label>
                    <select wire:model="to_account_id" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                        <option value="">Select Account</option>
                        @foreach ($accounts as $acc)
                            <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                        @endforeach
                    </select>
                    @error('to_account_id')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Date & Time --}}
            <div class="mt-3 flex gap-3">
                <div class="w-full">
                    <label class="text-sm font-medium text-gray-700">Date</label>
                    <input wire:model="date" type="date" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                    @error('date')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="w-full">
                    <label class="text-sm font-medium text-gray-700">Time</label>
                    <input wire:model="time" type="time" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                    @error('time')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Category --}}
            <div class="mt-3">
                <label class="text-sm font-medium text-gray-700">Category</label>
                <select wire:model="category_id" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                    <option value="">Select Category</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div class="mt-3">
                <label class="text-sm font-medium text-gray-700">Description</label>
                <textarea wire:model="description" rows="2" class="mt-1 w-full rounded-lg border border-gray-300 p-2"></textarea>
            </div>

            <button type="submit"
                class="mt-4 w-full rounded-lg bg-blue-600 py-2 font-semibold text-white transition hover:bg-blue-700 active:scale-95">
                Create Transaction
            </button>
        </form>

    </div>


    {{-- TRANSACTIONS LIST --}}
    <div class="mt-6 w-full max-w-2xl rounded-2xl border bg-white p-4 shadow">

        <h3 class="mb-3 text-xl font-semibold text-gray-800">Transactions</h3>

        @forelse ($transactions as $txn)
            <div class="flex justify-between border-b py-2 text-sm">
                <div>
                    <div class="text-xs text-gray-600"> {{ $txn->date }} {{ $txn->time }}</div>
                    <span class="bg-gray-300 px-2 py-[1px] text-xs text-gray-700">{{ $txn->category->name }}</span>
                    {{ $txn->description ?? 'No description' }}
                    <div><strong class="text-red-600">{{ $txn->debitedAccount->name }}</strong></div>
                </div>
                <div class="flex flex-col">
                    <strong>₹{{ $txn->amount }}</strong>
                    <strong class="text-green-600">{{ $txn->creditedAccount->name }}</strong>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-500">No transactions found.</p>
        @endforelse
    </div>

</div>
