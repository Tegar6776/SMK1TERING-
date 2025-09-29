@extends('layouts.app')

@section('title', 'Homepage - Nama Sekolah')
@section('content')

{{-- Hero Section --}}
<section
    id="hero"
    class="relative bg-cover bg-center bg-no-repeat"
    style="background-image: url('{{ $settings && $settings->hero_background ? asset('storage/' . $settings->hero_background) : 'https://via.placeholder.com/1920x1080' }}');"
>
    <!-- Overlay Gradient -->
    <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"></div>

    <div class="relative mx-auto max-w-screen-xl px-6 py-20 sm:py-32 lg:flex lg:h-screen lg:items-center lg:justify-between">
        <!-- Text Content -->
        <div class="max-w-2xl text-center text-white sm:text-left" data-aos="fade-right">
            <h1 class="text-3xl sm:text-5xl md:text-6xl font-extrabold tracking-tight leading-tight">
                <span class="block">Selamat Datang di</span>
                <span class="block text-blue-700">SMK Negeri 1 Tering</span>
            </h1>

            <p class="mt-4 sm:mt-6 max-w-xl text-sm sm:text-lg md:text-xl text-gray-200 font-light"
               data-aos="fade-right" data-aos-delay="200">
                {{ $settings->hero_subtitle ?? 'Mencetak generasi berprestasi dan berakhlak mulia.' }}
            </p>

            <div class="mt-8 flex flex-wrap justify-center sm:justify-start gap-4"
                 data-aos="fade-right" data-aos-delay="400">
                @if($settings && $settings->hero_cta_text && $settings->hero_cta_url)
                    <a href="{{ $settings->hero_cta_url }}"
                       class="inline-block rounded-xl bg-primary px-6 py-3 text-base font-semibold text-white shadow-lg hover:bg-primary/90 focus:ring-2 focus:ring-offset-2 focus:ring-primary transition">
                        {{ $settings->hero_cta_text }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>


{{-- About Section --}}
<section id="about" class="relative bg-gradient-to-br from-white via-blue-50 to-blue-100 py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="grid grid-cols-1 gap-16 lg:grid-cols-2 lg:items-center">
            <!-- Text Content -->
            <div class="lg:pr-0 sm:pr-12" data-aos="fade-right">
                <h2 class="text-sm font-semibold tracking-wider text-blue-700 uppercase">
                    Tentang Kami
                </h2>
                <p class="mt-3 text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900 font-display">
                    {{ $settings->about_section['title'] ?? 'Mengenal Lebih Dekat' }}
                </p>
                <div class="mt-6 text-base sm:text-lg leading-relaxed text-gray-700 space-y-5 font-serif">
                    {!! $settings->about_section['description'] ?? '<p>Deskripsi lengkap tentang sekolah, sejarah, dan nilai-nilai yang kami anut.</p>' !!}
                </div>
            </div>

            <!-- Image -->
            <div class="relative group" data-aos="fade-left">
                <div class="relative aspect-[4/3] sm:aspect-[16/9] overflow-hidden rounded-2xl shadow-2xl ring-1 ring-blue-200">
                    <img src="/images/Image2.jpg" 
                         alt="About us image" 
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-tr from-blue-200/30 via-transparent to-blue-400/30 mix-blend-multiply"></div>
                </div>
                <div class="absolute -z-10 -top-6 -right-6 h-40 w-40 rounded-full bg-blue-300/30 blur-3xl"></div>
            </div>
        </div>
    </div>
</section>

{{-- Featured Programs Section --}}
<section id="programs" class="bg-gradient-to-br from-blue-900 via-blue-800 to-blue-950 py-16 sm:py-24">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl lg:text-center" data-aos="fade-up">
            <h2 class="text-base font-semibold leading-7 text-yellow-300">PROGRAM UNGGULAN</h2>
            <p class="mt-2 text-3xl sm:text-4xl font-bold tracking-tight text-white font-display">
                {{ $settings->featured_programs['title'] ?? 'Mengembangkan Potensi, Meraih Prestasi' }}
            </p>
            <p class="mt-6 text-lg leading-8 text-gray-200 font-sans">
                {{ $settings->featured_programs['subtitle'] ?? 'Kami menawarkan berbagai program unggulan yang dirancang untuk memaksimalkan potensi setiap siswa.' }}
            </p>
        </div>

        @if($settings && !empty($settings->featured_programs['programs']))
            <div class="mx-auto mt-16 max-w-4xl">
                <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
                    @foreach($settings->featured_programs['programs'] as $program)
                        <div class="group flex flex-col items-center text-center bg-white/10 rounded-2xl shadow-lg p-8 backdrop-blur transition-transform duration-300 hover:-translate-y-2 hover:shadow-2xl" 
                             data-aos="fade-up" 
                             data-aos-delay="{{ $loop->index * 100 }}">
                             
                            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-700 text-white transition-all duration-500 transform group-hover:rotate-12 group-hover:scale-125 group-hover:animate-pulse">
                                <x-dynamic-component :component="'heroicon-o-' . ($program['icon'] ?? 'academic-cap')" class="h-8 w-8" />
                            </div>
                            
                            <dt class="mt-4 text-lg font-semibold leading-7 text-white font-display">
                                {{ $program['title'] ?? 'Nama Program' }}
                            </dt>
                            
                            <dd class="mt-2 text-base leading-7 text-gray-300 font-sans">
                                {{ $program['description'] ?? 'Deskripsi singkat program.' }}
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        @endif
    </div>
</section>

{{-- Testimonials Section --}}
<section id="testimonials" 
    class="relative isolate overflow-hidden bg-gradient-to-br from-white via-blue-50 to-blue-100 px-6 py-24 sm:py-32 lg:px-8 text-gray-900"
    x-data="{ 
        active: 0, 
        testimonials: {{ json_encode($settings->testimonials_section['items'] ?? []) }},
        interval: null 
    }"
    x-init="interval = setInterval(() => { active = (active + 1) % testimonials.length }, 5000)" 
    @mouseenter="clearInterval(interval)" 
    @mouseleave="interval = setInterval(() => { active = (active + 1) % testimonials.length }, 5000)"
