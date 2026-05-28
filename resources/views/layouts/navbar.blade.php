<nav x-data="{ mobileMenuOpen: false }" class="bg-white shadow-md fixed w-full top-0 z-50">
    <div class="container mx-auto px-4 py-3">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex items-center space-x-2">
                <i class="fas fa-ring text-pink-500 text-2xl"></i>
                <span class="font-bold text-xl text-gray-800">Farisa <span class="text-pink-500">WO</span></span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8">
                <a href="{{ url('/') }}" class="text-gray-700 hover:text-pink-500 transition duration-300 {{ request()->is('/') ? 'text-pink-500 border-b-2 border-pink-500' : '' }}">Beranda</a>
                <a href="{{ url('/packages') }}" class="text-gray-700 hover:text-pink-500 transition duration-300 {{ request()->is('packages*') ? 'text-pink-500 border-b-2 border-pink-500' : '' }}">Paket Wedding</a>
                <a href="{{ url('/gallery') }}" class="text-gray-700 hover:text-pink-500 transition duration-300 {{ request()->is('gallery*') ? 'text-pink-500 border-b-2 border-pink-500' : '' }}">Galeri</a>
                <a href="{{ url('/about') }}" class="text-gray-700 hover:text-pink-500 transition duration-300 {{ request()->is('about*') ? 'text-pink-500 border-b-2 border-pink-500' : '' }}">Tentang Kami</a>
                <a href="{{ url('/contact') }}" class="text-gray-700 hover:text-pink-500 transition duration-300 {{ request()->is('contact*') ? 'text-pink-500 border-b-2 border-pink-500' : '' }}">Kontak</a>
                <a href="{{ url('/tracking') }}" class="text-gray-700 hover:text-pink-500 transition duration-300 {{ request()->is('tracking*') ? 'text-pink-500 border-b-2 border-pink-500' : '' }}">Cek Pesanan</a>
            </div>

            <!-- Desktop Buttons -->
            <div class="hidden md:flex space-x-3">
                <a href="{{ url('/order') }}" class="bg-green-500 text-white px-5 py-2 rounded-full hover:bg-green-600 transition duration-300">
                    <i class="fas fa-shopping-cart mr-2"></i>Pesan Sekarang
                </a>
                <a href="{{ url('/contact') }}" class="bg-pink-500 text-white px-5 py-2 rounded-full hover:bg-pink-600 transition duration-300">
                    <i class="fas fa-phone-alt mr-2"></i>Hubungi Kami
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-700 focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-transition.duration.300ms class="md:hidden mt-4 pb-4 space-y-3">
            <a href="{{ url('/') }}" class="block text-gray-700 hover:text-pink-500 transition py-2 {{ request()->is('/') ? 'text-pink-500' : '' }}">Beranda</a>
            <a href="{{ url('/packages') }}" class="block text-gray-700 hover:text-pink-500 transition py-2 {{ request()->is('packages*') ? 'text-pink-500' : '' }}">Paket Wedding</a>
            <a href="{{ url('/gallery') }}" class="block text-gray-700 hover:text-pink-500 transition py-2 {{ request()->is('gallery*') ? 'text-pink-500' : '' }}">Galeri</a>
            <a href="{{ url('/about') }}" class="block text-gray-700 hover:text-pink-500 transition py-2 {{ request()->is('about*') ? 'text-pink-500' : '' }}">Tentang Kami</a>
            <a href="{{ url('/contact') }}" class="block text-gray-700 hover:text-pink-500 transition py-2 {{ request()->is('contact*') ? 'text-pink-500' : '' }}">Kontak</a>
            <a href="{{ url('/tracking') }}" class="block text-gray-700 hover:text-pink-500 transition py-2 {{ request()->is('tracking*') ? 'text-pink-500' : '' }}">Cek Pesanan</a>
            <a href="{{ url('/order') }}" class="block bg-green-500 text-white px-5 py-2 rounded-full text-center hover:bg-green-600 transition">
                <i class="fas fa-shopping-cart mr-2"></i>Pesan Sekarang
            </a>
            <a href="{{ url('/contact') }}" class="block bg-pink-500 text-white px-5 py-2 rounded-full text-center hover:bg-pink-600 transition">
                <i class="fas fa-phone-alt mr-2"></i>Hubungi Kami
            </a>
        </div>
    </div>
</nav>