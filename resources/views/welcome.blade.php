<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>pos toko maju bersama</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 font-sans text-gray-900 antialiased">
        <div class="min-h-screen">
            <div class="mx-auto flex min-h-screen max-w-7xl items-center px-6 py-12">
                <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                    <div>
                        <div class="mb-6 flex items-center gap-3">
                            <x-application-logo class="h-12 w-12 fill-current text-gray-800" />
                            <div>
                                <p class="text-sm uppercase tracking-[0.2em] text-gray-500">aplikasi kasir pos</p>
                                <h1 class="text-3xl font-bold text-gray-900">Toko Maju Bersama</h1>
                            </div>
                        
                            @auth
                                <a href="{{ route('dashboard') }}" class="rounded-md bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-800">
                                    Masuk Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-md bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-800">
                                    Login
                                </a>
                                @if (! \App\Models\User::query()->exists())
                                    <a href="{{ route('register') }}" class="rounded-md border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-white">
                                        Registrasi Admin
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white p-8 shadow-lg">
                        <h2 class="text-xl font-semibold text-gray-900">Fitur Utama</h2>
                        <ul class="mt-6 space-y-4 text-sm text-gray-600">
                            <li>Untuk mempermudah sistem berbayar pada kasir Toko Maju Bersama</li>
                            <li>kelola produk damn kategori dengan pencarian cepat.</li>
                            <li>kelola transaksi penjualan dan detail item pada satu form.</li>
                            <li>ringkasan dashboard untuk stok,transaksi dan pendapatan.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
