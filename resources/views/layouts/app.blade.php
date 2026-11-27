<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'SpaceHub') — {{ config('app.name', 'SpaceHub') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-gradient-to-b from-slate-100 to-slate-50 text-slate-900 antialiased" x-data="{ mobileNav: false }" @keydown.escape.window="mobileNav = false">
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 shadow-sm backdrop-blur-md supports-[backdrop-filter]:bg-white/80">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="flex h-14 items-center justify-between gap-3 md:h-16">
                <a href="{{ route('dashboard') }}" class="shrink-0 text-lg font-semibold tracking-tight text-indigo-700">
                    SpaceHub
                </a>

                @php
                    $navItems = [
                        ['dashboard', 'Dashboard'],
                        ['rooms.index', 'Rooms'],
                        ['bookings.index', 'Day view'],
                        ['bookings.create', 'New booking'],
                        ['availability.index', 'Find rooms'],
                        ['utilization.index', 'Utilization'],
                        ['admin.roles.edit', 'Roles & permissions'],
                    ];
                @endphp

                <nav class="hidden min-w-0 flex-1 justify-center lg:flex" aria-label="Main">
                    <div class="flex max-w-full items-center gap-0.5 overflow-x-auto px-2 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                        @foreach ($navItems as [$route, $label])
                            @if (auth()->user()?->canAccessRoute($route))
                                <a
                                    href="{{ route($route) }}"
                                    @class([
                                        'flex min-h-10 shrink-0 items-center whitespace-nowrap rounded-lg px-2.5 py-2 text-sm font-medium transition xl:px-3',
                                        'bg-indigo-50 text-indigo-800' => request()->routeIs($route),
                                        'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! request()->routeIs($route),
                                    ])
                                >
                                    {{ $label }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </nav>

                <div class="flex shrink-0 items-center gap-2">
                    @auth
                        <div class="hidden max-w-[9rem] truncate text-right text-xs leading-tight text-slate-600 md:block xl:max-w-none">
                            <p class="truncate font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                            <p>{{ auth()->user()->role->label() }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                            @csrf
                            <button type="submit" class="sh-btn-secondary !px-3 !py-2 text-sm">
                                Log out
                            </button>
                        </form>
                    @endauth

                    <button
                        type="button"
                        class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 lg:hidden"
                        @click="mobileNav = ! mobileNav"
                        :aria-expanded="mobileNav"
                        aria-controls="mobile-main-nav"
                        aria-label="Toggle navigation menu"
                    >
                        <span x-show="! mobileNav">Menu</span>
                        <span x-show="mobileNav" x-cloak>Close</span>
                    </button>
                </div>
            </div>
        </div>

        <nav
            id="mobile-main-nav"
            x-show="mobileNav"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            x-cloak
            class="border-t border-slate-200 bg-white lg:hidden"
            @click.outside="mobileNav = false"
        >
            @auth
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3 md:hidden">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ auth()->user()->role->label() }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="sh-btn-secondary text-sm">Log out</button>
                    </form>
                </div>
            @endauth

            <div class="grid gap-1 px-3 py-3 sm:grid-cols-2 md:grid-cols-3">
                @foreach ($navItems as [$route, $label])
                    @if (auth()->user()?->canAccessRoute($route))
                        <a
                            href="{{ route($route) }}"
                            @click="mobileNav = false"
                            @class([
                                'flex min-h-11 items-center rounded-lg px-3 py-2.5 text-sm font-medium transition',
                                'bg-indigo-50 text-indigo-800' => request()->routeIs($route),
                                'text-slate-700 hover:bg-slate-100' => ! request()->routeIs($route),
                            ])
                        >
                            {{ $label }}
                        </a>
                    @endif
                @endforeach
            </div>
        </nav>
    </header>

    <x-toast-stack />

    <main class="sh-main">
        @yield('content')
    </main>
</body>
</html>