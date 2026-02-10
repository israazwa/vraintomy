<x-app-layout>
    <livewire:layout.navigation />
    <div class="mt-14"></div>
    <livewire:components.users.nav-materi />

    <!-- Section utama: Model 3D + Modul -->
    <section class="flex flex-col md:flex-row gap-6 p-4 md:p-6 max-w-screen-xl mx-auto">
        <div class="w-full md:w-[70%] min-h-[400px] h-auto md:h-auto relative bg-white rounded-lg shadow overflow-hidden">
        <!-- Loading Overlay -->
        <div id="model-loading"
            class="absolute inset-0 flex flex-col items-center justify-center bg-gray-800 bg-opacity-90 z-10 text-white space-y-4 p-6 text-center">
            <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
            <p class="text-sm md:text-base font-medium max-w-md">
            Model AR sedang disiapkan dan mungkin membutuhkan waktu lebih lama untuk dimuat sepenuhnya.<br>
            Mohon tunggu...
            </p>
        </div>

        <!-- Model Viewer Full Width -->
       <div class="relative">
        <model-viewer
            id="brainModel1"
            src="/cerebellum.glb"
            alt="3D Model"
            auto-rotate
            camera-controls
            ar
            shadow-intensity="2"
            class="w-full h-[400px] md:h-[620px] rounded-lg"
            light-intensity="0.1">
        </model-viewer>

        <!-- Tombol toggle -->
        <button 
            id="toggleScrollBtn" 
            class="absolute top-2 right-2 bg-gray-300 text-gray-700 px-3 py-1 rounded">
            Disable movement
        </button>
    </div>

    <script>
        const modelViewer = document.getElementById('brainModel1');
        const toggleBtn = document.getElementById('toggleScrollBtn');

        let scrollEnabled = true;

        toggleBtn.addEventListener('click', () => {
            scrollEnabled = !scrollEnabled;

            if (scrollEnabled) {
                modelViewer.setAttribute('camera-controls', '');
                toggleBtn.textContent = 'Disable movement';
            } else {
                modelViewer.removeAttribute('camera-controls');
                toggleBtn.textContent = 'Enable movement';
            }
        });
    </script>
        </div>

        <div class="w-full md:w-[30%] h-auto md:h-full overflow-y-auto bg-white rounded-lg shadow p-6">
            <div class="bg-white rounded-lg">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
            <div class="text-xl text-center text-black font-bold mb-3">MODUL</div>
            <div class="flex flex-col items-center space-y-4">
            <div class="relative">
                <button onclick="toggleFullView()" id="fullViewBtn"
                class="hover:text-black/80 hover:cursor-nesw-resize absolute top-2 right-2 flex items-center gap-2 bg-transparent text-pink-700/50 px-4 py-2 rounded-md shadow-lg hover:bg-black/30 active:scale-95 transition duration-200 z-20">
                <svg id="fullViewIcon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4 4h6v2H6v4H4V4zm10 0h6v6h-2V6h-4V4zm6 10v6h-6v-2h4v-4h2zm-10 6H4v-6h2v4h4v2z" />
                </svg>
                <span id="fullViewLabel" class="text-sm font-medium hover:cursor-nesw-resize">Full View</span>
                </button>
                <canvas id="pdf-canvas" class="w-full  rounded shadow"></canvas>
            </div>
            <div class="flex justify-center gap-4 mt-6 w-full">
                <!-- Previous Button -->
                <button onclick="prevPage()"
                class="hover:cursor-pointer flex items-center gap-2 bg-gray-800 text-white px-5 py-2 h-12 rounded-lg shadow hover:bg-gray-700 transition duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                <span class="text-sm font-medium">Previous</span>
                </button>
                <!-- Next Button -->
                <button onclick="nextPage()"
                class="flex hover:cursor-pointer items-center gap-2 bg-gray-800 text-white px-5 py-2 h-12 rounded-lg shadow hover:bg-gray-700 transition duration-200">
                <span class="text-sm font-medium">Next</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
                </button>
            </div>
            <p class="text-sm text-gray-600">Page: <span id="page-num"></span> / <span id="page-count"></span></p>
            </div>
            </div>
        </div>
        </section>

    <livewire:components.users.breadcrumps-materi />
    <livewire:components.users.chatbot />
    <livewire:layout.footer />

    <!-- Scripts -->
    <script>
        let pdfDoc = null,
            pageNum = 1,
            canvas = document.getElementById('pdf-canvas'),
            ctx = canvas.getContext('2d');

        const savedPage = parseInt(localStorage.getItem('lastPdfPage'));
        if (savedPage && !isNaN(savedPage)) {
            pageNum = savedPage;
        }

        pdfjsLib.getDocument('/MODULVRAINTOMY.pdf').promise.then(function(pdf) {
            pdfDoc = pdf;
            document.getElementById('page-count').textContent = pdf.numPages;

            if (pageNum > pdf.numPages) pageNum = 1;
            renderPage(pageNum);
        });

        function renderPage(num) {
            pdfDoc.getPage(num).then(function(page) {
                const viewport = page.getViewport({ scale: 1 });
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                const renderContext = {
                    canvasContext: ctx,
                    viewport: viewport
                };
                page.render(renderContext);

                document.getElementById('page-num').textContent = num;
                localStorage.setItem('lastPdfPage', num);
            });
        }

        function nextPage() {
            if (pageNum >= pdfDoc.numPages) return;
            pageNum++;
            renderPage(pageNum);
        }

        function prevPage() {
            if (pageNum <= 1) return;
            pageNum--;
            renderPage(pageNum);
        }

        function printPDF() {
            const pdfUrl = '/MODULVRAINTOMY.pdf';
            const isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);

            if (isMobile) {
                window.open(pdfUrl, '_blank');
            } else {
                const iframe = document.createElement('iframe');
                iframe.style.display = 'none';
                iframe.src = pdfUrl;
                document.body.appendChild(iframe);
                iframe.onload = function() {
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                };
            }
        }

        function toggleFullView() {
            const canvas = document.getElementById('pdf-canvas');
            if (canvas.requestFullscreen) {
                canvas.requestFullscreen();
            } else if (canvas.webkitRequestFullscreen) {
                canvas.webkitRequestFullscreen();
            } else if (canvas.msRequestFullscreen) {
                canvas.msRequestFullscreen();
            }
        }
    </script>
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', function () {
        const modelViewer = document.getElementById('brainModel1');
        const loader = document.getElementById('model-loading');

        modelViewer.addEventListener('poster-dismissed', () => {
            loader.style.display = 'none';
            });

            // Optional: fallback jika model gagal dimuat
            modelViewer.addEventListener('error', () => {
                loader.innerHTML = '<p class="text-red-500">Gagal memuat model AR. Silakan periksa koneksi atau file .glb.</p>';
            });
        });
    </script>
    
    
</x-app-layout>