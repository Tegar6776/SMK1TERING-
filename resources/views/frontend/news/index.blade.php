@extends('layouts.app')

@section('title', 'Berita & Informasi')

@section('content')
<div class="relative py-24 sm:py-32 bg-gradient-to-br from-white via-blue-50 to-blue-100 overflow-hidden">
    <!-- Efek dekorasi bulat blur -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-24 -left-24 w-72 h-72 bg-blue-100/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-100/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-8">
        <!-- Header -->
        <div class="mx-auto max-w-2xl text-center" data-aos="fade-up">
            <h2 class="text-3xl font-bold font-display tracking-tight text-primary sm:text-4xl">Berita & Informasi</h2>
            <p class="mt-2 text-lg leading-8 font-sans text-gray-acs-600">Ikuti terus perkembangan dan kegiatan terbaru dari sekolah kami.</p>
        </div>

        <!-- Grid berita -->
        <div class="mx-auto mt-16 grid max-w-2xl grid-cols-1 gap-8 lg:mx-0 lg:max-w-none lg:grid-cols-3">
            @forelse($news as $item)
            <article class="relative flex flex-col rounded-2xl shadow-lg overflow-hidden bg-white/30 backdrop-blur-sm border border-white/20 transition-all duration-500 hover:shadow-blue-300/40 group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <!-- Gambar -->
                <div class="relative w-full overflow-hidden">
                    <a href="{{ route('news.show', $item->slug) }}">
                        <img src="{{ $item->featured_image ? asset('storage/' . $item->featured_image) : 'https://via.placeholder.com/400x300' }}" 
                             alt="{{ $item->title }}" 
                             class="w-full aspect-[16/9] object-cover transition-transform duration-500 group-hover:scale-105">
                        <span class="absolute top-3 left-3 bg-primary/90 text-white text-xs font-semibold px-3 py-1 rounded-full">{{ $item->category->name }}</span>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent pointer-events-none"></div>
                    </a>
                </div>

                <!-- Konten -->
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-primary font-display transition-colors duration-300 group-hover:text-blue-acs/90">
                            <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                        </h3>
                        <p class="mt-3 text-sm text-gray-acs-600 line-clamp-3 font-sans">{{ $item->excerpt }}</p>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-xs text-gray-500 font-sans">
                        <time datetime="{{ ($item->published_at ?? $item->created_at)?->format('Y-m-d') }}">{{ ($item->published_at ?? $item->created_at)?->format('d M Y') }}</time>
                        <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-600">{{ $item->category->name }}</span>
                    </div>
                </div>
            </article>
            @empty
            <p class="text-center col-span-3 text-gray-acs-500 font-sans">Belum ada berita yang dipublikasikan.</p>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-16">
            {{ $news->links('vendor.pagination.tailwind') }}
        </div>
    </div>
</div>
@endsection