>
    <div class="absolute inset-0 -z-10">
        <div class="absolute inset-0 bg-[radial-gradient(60rem_80rem_at_top,rgba(59,130,246,0.08),transparent)]"></div>
        <div class="absolute -top-24 -left-32 w-96 h-96 bg-blue-300/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-[28rem] h-[28rem] bg-blue-400/20 rounded-full blur-3xl"></div>
    </div>
    
    <div class="mx-auto max-w-2xl lg:max-w-4xl">
        <h2 class="text-center text-3xl sm:text-4xl font-extrabold tracking-tight font-display text-gray-900 drop-shadow-sm">
            {{ $settings->testimonials_section['title'] ?? 'Apa Kata Mereka' }}
        </h2>

        @if($settings && !empty($settings->testimonials_section['items']))
        <div class="relative mt-12 h-80 sm:h-96">
            <template x-for="(testimonial, index) in testimonials" :key="index">
                <figure 
                    x-show="active === index"
                    x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 translate-y-6 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-700"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-y-6 scale-95"
                    class="absolute inset-0 flex flex-col items-center justify-center text-center px-6"
                >
                    <blockquote class="max-w-2xl rounded-2xl bg-white shadow-xl ring-1 ring-blue-100/50 p-6 sm:p-8 hover:shadow-blue-200/50 transition duration-500">
                        <p class="text-base sm:text-lg leading-relaxed font-serif text-gray-700" 
                           x-text="`“${testimonial.quote}”`"></p>
                    </blockquote>
                    <figcaption class="mt-6 sm:mt-8">
                        <img class="mx-auto h-12 w-12 sm:h-14 sm:w-14 rounded-full ring-4 ring-blue-300 shadow-md" 
                             :src="testimonial.photo ? `/storage/${testimonial.photo}` : 'https://via.placeholder.com/80'" 
                             alt="">
                        <div class="mt-4 flex items-center justify-center space-x-3 text-sm sm:text-base">
                            <div class="font-semibold text-gray-900 font-display" x-text="testimonial.name"></div>
                            <svg viewBox="0 0 2 2" width="4" height="4" aria-hidden="true" class="fill-blue-400">
                                <circle cx="1" cy="1" r="1" />
                            </svg>
                            <div class="text-blue-600 font-sans" x-text="testimonial.role"></div>
                        </div>
                    </figcaption>
                </figure>
            </template>
        </div>
        @endif
    </div>
</section>

