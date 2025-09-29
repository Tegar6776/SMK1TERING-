@extends('layouts.app')

@section('title', 'Penerimaan Peserta Didik Baru (PPDB)')

@section('content')
<div class="relative bg-gradient-to-br from-white via-blue-50 to-blue-100 py-24 sm:py-32">
    <!-- Dekorasi blur -->
    <div class="absolute inset-0">
        <div class="absolute -top-24 -left-24 w-72 h-72 bg-blue-100/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-100/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center" data-aos="fade-up">
            <h2 class="text-4xl font-bold font-display tracking-tight text-primary sm:text-6xl">Penerimaan Peserta Didik Baru</h2>
            <p class="mt-6 text-lg leading-8 font-sans text-gray-acs-600">Informasi lengkap mengenai proses pendaftaran siswa baru di sekolah kami.</p>
        </div>

        @if($settings && $settings->status === 'open')
            <div class="mx-auto max-w-4xl mt-16">
                <div class="text-center" data-aos="fade-up">
                    <h3 class="text-3xl font-bold font-display tracking-tight text-primary sm:text-4xl">{{ $settings->ppdb_title }}</h3>
                </div>

                <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-2">
                    <div class="rounded-2xl bg-white p-8 text-center shadow-lg hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2" data-aos="fade-up">
                        <div class="mx-auto mb-4 w-16 h-16 bg-primary/20 text-primary rounded-full flex items-center justify-center">
                            <x-heroicon-o-calendar class="w-8 h-8"/>
                        </div>
                        <h4 class="text-lg font-semibold leading-6 text-gray-acs-900 font-display">Jadwal Pendaftaran</h4>
                        <p class="mt-2 text-base leading-7 text-gray-acs-600 font-sans">
                            {{ \Carbon\Carbon::parse($settings->start_date)->isoFormat('D MMMM Y') }} - {{ \Carbon\Carbon::parse($settings->end_date)->isoFormat('D MMMM Y') }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white p-8 text-center shadow-lg hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100">
                        <div class="mx-auto mb-4 w-16 h-16 bg-primary/20 text-primary rounded-full flex items-center justify-center">
                            <x-heroicon-o-document-text class="w-8 h-8"/>
                        </div>
                        <h4 class="text-lg font-semibold leading-6 text-gray-acs-900 font-display">Brosur</h4>
                        @if($settings->brochure_path)
                            <a href="{{ asset('storage/' . $settings->brochure_path) }}" target="_blank" class="mt-2 inline-flex items-center gap-x-2 text-base font-medium text-primary hover:text-blue-acs/90">
                                <span>Lihat Brosur</span>
                                <x-heroicon-o-arrow-down-tray class="h-5 w-5" />
                            </a>
                        @else
                            <p class="mt-2 text-base leading-7 text-gray-acs-600 font-sans">Brosur belum tersedia.</p>
                        @endif
                    </div>
                </div>

                @if($settings->registration_link)
                    <div class="mt-16 text-center" data-aos="fade-up" data-aos-delay="200">
                        <a href="{{ $settings->registration_link }}" target="_blank" class="inline-block rounded-xl bg-primary px-12 py-4 text-lg font-semibold text-white shadow-lg hover:shadow-2xl transition-all duration-300 hover:bg-blue-acs/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                            Daftar Sekarang
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="mx-auto max-w-2xl text-center mt-16" data-aos="fade-up">
                <h3 class="text-3xl font-bold font-display tracking-tight text-primary sm:text-4xl">
                    @if($settings && $settings->status === 'closed')
                        Pendaftaran Telah Ditutup
                    @else
                        Pendaftaran Segera Dibuka
                    @endif
                </h3>
                <p class="mt-4 text-lg leading-8 text-gray-acs-600 font-sans">Mohon maaf, saat ini periode penerimaan peserta didik baru belum dibuka atau sudah ditutup. Silakan periksa kembali halaman ini secara berkala untuk informasi terbaru.</p>
            </div>
        @endif
    </div>
</div>
@endsection
