<?php
$pageTitle  = 'Contact Us | Markhor ICT | The Leading IT Company in Buner KP';
$activePage = 'contact';
include __DIR__ . '/includes/header.php';
?>

    <header class="pt-36 pb-16 px-6 lg:px-12 lg:pt-48 lg:pb-20 flex flex-col items-start max-w-7xl mx-auto">
        <div
            class="inline-block border-2 border-black px-4 py-1.5 mb-8 text-xs font-black bg-[#ccff00] uppercase tracking-widest brutal-shadow">
            Let's Talk
        </div>
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-black uppercase leading-[0.9] tracking-tighter max-w-5xl select-none">
            Get In <span class="text-transparent bg-clip-text bg-gradient-to-r from-black to-neutral-600" style="-webkit-text-stroke: 2px black;">Touch</span>
        </h1>
        <p class="text-lg md:text-xl font-semibold text-neutral-800 max-w-2xl leading-relaxed border-l-4 border-black pl-4 mt-8">Have a question or a project in mind? Our team responds within 4-8 hours.</p>
    </header>

    <section class="px-6 lg:px-12 max-w-7xl mx-auto pb-24 grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Offices & Connect -->
        <div class="flex flex-col gap-6">
            <div class="bg-white border-4 border-black p-8 brutal-shadow">
                <div class="flex items-center gap-3 mb-3">
                    <i data-lucide="map-pin" class="w-6 h-6"></i>
                    <h3 class="text-2xl font-black uppercase tracking-tight">Buner Office</h3>
                </div>
                <p class="font-semibold text-neutral-700">First Floor, Office 1-5, Pameer Plaza, Dewanababa Road,
                    Sawari, Buner, KP, Pakistan</p>
            </div>
            <div class="bg-white border-4 border-black p-8 brutal-shadow">
                <div class="flex items-center gap-3 mb-3">
                    <i data-lucide="map-pin" class="w-6 h-6"></i>
                    <h3 class="text-2xl font-black uppercase tracking-tight">Islamabad Office</h3>
                </div>
                <p class="font-semibold text-neutral-700">Office 110, First Floor, J7 Mall, D-17/2, Islamabad</p>
            </div>
            <div class="bg-black text-white border-4 border-black p-8 brutal-shadow">
                <div class="flex items-center gap-3 mb-3">
                    <i data-lucide="zap" class="w-6 h-6 text-[#ccff00]"></i>
                    <h3 class="text-2xl font-black uppercase tracking-tight">Connect</h3>
                </div>
                <p class="font-bold text-lg"><a href="mailto:info@markhorict.com" class="hover:text-[#ccff00]">info@markhorict.com</a></p>
                <p class="font-bold text-lg mt-1"><a href="tel:+92335 2855666" class="hover:text-[#ccff00]">+92 335 28 55 666</a></p>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="bg-white border-4 border-black p-8 md:p-10 brutal-shadow-lg">
            <span class="border-2 border-black px-3 py-1 font-black text-xs uppercase bg-[#ccff00] brutal-shadow">Responds
                in 4-8 hours</span>
            <h2 class="text-3xl md:text-4xl font-black uppercase tracking-tighter mt-4 mb-6">Do you have a
                question? Contact us</h2>
            <form id="contact-form" class="space-y-4" onsubmit="return handleContactSubmit(event)">
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider mb-2">Full Name *</label>
                    <input type="text" required placeholder="eg. Bilal Ahmad"
                        class="w-full bg-[#f9f9f9] border-2 border-black p-3 font-bold focus:bg-[#ccff00] focus:text-black outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider mb-2">Email Address *</label>
                    <input type="email" required placeholder="eg. you@domain.com"
                        class="w-full bg-[#f9f9f9] border-2 border-black p-3 font-bold focus:bg-[#ccff00] focus:text-black outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider mb-2">Message *</label>
                    <textarea rows="4" required placeholder="Tell us about your project..."
                        class="w-full bg-[#f9f9f9] border-2 border-black p-3 font-bold focus:bg-[#ccff00] focus:text-black outline-none transition-all resize-none"></textarea>
                </div>
                <button type="submit"
                    class="w-full bg-black text-white font-black uppercase p-4 border-2 border-black tracking-wider hover:bg-[#ccff00] hover:text-black active:scale-95 transition-all cursor-pointer">
                    Submit Here
                </button>
            </form>
        </div>
    </section>


<?php
$extraScript = <<<'HTML'
<script>
        function handleContactSubmit(e) {
            e.preventDefault();
            alert("Thanks! Your message has been received. We'll be in touch within 4-8 hours.");
            e.target.reset();
            return false;
        }
    </script>
HTML;
include __DIR__ . '/includes/footer.php';
