<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        @yield('title', 'PEPSC Ticketing')
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="min-h-screen bg-background">

    <div class="min-h-screen">

        <!-- Overlay -->

        <div
            id="sidebar-overlay"
            class="fixed inset-0 z-40 hidden bg-slate-900/50 lg:hidden"
        ></div>


        <!-- Sidebar -->

        <aside
            id="sidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-primary text-white shadow-xl transition-transform duration-300 lg:translate-x-0"
        >

            <!-- Logo -->

            <div class="flex h-20 items-center justify-between border-b border-white/10 px-5">

                <div>

                    <div class="text-xl font-black tracking-tight">
                        PEPSC
                    </div>

                    <div class="text-xs text-white/70">
                        Ticketing System
                    </div>

                </div>

                <button
                    id="sidebar-close"
                    type="button"
                    class="rounded-lg p-2 hover:bg-white/10 lg:hidden"
                >
                    ✕
                </button>

            </div>


            <!-- Navigation -->

            <nav class="flex-1 space-y-2 p-4">

                <a
                    href="{{ route('tickets.create') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition hover:bg-white/10"
                >
                    <span>🎟️</span>

                    <span>
                        Form Pembelian
                    </span>
                </a>


                <a
                    href="{{ route('tickets.dashboard') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition hover:bg-white/10"
                >
                    <span>📊</span>

                    <span>
                        Dashboard
                    </span>
                </a>

            </nav>


            <!-- User -->

            <div class="border-t border-white/10 p-4">

                <div class="mb-3">

                    <div class="truncate text-sm font-semibold">
                        {{ auth()->user()->name }}
                    </div>

                    <div class="text-xs capitalize text-white/60">
                        {{ auth()->user()->role }}
                    </div>

                </div>


                <form
                    method="POST"
                    action="{{ route('logout') }}"
                >

                    @csrf

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-white/10 px-4 py-3 text-sm font-semibold transition hover:bg-white/20"
                    >
                        Logout
                    </button>

                </form>

            </div>

        </aside>


        <!-- Main -->

        <div class="min-h-screen lg:pl-72">

            <!-- Mobile Header -->

            <header
                class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white/95 px-4 shadow-sm backdrop-blur lg:hidden"
            >

                <button
                    id="sidebar-open"
                    type="button"
                    class="rounded-xl bg-primary px-3 py-2 text-white"
                >
                    ☰
                </button>

                <div class="text-sm font-black text-primary">
                    PEPSC TICKETING
                </div>

                <div class="w-10"></div>

            </header>


            <main class="p-4 sm:p-6 lg:p-8">

                @if(session('success'))

                    <div
                        data-alert
                        class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700 transition-opacity duration-300"
                    >
                        {{ session('success') }}
                    </div>

                @endif


                @if($errors->any())

                    <div
                        data-alert
                        class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
                    >

                        <ul class="list-disc space-y-1 pl-5">

                            @foreach($errors->all() as $error)

                                <li>
                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                @yield('content')

            </main>

        </div>

    </div>

</body>

</html>