@extends('layouts.app')

@section('title', '3D Explore')

@section('content')
<div class="bg-white min-h-screen">
    {{-- 3D Viewer Container --}}
    <div id="viewer" class="relative w-full h-screen overflow-hidden" role="application" aria-label="3D Viewer">
        
        {{-- Loading Progress Bar --}}
        <div id="loading-container" class="absolute inset-0 bg-black/80 flex items-center justify-center z-50">
            <div class="text-center text-white">
                <div class="mb-4">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-white mx-auto"></div>
                </div>
                <p class="text-lg font-medium">Loading 3D Model...</p>
                <div class="mt-4 w-64 bg-gray-700 rounded-full h-2">
                    <div id="progress-bar" class="bg-primary h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
                <p id="progress-text" class="mt-2 text-sm text-gray-300">0%</p>
            </div>
        </div>

        {{-- Error Overlay --}}
        <div id="error-container" class="absolute inset-0 bg-black/80 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-xl p-8 max-w-md mx-4 text-center">
                <div class="text-red-500 mb-4">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Failed to Load 3D Model</h3>
                <p class="text-gray-600 mb-4">Unable to load the 3D model. Please check if the file exists and try again.</p>
                <button id="retry-button" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-primary/90 transition-colors">
                    Retry
                </button>
            </div>
        </div>

        {{-- Control Panel --}}
        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm rounded-xl shadow-lg p-4 z-40">
            <div class="grid grid-cols-2 gap-2">
                <button id="reset-btn" class="flex items-center justify-center p-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors" aria-label="Reset Camera">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span class="ml-1 text-xs">Reset</span>
                </button>
                
                <button id="focus-btn" class="flex items-center justify-center p-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors" aria-label="Focus Object">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <span class="ml-1 text-xs">Focus</span>
                </button>
                
                <button id="wireframe-btn" class="flex items-center justify-center p-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors" aria-label="Toggle Wireframe">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    <span class="ml-1 text-xs">Wire</span>
                </button>
                
                <button id="bbox-btn" class="flex items-center justify-center p-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors" aria-label="Toggle Bounding Box">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span class="ml-1 text-xs">BBox</span>
                </button>
                
                <button id="grid-btn" class="flex items-center justify-center p-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors" aria-label="Toggle Grid">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
                    </svg>
                    <span class="ml-1 text-xs">Grid</span>
                </button>
                
                <button id="autorotate-btn" class="flex items-center justify-center p-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors" aria-label="Toggle Auto Rotate">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span class="ml-1 text-xs">Auto</span>
                </button>
            </div>
        </div>

        {{-- Instructions Panel --}}
        <div class="absolute bottom-4 left-4 bg-white/90 backdrop-blur-sm rounded-xl shadow-lg p-4 z-40 max-w-xs">
            <h3 class="font-bold text-sm mb-2">Controls:</h3>
            <ul class="text-xs text-gray-600 space-y-1">
                <li><strong>Left Click + Drag:</strong> Rotate</li>
                <li><strong>Right Click + Drag:</strong> Pan</li>
                <li><strong>Mouse Wheel:</strong> Zoom</li>
                <li><strong>Click Object:</strong> Select & Highlight</li>
            </ul>
            <div class="mt-2 pt-2 border-t border-gray-200">
                <p class="text-xs text-gray-500">Keyboard shortcuts: R, F, W, B, G, A</p>
            </div>
        </div>
    </div>
</div>

@endsection