{{-- Statistic Section --}}
<section id="stats" 
    class="relative isolate bg-gradient-to-br from-blue-950 via-blue-900 to-blue-800 py-24 sm:py-32 text-white">
    
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(70rem_90rem_at_top,rgba(255,255,255,0.05),transparent)]"></div>
    <div class="absolute -top-24 -left-24 h-80 w-80 rounded-full bg-blue-600/20 blur-3xl"></div>
    <div class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-indigo-500/20 blur-3xl"></div>

    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl lg:max-w-none text-center">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight font-display text-white drop-shadow-md">
                {{ $settings->statistics_section['title'] ?? 'Sekolah Kami dalam Angka' }}
            </h2>
            <p class="mt-4 text-lg text-blue-200 font-sans">
                {{ $settings->statistics_section['subtitle'] ?? 'Data yang menunjukkan pertumbuhan dan kualitas kami.' }}
            </p>
        </div>

        @if($settings && !empty($settings->statistics_section['items']))
            <dl class="mt-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($settings->statistics_section['items'] as $stat)
                    <div class="group relative flex flex-col items-center justify-center rounded-2xl 
                                bg-gradient-to-br from-white/10 via-white/5 to-transparent 
                                backdrop-blur-xl p-10 shadow-xl ring-1 ring-white/20 
                                transform transition-all duration-500 ease-out 
                                hover:-translate-y-3 hover:scale-105 hover:shadow-blue-500/40 hover:ring-2 hover:ring-blue-400/60"
                         x-data="{ count: 0, show: false }"
                         x-intersect.once="show = true; 
                                           let target={{ $stat['value'] ?? 0 }}; 
                                           let step=Math.ceil(target/50); 
                                           let interval=setInterval(()=>{ 
                                               if(count < target){ count+=step; } 
                                               else { count=target; clearInterval(interval); } 
                                           },40)">
                        <div x-show="show"
                             x-transition:enter="transition ease-out duration-1000"
                             x-transition:enter-start="opacity-0 translate-y-6 scale-90"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-700"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-6 scale-90"
                             class="w-full text-center">
                            <dd class="order-first text-4xl sm:text-5xl font-extrabold tracking-tight font-display 
                                       bg-gradient-to-r from-blue-200 via-blue-100 to-blue-300 bg-clip-text text-transparent drop-shadow-lg">
                                <span x-text="count"></span>+
                            </dd>
                            <dt class="mt-4 text-sm sm:text-base font-medium leading-6 text-blue-200 font-sans">
                                {{ $stat['label'] ?? 'Label' }}
                            </dt>
                        </div>
                    </div>
                @endforeach
            </dl>
        @endif
    </div>
</section>



{{-- News Section --}}
<section id="news" class="relative isolate overflow-visible bg-gradient-to-br from-white via-blue-50 to-blue-100 py-16 sm:py-24">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-gray-900 font-display">
                {{ $settings->news_section['title'] ?? 'Berita & Informasi' }}
            </h2>
            <p class="mt-2 text-lg text-gray-600 font-sans">
                {{ $settings->news_section['subtitle'] ?? 'Ikuti terus informasi terbaru dari sekolah kami.' }}
            </p>
        </div>
        
        <div class="mx-auto mt-8 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($latestNews as $news)
                <article class="flex flex-col items-start justify-between bg-white/70 p-4 rounded-2xl backdrop-blur-md shadow-md hover:shadow-lg">
                    <div class="relative w-full">
                        <img src="{{ $news->featured_image ? asset('storage/' . $news->featured_image) : 'https://via.placeholder.com/400x300' }}" 
                             alt="{{ $news->title }}" class="w-full rounded-xl object-cover aspect-[16/9] sm:aspect-[2/1] lg:aspect-[3/2]">
                    </div>
                    <div class="max-w-xl mt-4">
                        <div class="flex items-center gap-x-4 text-xs text-blue-700">
                            <time datetime="{{ ($news->published_at ?? $news->created_at)?->format('Y-m-d') }}">
                                {{ ($news->published_at ?? $news->created_at)?->format('d M Y') }}
                            </time>
                            <a href="#" class="rounded-full bg-blue-600/10 px-3 py-1.5 font-medium text-blue-700 hover:bg-blue-600/20 font-sans">
                                {{ $news->category->name }}
                            </a>
                        </div>
                        <h3 class="mt-3 text-lg sm:text-xl font-semibold text-gray-900 group-hover:text-blue-600 font-display">
                            <a href="{{ route('news.show', $news->slug) }}">
                                {{ $news->title }}
                            </a>
                        </h3>
                        <p class="mt-2 sm:mt-4 text-sm sm:text-base leading-6 text-gray-600 font-serif">{{ $news->excerpt }}</p>
                    </div>
                </article>
            @empty
                <p class="text-center col-span-3 text-gray-500 font-sans">Belum ada berita yang dipublikasikan.</p>
            @endforelse
        </div>
    </div>
</section>

@endsection
