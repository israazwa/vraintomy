<div>
    {{-- Care about people's approval and you will be their prisoner. --}}
    <section class="relative opacity-0 translate-y-10 transition-all duration-1000 ease-out mt-4" id="cook-section">
    <div class="container mx-auto lg:max-w-screen-xl md:max-w-screen-md">
        <div class="absolute bottom-[-18%] hidden lg:block justify-start noselect">
        <img src="/otak.png" alt="image" width="463" height="622" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 my-16 gap-5 px-4">
    <div class="col-span-6 flex justify-center lg:justify-start">
    <img src="/otak.png" alt="nothing" class="max-w-full h-auto block lg:hidden" />
    </div>
        <div class="col-span-6 flex flex-col justify-center">
            <p class="text-gray-50 text-lg font-normal mb-3 tracking-widest uppercase text-start">
            VRaintomy
            </p>
            <h2 class="text-3xl lg:text-5xl font-semibold text-black dark:text-white text-start">
            Virtual Reality Brain Anatomy
            </h2>
            <p class="text-black/50 dark:text-white/50 md:text-lg font-normal mb-10 mt-5 text-justify">
            VRaintomy adalah platform edukasi interaktif yang memperkenalkan anatomi otak secara virtual. Dengan fokus pada otak kanan, otak kiri, dan cerebellum, kami 
            menghadirkan pengalaman belajar 3D yang intuitif, visual, dan mudah dipahami.
            </p>
        </div>
        </div>
    </div>
    </section>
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
</div>
