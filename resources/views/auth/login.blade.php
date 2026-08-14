<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Login - PEPSC Ticketing
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="min-h-screen bg-background">

    <div class="flex min-h-screen items-center justify-center p-5">

        <div class="w-full max-w-md">

            <!-- Logo -->

            <div class="mb-8 text-center">

                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-primary text-xl font-black text-white shadow-soft">
                    P
                </div>

                <h1 class="text-2xl font-black text-slate-900">
                    PEPSC Ticketing
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Sistem Tiketing On-Site
                </p>

            </div>


            <!-- Login Card -->

            <div class="rounded-3xl bg-white p-6 shadow-soft sm:p-8">

                <div class="mb-6">

                    <h2 class="text-xl font-bold text-slate-900">
                        Selamat Datang
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Login untuk mengelola transaksi tiket.
                    </p>

                </div>


                @if(session('success'))

                    <div class="mb-5 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>

                @endif


                @if($errors->any())

                    <div class="mb-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">

                        {{ $errors->first() }}

                    </div>

                @endif


                <form
                    method="POST"
                    action="{{ route('login.authenticate') }}"
                    class="space-y-5"
                >

                    @csrf


                    <!-- Email -->

                    <div>

                        <label
                            for="email"
                            class="mb-2 block text-sm font-semibold text-slate-700"
                        >
                            Email
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            class="form-input"
                            placeholder="admin@pepsc.test"
                        >

                    </div>


                    <!-- Password -->

                    <div>

                        <label
                            for="password"
                            class="mb-2 block text-sm font-semibold text-slate-700"
                        >
                            Password
                        </label>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="form-input"
                            placeholder="••••••••"
                        >

                    </div>


                    <!-- Submit -->

                    <button
                        type="submit"
                        class="btn-primary w-full"
                    >
                        Login
                    </button>

                </form>

            </div>

            <p class="mt-6 text-center text-xs text-slate-400">
                PEPSC • Lomba Pencak Silat Jawa Barat
            </p>

        </div>

    </div>

</body>

</html>