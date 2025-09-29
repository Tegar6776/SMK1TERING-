<nav x-data="{ open: false, scrolled: false }" 
    @scroll.window="scrolled = (window.pageYOffset > 50)"
    class="fixed top-0 left-0 right-0 z-50 transition-colors duration-300"
    :class="scrolled 
        ? 'bg-gradient-to-r from-blue-900 to-blue-800 text-white shadow-lg' 
        : 'bg-white text-gray-700 shadow-md'">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between">

            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="{{ route('home') }}"
                   class="flex flex-row items-center gap-2 sm:gap-3 transition-all duration-300"
                   :class="scrolled ? 'scale-95' : 'scale-100'">

                    <!-- Logo Image -->
                    <img
                        class="h-10 w-auto sm:h-10 md:h-12 lg:h-14 max-h-14 transition-all duration-500 hover:scale-110"
                        :class="scrolled ? 'invert-0' : 'invert-25'"
                        src="/images/logo-smk-tering.png"
                        alt="Logo SMK Tering"
                    />

                    <!-- Logo Text -->
                    <h1 class="text-[0.75rem] sm:text-[0.75rem] md:text-[0.875rem] lg:text-sm font-bold tracking-wide text-black transition-colors duration-300 hover:text-white">
                        SMK NEGERI 1 TERING
                    </h1>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden sm:flex sm:items-center sm:space-x-8">
                <a href="{{ route('home') }}" 
                   class="inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium"
                   :class="scrolled 
                       ? 'text-white border-secondary hover:border-white/70' 
                       : 'text-gray-700 border-primary hover:text-gray-900'">
                   Home
                </a>
                <a href="{{ route('profile.index') }}" 
                   class="inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium"
                   :class="scrolled 
                       ? '{{ request()->routeIs('profile.index') ? "border-secondary text-white" : "border-transparent text-white hover:border-white/70" }}' 
                       : '{{ request()->routeIs('profile.index') ? "border-primary text-gray-700" : "border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700" }}'">
                   Profil
                </a>
                <a href="{{ route('news.index') }}" class="inline-flex items-center border-b-2 {{ request()->routeIs('news.*') ? 'border-primary' : 'border-transparent' }} px-1 pt-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">Berita</a>
                <a href="{{ route('faq.index') }}" class="inline-flex items-center border-b-2 {{ request()->routeIs('faq.index') ? 'border-primary' : 'border-transparent' }} px-1 pt-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">FAQ</a>
                <a href="{{ route('contact.index') }}" class="inline-flex items-center border-b-2 {{ request()->routeIs('contact.index') ? 'border-primary' : 'border-transparent' }} px-1 pt-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">Kontak</a>
                <a href="{{ route('ppdb.index') }}" class="inline-flex items-center border-b-2 {{ request()->routeIs('ppdb.index') ? 'border-primary' : 'border-transparent' }} px-1 pt-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">PPDB</a>
                <a href="{{ route('gallery.index') }}" class="inline-flex items-center border-b-2 {{ request()->routeIs('gallery.index') ? 'border-primary' : 'border-transparent' }} px-1 pt-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">Galeri</a>
                <a href="{{ route('explore.3d') }}" class="inline-flex items-center border-b-2 {{ request()->routeIs('explore.3d') ? 'border-primary' : 'border-transparent' }} px-1 pt-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">3D Explore</a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = !open" type="button" 
                    class="inline-flex items-center justify-center rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary"
                    :class="scrolled ? 'text-white hover:bg-white/10' : 'text-gray-400 hover:bg-gray-100'" 
                    aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <!-- Icon Menu -->
                    <svg :class="{ 'hidden': open, 'block': !open }" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <!-- Icon Close -->
                    <svg :class="{ 'block': open, 'hidden': !open }" class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" class="sm:hidden" id="mobile-menu">
        <div class="space-y-1 pt-2 pb-3">
            <a href="{{ route('home') }}" class="block border-l-4 border-primary bg-blue-900/10 py-2 pl-3 pr-4 text-base font-medium text-primary">Home</a>
            <a href="{{ route('profile.index') }}" class="block border-l-4 {{ request()->routeIs('profile.index') ? 'border-primary bg-blue-900/10 text-primary' : 'border-transparent' }} py-2 pl-3 pr-4 text-base font-medium text-gray-500 hover:border-gray-300 hover:bg-gray-100 hover:text-gray-700">Profil</a>
            <a href="{{ route('news.index') }}" class="block border-l-4 {{ request()->routeIs('news.*') ? 'border-primary bg-blue-900/10 text-primary' : 'border-transparent' }} py-2 pl-3 pr-4 text-base font-medium text-gray-500 hover:border-gray-300 hover:bg-gray-100 hover:text-gray-700">Berita</a>
            <a href="{{ route('faq.index') }}" class="block border-l-4 {{ request()->routeIs('faq.index') ? 'border-primary bg-blue-900/10 text-primary' : 'border-transparent' }} py-2 pl-3 pr-4 text-base font-medium text-gray-500 hover:border-gray-300 hover:bg-gray-100 hover:text-gray-700">FAQ</a>
            <a href="{{ route('contact.index') }}" class="block border-l-4 {{ request()->routeIs('contact.index') ? 'border-primary bg-blue-900/10 text-primary' : 'border-transparent' }} py-2 pl-3 pr-4 text-base font-medium text-gray-500 hover:border-gray-300 hover:bg-gray-100 hover:text-gray-700">Kontak</a>
            <a href="{{ route('ppdb.index') }}" class="block border-l-4 {{ request()->routeIs('ppdb.index') ? 'border-primary bg-blue-900/10 text-primary' : 'border-transparent' }} py-2 pl-3 pr-4 text-base font-medium text-gray-500 hover:border-gray-300 hover:bg-gray-100 hover:text-gray-700">PPDB</a>
            <a href="{{ route('gallery.index') }}" class="block border-l-4 {{ request()->routeIs('gallery.index') ? 'border-primary bg-blue-900/10 text-primary' : 'border-transparent' }} py-2 pl-3 pr-4 text-base font-medium text-gray-500 hover:border-gray-300 hover:bg-gray-100 hover:text-gray-700">Galeri</a>
            <a href="{{ route('explore.3d') }}" class="block border-l-4 {{ request()->routeIs('explore.3d') ? 'border-primary bg-blue-900/10 text-primary' : 'border-transparent' }} py-2 pl-3 pr-4 text-base font-medium text-gray-500 hover:border-gray-300 hover:bg-gray-100 hover:text-gray-700">3D Explore</a>
        </div>
    </div>
</nav>

<!-- Tambahkan padding top agar konten tidak ketimpa navbar -->
<style>
    body {
        padding-top: 80px; /* sesuaikan dengan tinggi navbar */
    }
</style>
