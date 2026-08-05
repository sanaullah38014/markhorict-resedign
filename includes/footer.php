        <div class="max-w-9xl mx-auto text-center"></br>
            <span class="border-2 border-black px-3 py-1 font-black text-xs uppercase bg-[#ccff00] brutal-shadow">Trusted By</span>
            <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tighter mt-4 mb-12">Affiliated and Certified From<br>Top Companies in Pakistan</h2>


            <div class="bg-black text-white border-y-4 border-black py-4 overflow-hidden flex whitespace-nowrap">
                <div id="logo-marquee-track" class="flex w-max space-x-12 uppercase font-black text-sm md:text-lg tracking-wider">
                    <!-- Set 1 -->
                    <img src="assets/img/logo/govt.pakistan.png" class="h-10 object-contain shrink-0" alt="Government of Pakistan">
                    <img src="assets/img/logo/alfalah logo.png" class="h-10 object-contain shrink-0" alt="Bank Alfalah">
                    <img src="assets/img/logo/veevo_tech.png" class="h-10 object-contain shrink-0" alt="Veevo">
                    <img src="assets/img/logo/secp.png" class="h-10 object-contain shrink-0" alt="SECP">
                    <img src="assets/img/logo/pseb logo363b.png" class="h-10 object-contain shrink-0" alt="PSEB">
                    <img src="assets/img/logo/telenor_logo.png" class="h-10 object-contain shrink-0" alt="Telenor">
                    <img src="assets/img/logo/ufone_logo.png" class="h-10 object-contain shrink-0" alt="Ufone">

                    <!-- Set 2 (exact duplicate — required for the seamless loop) -->
                    <img src="assets/img/logo/govt.pakistan.png" class="h-10 object-contain shrink-0" alt="Government of Pakistan">
                    <img src="assets/img/logo/alfalah logo.png" class="h-10 object-contain shrink-0" alt="Bank Alfalah">
                    <img src="assets/img/logo/veevo_tech.png" class="h-10 object-contain shrink-0" alt="Veevo">
                    <img src="assets/img/logo/secp.png" class="h-10 object-contain shrink-0" alt="SECP">
                    <img src="assets/img/logo/pseb logo363b.png" class="h-10 object-contain shrink-0" alt="PSEB">
                    <img src="assets/img/logo/telenor_logo.png" class="h-10 object-contain shrink-0" alt="Telenor">
                    <img src="assets/img/logo/ufone_logo.png" class="h-10 object-contain shrink-0" alt="Ufone">
                </div>
            </div>
        <div>


   <!-- Footer Section -->
    <footer class="bg-[#ccff00] border-t-4 border-black text-black pt-24 pb-12 px-6 lg:px-12 relative overflow-hidden">
        <!-- Big Decorative Watermark Background Label -->
        <div
            class="absolute right-0 bottom-0 text-[180px] md:text-[240px] font-black tracking-tighter text-black/5 leading-none select-none pointer-events-none transform translate-y-12 translate-x-12">
            MARKHOR
        </div>

        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Footer Brand Section with uploaded logo -->
            <div class="mb-8 flex items-center gap-3">
                <img src="assets/img/logo/logo2d01.png" alt="Markhor ICT Logo" class="h-14 w-auto object-contain"
                    onerror="this.onerror=null; this.style.display='none';">
            </div>

            <h2 class="text-5xl md:text-[110px] font-black uppercase tracking-tighter leading-none mb-12">
                Let's build <br /> it together.
            </h2>

            <div
                class="flex flex-col md:flex-row justify-between items-start md:items-end gap-12 pb-12 border-b-2 border-black mb-12">
                <button onclick="openModal()"
                    class="bg-black text-white px-8 py-5 text-lg md:text-xl font-bold uppercase border-2 border-black hover:bg-white hover:text-black transition-all flex items-center gap-3 brutal-shadow cursor-pointer">
                    Start a Project <i data-lucide="arrow-up-right" class="w-6 h-6"></i>
                </button>

                <div class="flex gap-8 text-lg font-black uppercase">
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer"
                        class="hover:underline">LinkedIn</a>
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer"
                        class="hover:underline">Facebook</a>
                    <a href="https://twitter.com" target="_blank" rel="noopener noreferrer"
                        class="hover:underline">Twitter</a>
                </div>
            </div>

            <div
                class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 font-semibold text-sm uppercase">
                <div class="flex flex-col gap-2 text-left">
                    <p class="font-black">Pameer Plaza, Dewanababa Road, Sawari Buner, 19230 KP</p>
                    <p class="font-bold text-neutral-800">+92 332 2855666 | info@markhorict.com</p>
                    <p class="mt-4 text-xs text-neutral-600">Copyright © 2026 Markhor ICT SMC Pvt Ltd. All rights
                        reserved.</p>
                </div>
                <div class="flex gap-6 mt-4 md:mt-0 text-xs font-bold">
                    <a href="#" class="hover:underline">Terms & Conditions</a>
                    <a href="#" class="hover:underline">Privacy Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
                    (function () {
                    const track = document.getElementById('logo-marquee-track');
                    let position = 0;
                    const speed = 0.6; // pixels moved per frame — raise to go faster, lower to slow down
                    let halfWidth = track.scrollWidth / 2; // width of ONE logo set (since track holds 2 identical sets)

                    // Recalculate on resize / image load, since scrollWidth depends on rendered image sizes
                    window.addEventListener('resize', () => {
                        halfWidth = track.scrollWidth / 2;
                    });
                    track.querySelectorAll('img').forEach(img => {
                        img.addEventListener('load', () => {
                            halfWidth = track.scrollWidth / 2;
                        });
                    });

                    function animateMarquee() {
                        position -= speed;

                        // Once we've scrolled exactly one full set's width to the left,
                        // snap back to 0 — Set 2 is visually identical to Set 1 at that point,
                        // so the reset is invisible and the scroll looks endless.
                        if (Math.abs(position) >= halfWidth) {
                            position = 0;
                        }

                        track.style.transform = `translateX(${position}px)`;

                        // This recursive call is the "infinite loop" — it just hands control
                        // back to the browser between frames instead of blocking, like a
                        // while(true) would.
                        requestAnimationFrame(animateMarquee);
                    }

                    requestAnimationFrame(animateMarquee);
                })();


        const mobileToggleBtn = document.getElementById('mobile-menu-toggle');
        const mobileOverlay = document.getElementById('mobile-menu-overlay');
        const menuIcon = document.getElementById('menu-icon');

        function toggleMobileNav() {
            const isHidden = mobileOverlay.classList.contains('hidden');
            if (isHidden) {
                mobileOverlay.classList.remove('hidden');
                menuIcon.setAttribute('data-lucide', 'x');
            } else {
                mobileOverlay.classList.add('hidden');
                menuIcon.setAttribute('data-lucide', 'menu');
            }
            lucide.createIcons();
        }
        mobileToggleBtn.addEventListener('click', toggleMobileNav);
        document.querySelectorAll('#mobile-menu-overlay a').forEach(a => a.addEventListener('click', toggleMobileNav));

        window.onload = function () {
            lucide.createIcons();
        };
    </script>
    <?php if (!empty($extraScript)) { echo $extraScript; } ?>
</body>

</html>
