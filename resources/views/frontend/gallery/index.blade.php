@extends('layouts.app')

@section('title', 'Gallery')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-900 to-blue-800 text-white py-20 md:py-28 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('/images/pattern.svg')] opacity-10"></div>
    <div class="container mx-auto px-4 text-center relative z-10">
        <h1 class="text-5xl md:text-6xl font-extrabold font-display mb-4 drop-shadow-lg text-white" data-aos="fade-up">
            Gallery
        </h1>
        <p class="text-xl max-w-3xl mx-auto font-sans text-white/90" data-aos="fade-up" data-aos-delay="100">
            Jelajahi koleksi gambar yang menampilkan kegiatan, acara dan pencapaian sekolah kami
        </p>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-20 bg-gradient-to-b from-gray-50 via-white to-gray-100">
    <div class="container mx-auto px-4">
        @if($galleryItems->isEmpty())
            <div class="text-center py-20" data-aos="fade-up">
                <p class="text-xl text-gray-600 font-sans">No gallery items available at the moment.</p>
            </div>
        @else
            <div class="columns-1 sm:columns-2 lg:columns-3 gap-6 [column-fill:_balance] space-y-6">
                @foreach($galleryItems as $index => $item)
                    <div class="break-inside-avoid group relative rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 cursor-pointer" data-aos="zoom-in" data-aos-delay="{{ $index * 60 }}">
                        @if($item->isImage())
                            <img src="{{ asset('storage/' . $item->media_path) }}" alt="{{ $item->title }}" class="w-full h-auto object-cover transform group-hover:scale-110 group-hover:rotate-1 transition duration-700 ease-out" loading="lazy">
                        @elseif($item->isVideo())
                            <img src="{{ $item->media_path ? asset('storage/' . $item->media_path) : '/images/video-placeholder.png' }}" alt="{{ $item->title }}" class="w-full h-auto object-cover transform group-hover:scale-110 transition duration-700 ease-out" loading="lazy">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center animate-pulse group-hover:bg-white/40 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white drop-shadow-lg" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                </div>
                            </div>
                        @endif

                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-end p-6">
                            <h3 class="text-white text-2xl font-bold font-display drop-shadow-md">{{ $item->title }}</h3>
                            @if($item->description)
                                <p class="text-white/80 mt-2 font-sans text-sm">{{ $item->description }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Lightbox Modal -->
<div id="galleryModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-md animate-fadeIn"></div>
    <div class="relative max-w-6xl w-full mx-4 rounded-2xl overflow-hidden shadow-2xl bg-gray-900 scale-95 opacity-0 animate-modalIn">
        <button id="closeGalleryModal" class="absolute top-4 right-4 text-white text-3xl hover:text-primary transition">&times;</button>
        <div id="galleryContent" class="w-full aspect-video flex items-center justify-center">
            <img id="modalImage" class="max-h-[85vh] max-w-full hidden rounded-lg shadow-lg" alt="">
            <video id="modalVideo" class="max-h-[85vh] max-w-full hidden rounded-lg shadow-lg" controls></video>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('galleryModal');
    const modalImage = document.getElementById('modalImage');
    const modalVideo = document.getElementById('modalVideo');
    const closeBtn = document.getElementById('closeGalleryModal');
    const items = document.querySelectorAll('.group');

    items.forEach(item => {
        item.addEventListener('click', () => {
            const img = item.querySelector('img');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            if(item.querySelector('svg')){ 
                // jika video
                modalVideo.src = img.src;
                modalVideo.classList.remove('hidden');
                modalImage.classList.add('hidden');
                modalVideo.play();
            } else {
                modalImage.src = img.src;
                modalImage.classList.remove('hidden');
                modalVideo.classList.add('hidden');
            }
        });
    });

    closeBtn.addEventListener('click', () => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        modalVideo.pause();
        modalVideo.src = '';
    });

    modal.addEventListener('click', (e) => {
        if(e.target === modal){
            closeBtn.click();
        }
    });
});
</script>

<style>
@keyframes fadeIn {
  from { opacity: 0; } to { opacity: 1; }
}
@keyframes modalIn {
  from { opacity: 0; transform: scale(0.9); }
  to { opacity: 1; transform: scale(1); }
}
.animate-fadeIn { animation: fadeIn 0.4s ease forwards; }
.animate-modalIn { animation: modalIn 0.4s ease forwards; }
</style>
@endpush
