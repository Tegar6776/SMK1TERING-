@extends('layouts.app')

@section('title', 'Profil Sekolah')

@section('content')
<div class="bg-white">
{{-- Header Futuristic --}}
<div class="relative bg-cover bg-center bg-no-repeat py-40 sm:py-56"
    style="background-image: url('{{ $settings && $settings->hero_background ? asset('storage/' . $settings->hero_background) : 'https://via.placeholder.com/1920x1080' }}');">

    <!-- Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-black/70"></div>

    <div class="relative mx-auto max-w-5xl px-6 lg:px-8 text-center" data-aos="fade-up">
        <h1 class="text-4xl sm:text-6xl font-extrabold font-display tracking-wide text-white drop-shadow-xl">
            Profil <span class="text-blue-700">Sekolah</span>
        </h1>

        <!-- Animated Underline -->
        <div class="mt-4 flex justify-center">
            <span class="relative inline-block">
                <span class="absolute left-0 bottom-0 h-1 w-full bg-gradient-to-r from-primary via-blue-400 to-primary animate-pulse rounded-full"></span>
            </span>
        </div>

        <p class="mt-8 text-lg sm:text-xl text-gray-200 leading-relaxed font-light max-w-2xl mx-auto">
            Mengenal lebih dalam tentang sekolah kami.
        </p>
    </div>
</div>


    {{-- Headmaster Welcome --}}
    @if($profile)
    <section class="py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-x-8 gap-y-16 lg:grid-cols-2 items-center">
                <div class="lg:order-last" data-aos="fade-left">
                    <img class="w-full max-w-md mx-auto rounded-xl shadow-lg" 
                         src="{{ $profile->headmaster_image ? asset('storage/' . $profile->headmaster_image) : 'https://via.placeholder.com/500' }}" 
                         alt="Foto Kepala Sekolah">
                </div>
                <div data-aos="fade-right">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl font-display">Sambutan Kepala Sekolah</h2>
                    <p class="mt-4 text-lg text-gray-600">{{ $profile->headmaster_name }}</p>
                    <div class="mt-6 prose prose-lg text-gray-700 max-w-none">
                        {!! $profile->headmaster_welcome !!}
                    </div>
                </div>
            </div>
        </div>
    </section>

{{-- Vision & Mission --}}
<section class="relative py-24 sm:py-32 bg-gradient-to-br from-blue-950 via-blue-900 to-blue-800">
    <div class="absolute inset-0">
        <!-- Tambahan efek dekorasi -->
        <div class="absolute -top-24 -left-24 w-72 h-72 bg-blue-700/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white sm:text-5xl font-display" data-aos="fade-down">
            Visi & Misi
        </h2>
        <p class="mt-4 text-lg text-blue-200 max-w-2xl mx-auto" data-aos="fade-up">
            Landasan utama dalam membangun generasi unggul dan berkarakter.
        </p>

        <div class="mt-16 grid grid-cols-1 gap-10 lg:grid-cols-2">
            <!-- Visi -->
            <div class="bg-white/10 backdrop-blur-xl p-8 rounded-2xl shadow-lg border border-white/10
                        hover:scale-105 hover:shadow-blue-500/30 transition duration-500"
                 data-aos="zoom-in-right">
                <h3 class="text-2xl font-bold text-white font-display text-center">Visi</h3>
                <div class="mt-4 prose prose-lg text-blue-100 max-w-none text-center">
                    {!! $profile->vision !!}
                </div>
            </div>

<!-- Misi -->
<div class="bg-white/10 backdrop-blur-xl p-8 rounded-2xl shadow-lg border border-white/10
            hover:-translate-y-2 hover:shadow-blue-500/30 transition duration-500"
     data-aos="zoom-in-left">
    <h3 class="text-2xl font-bold text-white font-display text-center">Misi</h3>
    <div class="mt-4 prose prose-lg text-blue-100 max-w-none text-justify">
        {!! $profile->mission !!}
    </div>
</div>
</section>


{{-- History --}}
<section class="relative py-24 sm:py-32 bg-gradient-to-br from-white via-blue-50 to-blue-100" data-aos="fade-up">
    <div class="absolute inset-0">
        <!-- Tambahan efek dekorasi jika mau -->
        <div class="absolute -top-24 -left-24 w-72 h-72 bg-blue-100/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-100/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl font-display">Sejarah Sekolah</h2>
        </div>
        <div class="mt-16 prose prose-lg text-gray-700 mx-auto max-w-none">
            {!! $profile->history !!}
        </div>
    </div>
</section>


{{-- Organizational Structure --}}
@if($profile->organization_image)
<section class="relative py-24 sm:py-32 bg-gradient-to-br from-blue-950 via-blue-900 to-blue-800" data-aos="fade-up">
    <div class="absolute inset-0">
        <!-- Efek dekorasi bulat blur opsional -->
        <div class="absolute -top-24 -left-24 w-72 h-72 bg-blue-700/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl font-display">Struktur Organisasi</h2>
        </div>
        <div class="mt-16">
            <img src="{{ asset('storage/' . $profile->organization_image) }}" alt="Struktur Organisasi" class="w-full max-w-4xl mx-auto rounded-xl shadow-lg">
        </div>
    </div>
</section>
@endif


{{-- Accreditation --}}
<section class="py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center bg-secondary/10 p-8 rounded-xl overflow-visible" 
             data-aos="zoom-in" 
             data-aos-duration="800" 
             data-aos-once="true">
            <h2 class="text-2xl font-bold tracking-tight text-secondary sm:text-3xl font-display">
                Akreditasi
            </h2>
            <div class="mt-6 prose prose-lg text-gray-700 mx-auto max-w-none break-words">
                {!! $profile->accreditation !!}
            </div>
        </div>
    </div>
</section>
@else
    <p class="text-center py-20">Informasi profil sekolah belum tersedia.</p>
@endif

