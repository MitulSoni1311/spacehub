@extends('layouts.app')

@section('title', 'Roles & permissions')

@section('content')
    <div class="sh-narrow-md">
        <header class="sh-page-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Admin</p>
                <h1 class="sh-page-title">Roles &amp; permissions</h1>
                <p class="sh-page-subtitle">
                    Admin users always have full access. Choose which screens <strong>Staff</strong> users may open.
                </p>
            </div>
        </header>

        <form
            method="POST"
            action="{{ route('admin.roles.update') }}"
            class="sh-card w-full space-y-6 p-4 sm:p-6 md:p-8"
        >
        @csrf
        @method('PUT')

        <div class="rounded-xl border border-indigo-100 bg-indigo-50/60 p-4 text-sm text-indigo-950">
            <p class="font-semibold">Staff role</p>
            <p class="mt-1 text-indigo-900/90">Unchecked items return a forbidden response and are hidden from navigation.</p>
        </div>

        <fieldset class="space-y-4">
            <legend class="sr-only">Staff permissions</legend>
            @foreach ($permissions as $permission)
                <label class="flex cursor-pointer gap-3 rounded-xl border border-slate-200 bg-slate-50/40 p-4 transition hover:border-indigo-200 hover:bg-white">
                    <input
                        type="checkbox"
                        name="permissions[]"
                        value="{{ $permission->value }}"
                        class="mt-1 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                        @checked(in_array($permission->value, $assigned, true))
                    />
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-slate-900">{{ $permission->label() }}</span>
                        <span class="mt-0.5 block text-xs text-slate-600">{{ $permission->description() }}</span>
                        <span class="mt-1 inline-block font-mono text-[10px] text-slate-400">{{ $permission->value }}</span>
                    </span>
                </label>
            @endforeach
        </fieldset>

        <div class="flex flex-col gap-3 sm:flex-row">
            <button type="submit" class="sh-btn-primary">Save staff permissions</button>
            <a href="{{ route('dashboard') }}" class="sh-btn-secondary text-center">Back to dashboard</a>
        </div>
        </form>
    </div>
@endsection