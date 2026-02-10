<div>
    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
  <section id="home-section bg-gray-700">
   <div class="container mx-auto lg:max-w-screen-xl md:max-w-screen-md px-4 pt-14 lg:pt-4">
      <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-8">

        <!-- Left Content -->
        <div class="col-span-12 lg:col-span-6 noselect">
          <h1 class="text-4xl lg:text-7xl font-semibold mb-5 text-black dark:text-white text-center lg:text-start">
           Virtual Reality <br> Brain Anatomy 
          </h1>
          <p class="text-black/55 dark:text-white/50 text-lg font-normal mb-10 text-center lg:text-start">
            Selamat datang <span class="font-semibold text-primary"><?= $nama; ?></span> di platform <br> edukasi 3D otak manusia.
          </p>
          <div class="flex flex-col md:flex-row items-center justify-center lg:justify-start gap-4">
            <a href="/pretest"
              class="text-xl font-medium rounded-full border-green-500 text-green-500 py-4 px-6 bg-primary border border-primary hover:bg-transparent hover:text-orange-600 hover:border-orange-600 w-full md:w-auto text-center">
              Pretest Now!
            </a>
            <a href="/otak3d"
              class="text-xl font-medium rounded-full text-white py-4 px-6 border border-primary hover:bg-primary hover:text-pink-600 hover:border-pink-600 w-full md:w-auto text-center">
              3D Brain Model
            </a>
          </div>
        </div>
        <!-- Right 3D Model -->
        <div class="col-span-12 lg:col-span-6 flex justify-center relative">
          <!-- Spinner -->
          <div id="model-loading" class="absolute inset-0 flex items-center justify-center bg-gray-800 z-10">
            <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-primary"></div>
          </div>

          <!-- Model Viewer -->
          <model-viewer
            id="brainModel"
            src="/otakkanan.glb"
            alt="3D Model"
            auto-rotate
            ar
            shadow-intensity="2"
            style="width: 100%; max-width: 463px; height: 622px;"
            light-intensity="0.1">
          </model-viewer>

          <!-- Toggle Button positioned inside 3D area -->
          <button id="toggleControls"
                  class="absolute top-4 right-4 px-3 py-2 text-white text-sm rounded-md shadow-md">
            Enable Controls
          </button>
        </div>

      </div>
    </div>
  </section>

  <!-- Model Viewer Script -->
  <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
  <!-- Scroll Reveal -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cookSection = document.getElementById("cook-section");

    const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          cookSection.classList.remove("opacity-0", "translate-y-10");
          cookSection.classList.add("opacity-100", "translate-y-0");
          observer.unobserve(cookSection);
        }
      },
      { threshold: 0.3 }
    );

    if (cookSection) observer.observe(cookSection);
  });
</script>
<script>
  window.addEventListener('DOMContentLoaded', function () {
    const modelViewer = document.getElementById('brainModel');
    const loader = document.getElementById('model-loading');

    modelViewer.addEventListener('load', () => {
      loader.style.display = 'none';
    });
  });
</script>
<script>
  const toggleBtn = document.getElementById("toggleControls");
  const brainModel = document.getElementById("brainModel");
  let controlsEnabled = false;

  toggleBtn.addEventListener("click", () => {
    if (!controlsEnabled) {
      brainModel.setAttribute("camera-controls", "");
      brainModel.setAttribute("interaction-prompt", "auto");
      toggleBtn.textContent = "Disable Control";
      controlsEnabled = true;
    } else {
      brainModel.removeAttribute("camera-controls");
      brainModel.setAttribute("interaction-prompt", "none");
      toggleBtn.textContent = "Enable Control";
      controlsEnabled = false;
    }
  });
</script>


</div>
