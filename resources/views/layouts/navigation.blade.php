<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-6">
                <a href="{{ route('menu.index') }}" class="font-bold text-lg text-gray-800">
                    {{ config('app.name', 'Sistem Pemesanan') }}
                </a>

                <div class="hidden sm:flex items-center gap-4 text-sm">
                    <a href="{{ route('menu.index') }}" class="text-gray-700 hover:text-blue-600">Menu</a>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-blue-600">Dashboard Admin</a>
                        @elseif(auth()->user()->role === 'kurir')
                            <a href="{{ route('kurir.index') }}" class="text-gray-700 hover:text-blue-600">Tugas Kurir</a>
                        @else
                            <a href="{{ route('pesanan.keranjang') }}" class="text-gray-700 hover:text-blue-600">Keranjang</a>
                            <a href="{{ route('pesanan.riwayat') }}" class="text-gray-700 hover:text-blue-600">Riwayat Pesanan</a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                @auth
                    <span class="text-sm font-medium text-gray-700">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:underline">
                            Log Out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-blue-600">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-sm bg-blue-600 text-white px-3 py-1.5 rounded hover:bg-blue-700">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</nav>