@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
<div class="relative isolate bg-gradient-to-br from-white via-blue-50 to-blue-100 overflow-hidden font-sans">
    <!-- Efek dekoratif blur -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-24 -left-24 w-72 h-72 bg-blue-100/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-100/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-24 sm:py-32 grid grid-cols-1 lg:grid-cols-2 gap-16">
        <!-- Info Kontak -->
        <div class="space-y-8" data-aos="fade-right">
            <h2 class="text-4xl font-bold font-display text-primary">Hubungi Kami</h2>
            <p class="text-lg text-gray-700">Kami senang mendengar dari Anda. Gunakan informasi di bawah ini atau isi formulir untuk menghubungi kami.</p>

            @if($profile)
            <div class="grid gap-6">
                <div class="flex items-start gap-4 bg-white/50 backdrop-blur-lg p-6 rounded-2xl shadow-md hover:shadow-blue-300/40 transition-shadow duration-300">
                    <x-heroicon-o-building-office-2 class="h-8 w-8 text-primary mt-1"/>
                    <div>
                        <h4 class="font-semibold text-gray-900">Alamat</h4>
                        <p class="text-gray-700">{{ $profile->address }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 bg-white/50 backdrop-blur-lg p-6 rounded-2xl shadow-md hover:shadow-blue-300/40 transition-shadow duration-300">
                    <x-heroicon-o-phone class="h-8 w-8 text-primary mt-1"/>
                    <div>
                        <h4 class="font-semibold text-gray-900">Telepon</h4>
                        <a href="tel:{{ $profile->phone }}" class="text-gray-700 hover:text-primary transition">{{ $profile->phone }}</a>
                    </div>
                </div>
                <div class="flex items-start gap-4 bg-white/50 backdrop-blur-lg p-6 rounded-2xl shadow-md hover:shadow-blue-300/40 transition-shadow duration-300">
                    <x-heroicon-o-envelope class="h-8 w-8 text-primary mt-1"/>
                    <div>
                        <h4 class="font-semibold text-gray-900">Email</h4>
                        <a href="mailto:{{ $profile->email }}" class="text-gray-700 hover:text-primary transition">{{ $profile->email }}</a>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Formulir -->
        <form action="{{ route('contact.store') }}" method="POST" class="space-y-6 relative z-10" data-aos="fade-left">
            @csrf
            <div class="bg-white/70 backdrop-blur-lg p-8 rounded-3xl shadow-lg border border-white/20 space-y-4">
                @if(session('success'))
                    <div class="rounded-md bg-green-50 p-4 flex items-center gap-3">
                        <x-heroicon-s-check-circle class="h-5 w-5 text-green-400"/>
                        <p class="text-green-800 text-sm">{{ session('success') }}</p>
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-semibold text-gray-900">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="mt-1 block w-full rounded-lg border-0 px-3 py-2 shadow-sm ring-1 ring-gray-300 focus:ring-2 focus:ring-primary focus:ring-inset text-gray-900 sm:text-sm">
                        @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-900">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full rounded-lg border-0 px-3 py-2 shadow-sm ring-1 ring-gray-300 focus:ring-2 focus:ring-primary focus:ring-inset text-gray-900 sm:text-sm">
                        @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-900">Nomor Telepon</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" class="mt-1 block w-full rounded-lg border-0 px-3 py-2 shadow-sm ring-1 ring-gray-300 focus:ring-2 focus:ring-primary focus:ring-inset text-gray-900 sm:text-sm">
                    @error('phone')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-900">Pesan</label>
                    <textarea name="message" rows="4" class="mt-1 block w-full rounded-lg border-0 px-3 py-2 shadow-sm ring-1 ring-gray-300 focus:ring-2 focus:ring-primary focus:ring-inset text-gray-900 sm:text-sm">{{ old('message') }}</textarea>
                    @error('message')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-primary hover:bg-primary/90 text-white px-6 py-2 rounded-lg font-semibold shadow-md transition-all duration-300">Kirim Pesan</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Peta -->
    <div class="mt-16">
        @include('frontend.contact.partials.map')
    </div>
</div>
@endsection
