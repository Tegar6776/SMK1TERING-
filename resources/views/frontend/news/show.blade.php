@extends('layouts.app')

@section('title', $news->title)

@section('content')
    <div class="bg-gray-acs-50">
        <div class="mx-auto max-w-3xl px-6 pt-24 sm:pt-32 lg:px-8" data-aos="fade-up">
            <p class="text-base font-semibold leading-7 text-secondary">{{ $news->category->name }}</p>
            <h1 class="mt-2 text-3xl font-bold font-display tracking-tight text-primary sm:text-4xl">{{ $news->title }}</h1>
            <div class="mt-6 flex items-center gap-x-4 text-sm font-sans">
                <time datetime="{{ ($news->published_at ?? $news->created_at)?->format('Y-m-d') }}" class="text-gray-acs-500">{{ ($news->published_at ?? $news->created_at)?->format('d M Y') }}</time>
                <span class="text-gray-acs-500">by {{ $news->author->name }}</span>
            </div>
        </div>
    </div>
    <div class="bg-white px-6 py-16 lg:px-8">
        <div class="mx-auto max-w-3xl text-base leading-7 text-gray-acs-700">
            <figure data-aos="fade-up" data-aos-delay="200">
                <img class="aspect-video w-full rounded-xl bg-gray-50 object-cover" src="{{ $news->featured_image ? asset('storage/' . $news->featured_image) : 'https://via.placeholder.com/1280x720' }}" alt="{{ $news->title }}">
            </figure>

            <div class="mt-10 max-w-2xl prose lg:prose-xl mx-auto prose-headings:font-display prose-headings:text-primary prose-a:text-secondary hover:prose-a:text-yellow-acs-600 prose-strong:text-gray-acs-700" data-aos="fade-up" data-aos-delay="400">
                {!! $news->content !!}
            </div>
        </div>
    </div>
@endsection
