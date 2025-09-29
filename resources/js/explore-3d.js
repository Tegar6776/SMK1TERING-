// 3D Explore viewer. Heavy deps are loaded dynamically to avoid
// affecting pages that don't use the 3D feature.

export async function initExplore3D() {
  const container = document.getElementById('viewer');
  if (!container) return; // Safety guard

  // Dynamically import heavy libs
  const THREE = await import('three');
  const { OrbitControls } = await import('three/examples/jsm/controls/OrbitControls.js');
  const { DRACOLoader } = await import('three/examples/jsm/loaders/DRACOLoader.js');
  const { GLTFLoader } = await import('three/examples/jsm/loaders/GLTFLoader.js');

  class ThreeViewer {
    constructor() {
      this.scene = null;
      this.camera = null;
      this.renderer = null;
      this.controls = null;
      this.model = null;
      this.raycaster = new THREE.Raycaster();
      this.mouse = new THREE.Vector2();
      this.selectedObject = null;
      this.originalMaterials = new Map();
      this.boundingBoxHelper = null;
      this.gridHelper = null;
      this.groundPlane = null;
      this.initialCameraPosition = null;
      this.initialControlsTarget = null;

      // UI Elements
      this.loadingContainer = null;
      this.errorContainer = null;
      this.progressBar = null;
      this.progressText = null;

      // State
      this.isWireframe = false;
      this.isBBoxVisible = false;
      this.isGridVisible = true;
      this.isAutoRotate = false;

      this.init();
    }

    init() {
      this.setupUI();
      this.setupScene();
      this.setupCamera();
      this.setupRenderer();
      this.setupControls();
      this.setupLighting();
      this.setupGround();
      this.setupEventListeners();
      this.loadModel();
      this.animate();
    }

    setupUI() {
      this.loadingContainer = document.getElementById('loading-container');
      this.errorContainer = document.getElementById('error-container');
      this.progressBar = document.getElementById('progress-bar');
      this.progressText = document.getElementById('progress-text');
    }

    setupScene() {
      this.scene = new THREE.Scene();
      this.scene.background = new THREE.Color(0xf0f0f0);
      this.scene.fog = new THREE.Fog(0xf0f0f0, 20, 100);
    }

    setupCamera() {
      const container = document.getElementById('viewer');
      const aspect = container.clientWidth / container.clientHeight;
      this.camera = new THREE.PerspectiveCamera(50, aspect, 0.1, 1000);
      this.camera.position.set(5, 5, 5);
    }

    setupRenderer() {
      const container = document.getElementById('viewer');
      this.renderer = new THREE.WebGLRenderer({ antialias: true });
      this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
      this.renderer.setSize(container.clientWidth, container.clientHeight);
      this.renderer.outputColorSpace = THREE.SRGBColorSpace;
      this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
      this.renderer.toneMappingExposure = 1.0;
      this.renderer.shadowMap.enabled = true;
      this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;

      container.appendChild(this.renderer.domElement);
    }

    setupControls() {
      this.controls = new OrbitControls(this.camera, this.renderer.domElement);
      this.controls.enableDamping = true;
      this.controls.dampingFactor = 0.05;
      this.controls.minDistance = 1;
      this.controls.maxDistance = 50;
      this.controls.maxPolarAngle = Math.PI / 2;
      this.controls.autoRotate = false;
      this.controls.autoRotateSpeed = 2.0;
    }

    setupLighting() {
      const hemiLight = new THREE.HemisphereLight(0xffffff, 0x444444, 0.6);
      hemiLight.position.set(0, 20, 0);
      this.scene.add(hemiLight);

      const dirLight = new THREE.DirectionalLight(0xffffff, 0.8);
      dirLight.position.set(-1, 1.75, 1);
      dirLight.position.multiplyScalar(30);
      dirLight.castShadow = true;
      dirLight.shadow.mapSize.width = 2048;
      dirLight.shadow.mapSize.height = 2048;
      dirLight.shadow.camera.left = -10;
      dirLight.shadow.camera.right = 10;
      dirLight.shadow.camera.top = 10;
      dirLight.shadow.camera.bottom = -10;
      dirLight.shadow.camera.near = 0.1;
      dirLight.shadow.camera.far = 40;
      this.scene.add(dirLight);
    }

    setupGround() {
      const groundGeometry = new THREE.PlaneGeometry(20, 20);
      const groundMaterial = new THREE.MeshLambertMaterial({
        color: 0xfafafa,
        transparent: true,
        opacity: 0.8,
      });
      this.groundPlane = new THREE.Mesh(groundGeometry, groundMaterial);
      this.groundPlane.rotation.x = -Math.PI / 2;
      this.groundPlane.receiveShadow = true;
      this.scene.add(this.groundPlane);

      this.gridHelper = new THREE.GridHelper(20, 20, 0x000000, 0x000000);
      this.gridHelper.material.opacity = 0.2;
      this.gridHelper.material.transparent = true;
      this.scene.add(this.gridHelper);
    }

    setupEventListeners() {
      window.addEventListener('resize', () => this.onWindowResize());

      this.renderer.domElement.addEventListener('click', (event) =>
        this.onMouseClick(event),
      );

      document.getElementById('reset-btn')?.addEventListener('click', () => this.resetCamera());
      document.getElementById('focus-btn')?.addEventListener('click', () => this.focusObject());
      document.getElementById('wireframe-btn')?.addEventListener('click', () => this.toggleWireframe());
      document.getElementById('bbox-btn')?.addEventListener('click', () => this.toggleBoundingBox());
      document.getElementById('grid-btn')?.addEventListener('click', () => this.toggleGrid());
      document.getElementById('autorotate-btn')?.addEventListener('click', () => this.toggleAutoRotate());
      document.getElementById('retry-button')?.addEventListener('click', () => this.retryLoad());

      document.addEventListener('keydown', (event) => this.onKeyDown(event));
    }

    loadModel() {
      const loader = new GLTFLoader();

      const dracoLoader = new DRACOLoader();
      // Use Google's hosted DRACO decoders to avoid missing local files and timeouts
      dracoLoader.setDecoderPath('https://www.gstatic.com/draco/v1/decoders/');
      loader.setDRACOLoader(dracoLoader);

      loader.load(
        '/models/model.glb',
        (gltf) => this.onModelLoaded(gltf),
        (progress) => this.onLoadProgress(progress),
        (error) => this.onLoadError(error),
      );
    }

    onModelLoaded(gltf) {
      this.model = gltf.scene;

      this.model.traverse((child) => {
        if (child.isMesh) {
          child.castShadow = true;
          child.receiveShadow = true;
          this.originalMaterials.set(child, child.material.clone());
        }
      });

      this.scene.add(this.model);
      this.fitCameraToObject(this.model);
      this.hideLoading();
    }

    onLoadProgress(progress) {
      if (progress.lengthComputable) {
        const percentComplete = (progress.loaded / progress.total) * 100;
        this.updateProgress(percentComplete);
      }
    }

    onLoadError(error) {
      console.error('Error loading 3D model:', error);
      this.showError();
    }

    updateProgress(percent) {
      if (this.progressBar && this.progressText) {
        this.progressBar.style.width = `${percent}%`;
        this.progressText.textContent = `${Math.round(percent)}%`;
      }
    }

    hideLoading() {
      if (this.loadingContainer) {
        this.loadingContainer.style.display = 'none';
      }
    }

    showError() {
      if (this.loadingContainer) {
        this.loadingContainer.style.display = 'none';
      }
      if (this.errorContainer) {
        this.errorContainer.classList.remove('hidden');
      }
    }

    retryLoad() {
      if (this.errorContainer) {
        this.errorContainer.classList.add('hidden');
      }
      if (this.loadingContainer) {
        this.loadingContainer.style.display = 'flex';
      }
      this.updateProgress(0);
      this.loadModel();
    }

    fitCameraToObject(object, offset = 1.4) {
      const box = new THREE.Box3().setFromObject(object);
      const size = box.getSize(new THREE.Vector3()).length();
      const center = box.getCenter(new THREE.Vector3());

      this.controls.reset();
      this.controls.target.copy(center);

      const distance = size * offset;
      this.camera.position.copy(center);
      this.camera.position.x += distance;
      this.camera.position.y += distance;
      this.camera.position.z += distance;
      this.camera.lookAt(center);

      this.initialCameraPosition = this.camera.position.clone();
      this.initialControlsTarget = this.controls.target.clone();

      this.controls.update();
    }

    onMouseClick(event) {
      if (!this.model) return;

      const rect = this.renderer.domElement.getBoundingClientRect();
      this.mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
      this.mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;

      this.raycaster.setFromCamera(this.mouse, this.camera);
      const intersects = this.raycaster.intersectObject(this.model, true);

      if (intersects.length > 0) {
        this.selectObject(intersects[0].object);
      } else {
        this.deselectObject();
      }
    }

    selectObject(object) {
      this.deselectObject();
      this.selectedObject = object;

      if (object.material) {
        const material = object.material.clone();
        material.emissive = new THREE.Color(0x444444);
        object.material = material;
      }
    }

    deselectObject() {
      if (this.selectedObject && this.originalMaterials.has(this.selectedObject)) {
        this.selectedObject.material = this.originalMaterials.get(this.selectedObject);
        this.selectedObject = null;
      }
    }

    resetCamera() {
      if (this.model) {
        this.fitCameraToObject(this.model);
      }
      this.deselectObject();
    }

    focusObject() {
      const target = this.selectedObject || this.model;
      if (target) {
        this.fitCameraToObject(target, 1.2);
      }
    }

    toggleWireframe() {
      this.isWireframe = !this.isWireframe;
      this.setWireframe(this.model, this.isWireframe);

      const btn = document.getElementById('wireframe-btn');
      btn?.classList.toggle('bg-primary', this.isWireframe);
      btn?.classList.toggle('text-white', this.isWireframe);
    }

    setWireframe(object, enabled) {
      if (!object) return;
      object.traverse((child) => {
        if (child.isMesh && child.material) {
          child.material.wireframe = enabled;
        }
      });
    }

    toggleBoundingBox() {
      this.isBBoxVisible = !this.isBBoxVisible;
      this.setBoundingBox(this.model, this.isBBoxVisible);

      const btn = document.getElementById('bbox-btn');
      btn?.classList.toggle('bg-primary', this.isBBoxVisible);
      btn?.classList.toggle('text-white', this.isBBoxVisible);
    }

    setBoundingBox(object, enabled) {
      if (this.boundingBoxHelper) {
        this.scene.remove(this.boundingBoxHelper);
        this.boundingBoxHelper = null;
      }
      if (enabled && object) {
        const box = new THREE.Box3().setFromObject(object);
        this.boundingBoxHelper = new THREE.Box3Helper(box, 0xff0000);
        this.scene.add(this.boundingBoxHelper);
      }
    }

    toggleGrid() {
      this.isGridVisible = !this.isGridVisible;
      if (this.gridHelper) this.gridHelper.visible = this.isGridVisible;
      if (this.groundPlane) this.groundPlane.visible = this.isGridVisible;

      const btn = document.getElementById('grid-btn');
      btn?.classList.toggle('bg-primary', this.isGridVisible);
      btn?.classList.toggle('text-white', this.isGridVisible);
    }

    toggleAutoRotate() {
      this.isAutoRotate = !this.isAutoRotate;
      this.controls.autoRotate = this.isAutoRotate;

      const btn = document.getElementById('autorotate-btn');
      btn?.classList.toggle('bg-primary', this.isAutoRotate);
      btn?.classList.toggle('text-white', this.isAutoRotate);
    }

    onKeyDown(event) {
      switch (event.key.toLowerCase()) {
        case 'r':
          this.resetCamera();
          break;
        case 'f':
          this.focusObject();
          break;
        case 'w':
          this.toggleWireframe();
          break;
        case 'b':
          this.toggleBoundingBox();
          break;
        case 'g':
          this.toggleGrid();
          break;
        case 'a':
          this.toggleAutoRotate();
          break;
      }
    }

    onWindowResize() {
      const container = document.getElementById('viewer');
      const width = container.clientWidth;
      const height = container.clientHeight;

      this.camera.aspect = width / height;
      this.camera.updateProjectionMatrix();
      this.renderer.setSize(width, height);
    }

    animate() {
      requestAnimationFrame(() => this.animate());
      this.controls.update();
      this.renderer.render(this.scene, this.camera);
    }
  }

  new ThreeViewer();
}

