@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
    <div class="flex min-h-[100dvh] w-full flex-col md:flex-row">
        <aside class="sh-login-brand relative flex min-h-[12rem] flex-col justify-between overflow-hidden px-6 py-8 sm:px-10 md:min-h-0 md:w-[42%] md:px-10 md:py-10 lg:w-[44%] lg:px-14 lg:py-14">
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-16 h-80 w-80 rounded-full bg-indigo-300/20 blur-3xl"></div>

            <div class="relative">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-white">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/20 backdrop-blur-sm">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15v18h-15V3zm4.5 0v18m6-18v18" />
                        </svg>
                    </span>
                    <span class="text-lg font-semibold tracking-tight">SpaceHub</span>
                </a>
            </div>

            <div class="relative mt-8 max-w-md md:mt-10 lg:mt-0">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-200">Reception desk</p>
                <h1 class="mt-4 text-3xl font-semibold leading-tight tracking-tight text-white sm:text-4xl">
                    Book rooms with confidence
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-indigo-100/90">
                    Secure access for co-working staff. Manage same-day bookings, availability, and day view from one place.
                </p>

                <ul class="mt-6 hidden space-y-3 text-sm text-indigo-100 sm:mt-8 md:block">
                    <li class="flex items-center gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 ring-1 ring-white/10">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        </span>
                        Overlap-safe booking rules built in
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 ring-1 ring-white/10">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        </span>
                        Staff &amp; admin roles
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 ring-1 ring-white/10">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        </span>
                        Operating hours 08:00–20:00
                    </li>
                </ul>
            </div>

            <p class="relative mt-10 hidden text-xs text-indigo-200/80 lg:block">
                &copy; {{ date('Y') }} SpaceHub · Internal prototype
            </p>
        </aside>

        <section class="flex flex-1 items-center justify-center bg-slate-50 px-4 py-8 sm:px-8 md:py-10 lg:px-12">
            <div
                class="w-full max-w-[420px]"
                x-data="{
                    email: @js(old('email', '')),
                    fillStaff() { this.email = 'staff@spacehub.test'; },
                    fillAdmin() { this.email = 'admin@spacehub.test'; },
                }"
            >
                <div class="lg:hidden">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">SpaceHub</p>
                    <h2 class="mt-1 text-2xl font-semibold text-slate-900">Sign in</h2>
                </div>

                <div class="sh-login-card mt-6 lg:mt-0">
                    <div class="hidden lg:block">
                        <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Welcome back</h2>
                        <p class="mt-1 text-sm text-slate-600">Sign in with your staff or admin account.</p>
                    </div>

                    <div class="mt-6 rounded-xl border border-indigo-100 bg-indigo-50/80 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-indigo-800">Demo accounts</p>
                        <p class="mt-1 text-xs text-indigo-900/80">Password for both: <span class="font-mono font-semibold">password</span></p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <button
                                type="button"
                                class="sh-login-demo-chip"
                                @click="fillStaff()"
                            >
                                Staff
                                <span class="font-mono text-[11px] text-slate-500">staff@spacehub.test</span>
                            </button>
                            <button
                                type="button"
                                class="sh-login-demo-chip"
                                @click="fillAdmin()"
                            >
                                Admin
                                <span class="font-mono text-[11px] text-slate-500">admin@spacehub.test</span>
                            </button>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                        @csrf

                        <div class="space-y-1.5">
                            <label for="email" class="block text-sm font-medium text-slate-800">
                                Email <span class="text-red-600" aria-hidden="true">*</span>
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                    </svg>
                                </span>
                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    required
                                    autocomplete="username"
                                    x-model="email"
                                    @class([
                                        'block w-full rounded-xl border bg-white py-2.5 pl-10 pr-3 text-sm shadow-sm transition focus:outline-none focus:ring-2',
                                        'border-red-400 focus:border-red-500 focus:ring-red-100' => $errors->has('email'),
                                        'border-slate-200 focus:border-indigo-500 focus:ring-indigo-100' => ! $errors->has('email'),
                                    ])
                                />
                            </div>
                            @if ($errors->has('email'))
                                <p class="text-sm font-medium text-red-600">{{ $errors->first('email') }}</p>
                            @endif
                        </div>

                        <div class="space-y-1.5">
                            <label for="password" class="block text-sm font-medium text-slate-800">
                                Password <span class="text-red-600" aria-hidden="true">*</span>
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </span>
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    required
                                    autocomplete="current-password"
                                    class="block w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-3 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                                />
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <label class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-700">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                    @checked(old('remember'))
                                />
                                Remember me
                            </label>
                        </div>

                        <button type="submit" class="sh-btn-primary w-full !py-3 text-base shadow-md shadow-indigo-600/20">
                            Sign in
                        </button>
                    </form>
                </div>

                <p class="mt-6 text-center text-xs text-slate-500 lg:hidden">
                    Demo password: <span class="font-mono font-medium text-slate-700">password</span>
                </p>
            </div>
        </section>
    </div>
@endsection