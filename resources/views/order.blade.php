@extends('layouts.app')

@section('title', 'Pesan Paket Wedding - Farisa Wedding Organizer')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-cover bg-center py-20" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=1600');">
        <div class="container mx-auto px-4 text-center text-white">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Pesan <span class="text-pink-400">Paket Wedding</span></h1>
            <div class="w-20 h-1 bg-pink-400 mx-auto mb-4"></div>
            <p class="text-lg max-w-2xl mx-auto">Isi form di bawah ini untuk memesan paket wedding impian Anda</p>
        </div>
    </section>

    <!-- Order Form Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <!-- Alert Success -->
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                    </div>
                @endif

                <!-- Alert Error -->
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
                    </div>
                @endif

                <!-- Package Info Card (jika ada package yang dipilih) -->
                @if(request()->has('package'))
                    @php
                        $selectedPackage = \App\Models\Package::where('code', request()->get('package'))->first();
                    @endphp
                    @if($selectedPackage)
                        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h3 class="font-bold text-xl text-gray-800">Paket: {{ $selectedPackage->name }}</h3>
                                    <p class="text-pink-500 font-semibold">Rp {{ number_format($selectedPackage->price, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ url('/packages') }}" class="text-pink-500 hover:underline">Ganti Paket</a>
                            </div>
                        </div>
                    @endif
                @endif

                <!-- Order Form -->
                <form action="{{ route('order.submit') }}" method="POST" class="bg-white rounded-xl shadow-lg p-8">
                    @csrf
                    
                    <!-- Package Code (Hidden) -->
                    <input type="hidden" name="package_code" value="{{ request()->get('package', '') }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nama Lengkap -->
                        <div class="col-span-2 md:col-span-1">
                            <label for="customer_name" class="block text-gray-700 font-semibold mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" 
                                class="w-full px-4 py-3 border  rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent @error('customer_name') border-red-500 @enderror"
                                placeholder="Masukkan nama lengkap Anda" required>
                            @error('customer_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="col-span-2 md:col-span-1">
                            <label for="customer_email" class="block text-gray-700 font-semibold mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email') }}" 
                                class="w-full px-4 py-3 border  rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent @error('customer_email') border-red-500 @enderror"
                                placeholder="Masukkan email Anda" required>
                            @error('customer_email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nomor Telepon -->
                        <div class="col-span-2 md:col-span-1">
                            <label for="customer_phone" class="block text-gray-700 font-semibold mb-2">Nomor Telepon/WA <span class="text-red-500">*</span></label>
                            <input type="tel" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" 
                                class="w-full px-4 py-3 border  rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent @error('customer_phone') border-red-500 @enderror"
                                placeholder="Contoh: 081234567890" required>
                            @error('customer_phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tanggal Acara -->
                        <div class="col-span-2 md:col-span-1">
                            <label for="event_date" class="block text-gray-700 font-semibold mb-2">Tanggal Acara <span class="text-red-500">*</span></label>
                            <input type="date" id="event_date" name="event_date" value="{{ old('event_date') }}" 
                                class="w-full px-4 py-3 border  rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent @error('event_date') border-red-500 @enderror"
                                required>
                            @error('event_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Alamat Acara -->
                        <div class="col-span-2">
                            <label for="event_address" class="block text-gray-700 font-semibold mb-2">Alamat Acara</label>
                            <textarea id="event_address" name="event_address" rows="2" 
                                class="w-full px-4 py-3 border  rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent"
                                placeholder="Masukkan alamat lengkap lokasi acara">{{ old('event_address') }}</textarea>
                        </div>

                        <!-- Catatan Khusus -->
                        <div class="col-span-2">
                            <label for="special_requests" class="block text-gray-700 font-semibold mb-2">Catatan / Permintaan Khusus</label>
                            <textarea id="special_requests" name="special_requests" rows="3" 
                                class="w-full px-4 py-3 border  rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent"
                                placeholder="Tulis catatan atau permintaan khusus Anda di sini...">{{ old('special_requests') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                        <a href="{{ url('/packages') }}" class="text-gray-500 hover:text-pink-500 transition">
                            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Paket
                        </a>
                        <button type="submit" class="bg-pink-500 text-white px-8 py-3 rounded-full hover:bg-pink-600 transition duration-300 font-semibold">
                            <i class="fas fa-paper-plane mr-2"></i>Kirim Pesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection