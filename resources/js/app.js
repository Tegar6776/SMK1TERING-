import './bootstrap';

// Lazy-load heavy page-specific modules
document.addEventListener('DOMContentLoaded', () => {
  const hasViewer = document.getElementById('viewer');
  if (hasViewer) {
    import('./3d-explore.js') // ← nama file benar & tanpa @vite-ignore
      .then((mod) => {
        mod?.initExplore3D?.();
      })
      .catch((err) => {
        console.error('Failed to load 3D module:', err);
      });
  }
});