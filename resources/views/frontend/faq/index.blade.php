@extends('layouts.app')

@section('title', 'FAQ - Pertanyaan Umum')

@section('content')
<div class="relative py-24 sm:py-32 bg-gradient-to-br from-white via-blue-50 to-blue-100 overflow-hidden">
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-24 -left-24 w-72 h-72 bg-blue-100/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-100/20 rounded-full blur-3xl"></div>
    </div>

    {{-- Header --}}
    <div class="relative max-w-7xl mx-auto px-6 lg:px-8 text-center">
        <div class="mx-auto max-w-4xl" data-aos="fade-up">
            <h2 class="text-4xl sm:text-6xl font-bold font-display tracking-tight text-primary">Pertanyaan Umum (FAQ)</h2>
            <p class="mt-6 text-lg leading-8 font-sans text-gray-acs-600">Temukan jawaban atas pertanyaan yang paling sering diajukan tentang sekolah kami.</p>
        </div>
    </div>
</div>

<div class="relative bg-white/80 backdrop-blur-lg">
    <div class="mx-auto max-w-7xl px-6 pb-24 pt-16 sm:pb-32 lg:px-8">
        {{-- Tabs kategori --}}
        <div x-data="{ tab: '{{ $categories->first()?->id ?? null }}' }" class="space-y-12">
            <div class="flex flex-wrap justify-center gap-4 mb-10" data-aos="fade-up">
                @foreach($categories as $category)
                    <button
                        @click="tab = '{{ $category->id }}'"
                        :class="tab === '{{ $category->id }}' ? 'bg-primary text-white' : 'bg-white/30 text-primary'"
                        class="px-6 py-2 rounded-full font-semibold shadow-md transition-all duration-300 hover:scale-105"
                    >
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            {{-- FAQ list --}}
            @foreach($categories as $category)
                <div x-show="tab === '{{ $category->id }}'" x-transition class="space-y-6">
                    @foreach($category->faqs as $faq)
                        <div x-data="{ open: false }" class="bg-white/30 backdrop-blur-sm border border-white/20 rounded-2xl shadow-lg p-6 transition-all duration-500 hover:shadow-blue-300/40 group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <dt>
                                <button @click="open = !open" type="button" class="flex w-full items-center justify-between text-left text-gray-acs-900 hover:text-blue-acs transition-colors duration-300">
                                    <span class="text-base font-semibold leading-7 font-sans">{{ $faq->question }}</span>
                                    <span class="ml-4 flex h-7 w-7 items-center justify-center rounded-full bg-primary/80 text-white transform transition-transform duration-300" :class="open ? 'rotate-45' : ''">
                                        <x-heroicon-o-plus class="h-5 w-5" />
                                    </span>
                                </button>
                            </dt>
                            <dd x-show="open" x-collapse class="mt-4 text-gray-acs-600 prose prose-a:text-secondary hover:prose-a:text-yellow-acs-600 prose-strong:text-gray-acs-700">
                                {!! $faq->answer !!}
                            </dd>
                        </div>
                    @endforeach
                </div>
            @endforeach

        </div>
    </div>
</div>
@endsection
