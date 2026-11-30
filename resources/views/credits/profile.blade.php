@extends('layouts.credit')

@section('title', 'My Profile')

@section('content')

<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            My Profile
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            View your admin account information.
        </p>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">

        <div class="flex flex-col items-center gap-4 border-b border-slate-200 pb-6 sm:flex-row">

            <div class="flex h-20 w-20 items-center justify-center rounded-full bg-blue-600 text-3xl font-bold text-white">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="text-center sm:text-left">
                <h2 class="text-xl font-bold text-slate-800">
                    {{ auth()->user()->name }}
                </h2>

                <p class="text-sm text-slate-500">
                    Administrator Account
                </p>
            </div>

        </div>

        <div class="mt-6 space-y-5">

            <div>
                <label class="text-sm font-semibold text-slate-500">
                    Full Name
                </label>
                <p class="mt-1 text-base text-slate-800">
                    {{ auth()->user()->name }}
                </p>
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-500">
                    Email Address
                </label>
                <p class="mt-1 text-base text-slate-800">
                    {{ auth()->user()->email }}
                </p>
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-500">
                    Account Created
                </label>
                <p class="mt-1 text-base text-slate-800">
                    {{ auth()->user()->created_at?->format('d M Y') ?? 'N/A' }}
                </p>
            </div>

        </div>

        <div class="mt-8 border-t border-slate-200 pt-5">

            <a href="{{ route('credits.index') }}"
               class="inline-flex items-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                Back to Dashboard
            </a>

        </div>

    </div>

</div>

@endsection