import './bootstrap';

// Lazy-load heavy page-specific modules
document.addEventListener('DOMContentLoaded', () => {
  // Load 3D viewer only when the explore container exists
  const hasViewer = document.getElementById('viewer');
  if (hasViewer) {
    const modPath = './explore-3d.js';
    // @vite-ignore prevents Vite from pre-scanning and pre-bundling
    import(/* @vite-ignore */ modPath)
      .then((mod) => {
        if (typeof mod.initExplore3D === 'function') {
          mod.initExplore3D();
        }
      })
      .catch((err) => {
        // Fail silently to avoid blocking other pages
        console.error('Failed to load 3D module:', err);
      });
  }
});
