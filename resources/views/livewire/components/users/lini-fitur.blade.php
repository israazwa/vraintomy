<div>
    {{-- The whole world belongs to you. --}}
    <section id="about-section">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-screen-xl mt-4">
        <!-- Heading -->
        <div class="text-center mb-14">
        <p class="text-white text-lg font-normal mb-3 tracking-widest uppercase">fitur</p>
        <h2 class="text-3xl lg:text-5xl font-semibold  dark:text-white max-w-2xl mx-auto">
            Fitur Utama Dalam Platform
        </h2>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 sm:gap-10 mt-10" id="features-grid">

        <!-- Card Template -->
        <div class="card opacity-0 translate-y-8 transition-all duration-700 ease-out p-6 sm:p-8 rounded-3xl  hover:scale-[1.06]  hover:bg-orange-900 text-center max-w-md mx-auto">
            <a href="/pretest" class="block">
            <div class="mx-auto mb-4 w-32 h-32">
                <img src="/clipboardcheck.svg" alt="Pretest Icon" class="w-full h-full object-contain" />
            </div>
            <h3 class="text-xl sm:text-2xl text-white font-semibold drop-shadow-md">Pretest</h3>
            <p class="text-base sm:text-lg font-normal text-white mt-2 px-4 py-3 bg-black/80 sm:bg-blue-800/10 dark:sm:bg-gray-800 rounded-lg shadow-md">
                Uji awal untuk mengukur pemahaman sebelum memulai pembelajaran.
            </p>
            </a>
        </div>

        <div class="card opacity-0 translate-y-8 transition-all duration-700 ease-out p-6 sm:p-8 rounded-3xl  hover:scale-[1.06]  hover:bg-orange-900 text-center max-w-md mx-auto">
            <a href="/otak3d" class="block">
            <div class="mx-auto mb-4 w-32 h-32">
                <img src="/cube.svg" alt="3D Model Icon" class="w-full h-full object-contain" />
            </div>
            <h3 class="text-xl sm:text-2xl text-black dark:text-white font-semibold drop-shadow-md">Model 3D Interaktif</h3>
            <p class="text-base sm:text-lg font-normal text-black/70 dark:text-white mt-2 px-4 py-3 bg-black/80 sm:bg-blue-800/10 dark:sm:bg-gray-800 rounded-lg shadow-md">
                Eksplorasi objek 3D secara langsung untuk pengalaman belajar yang lebih mendalam.
            </p>
            </a>
        </div>

        <div class="card opacity-0 translate-y-8 transition-all duration-700 ease-out p-6 sm:p-8 rounded-3xl  hover:scale-[1.06] hover:bg-orange-900 text-center max-w-md mx-auto">
            <a href="/posttest" class="block">
            <div class="mx-auto mb-4 w-32 h-32">
                <img src="/checklist.svg" alt="Posttest Icon" class="w-full h-full object-contain" />
            </div>
            <h3 class="text-xl sm:text-2xl text-black dark:text-white font-semibold drop-shadow-md">Posttest</h3>
            <p class="text-base sm:text-lg font-normal text-black/70 dark:text-white mt-2 px-4 py-3 bg-black/80 sm:bg-blue-800/10 dark:sm:bg-gray-800 rounded-lg shadow-md">
                Evaluasi akhir untuk mengukur peningkatan pemahaman setelah pembelajaran.
            </p>
            </a>
        </div>

        </div>
    </div>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @if (session('error'))
        <div 
            x-data="{ show: true, seconds: 5 }" 
            x-init="
                const timer = setInterval(() => {
                    if (seconds > 1) {
                        seconds--;
                    } else {
                        show = false;
                        clearInterval(timer);
                    }
                }, 1000);
            " 
            x-show="show"
            x-transition.opacity.duration.500ms
            class="fixed inset-0 flex items-center justify-center z-50"
        >
            <div class="bg-red-600 text-white px-6 py-4 rounded-lg shadow-xl max-w-md w-full text-center">
                <h3 class="text-lg font-semibold mb-2">Oops!</h3>
                <p class="text-justify mb-2">{{ session('error') }}</p>
                <p class="text-sm text-white/80">Menutup dalam <span x-text="seconds"></span> detik...</p>
            </div>
        </div>
    @endif

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const observer = new IntersectionObserver(
        ([entry]) => {
            if (entry.isIntersecting) {
            entry.target.classList.remove("opacity-0", "translate-y-10");
            entry.target.classList.add("opacity-100", "translate-y-0");
            observer.unobserve(entry.target); // hanya sekali tampil
            }
        },
        {
            threshold: 0.4, 
        }
        );

        const target = document.getElementById("features-grid");
        if (target) observer.observe(target);
    });
    </script>
    <script>
    const cards = document.querySelectorAll('.card');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
        if (entry.isIntersecting) {
            setTimeout(() => {
            entry.target.classList.remove('opacity-0', 'translate-y-8');
            entry.target.classList.add('opacity-100', 'translate-y-0');
            }, index * 200); 
            observer.unobserve(entry.target); 
        }
        });
    }, {
        threshold: 0.2
    });

    cards.forEach(card => {
        observer.observe(card);
    });
    </script>
</div>
