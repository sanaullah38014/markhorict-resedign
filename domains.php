<?php
$pageTitle  = 'Domain | Markhor ICT | The Leading IT Company in Buner KP';
$activePage = 'domains';
include __DIR__ . '/includes/header.php';
?>

    <header class="pt-36 pb-16 px-6 lg:px-12 lg:pt-48 lg:pb-20 flex flex-col items-start max-w-7xl mx-auto">
        <div
            class="inline-block border-2 border-black px-4 py-1.5 mb-8 text-xs font-black bg-[#ccff00] uppercase tracking-widest brutal-shadow">
            Own Your Name Online
        </div>
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-black uppercase leading-[0.9] tracking-tighter max-w-5xl select-none">
            Search Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-black to-neutral-600" style="-webkit-text-stroke: 2px black;">Domain</span>
        </h1>
        <p class="text-lg md:text-xl font-semibold text-neutral-800 max-w-2xl leading-relaxed border-l-4 border-black pl-4 mt-8">Find and register the perfect domain name for your business, brand, or next big idea.</p>
    </header>

    <section class="px-6 lg:px-12 max-w-5xl mx-auto pb-24">
        <div class="bg-white border-4 border-black p-8 md:p-10 brutal-shadow-lg">
            <form class="flex flex-col md:flex-row gap-4" onsubmit="return handleDomainSearch(event)">
                <input type="text" id="domain-search-input" placeholder="yourbrandname"
                    class="flex-1 bg-[#f9f9f9] border-2 border-black p-4 font-bold text-lg focus:bg-[#ccff00] focus:text-black outline-none transition-all">
                <select id="domain-tld"
                    class="bg-[#f9f9f9] border-2 border-black p-4 font-bold text-lg focus:bg-[#ccff00] outline-none transition-all">
                    <option>.com</option>
                    <option>.net</option>
                    <option>.org</option>
                    <option>.pk</option>
                    <option>.com.pk</option>
                    <option>.io</option>
                </select>
                <button type="submit"
                    class="bg-black text-white px-8 py-4 font-black uppercase border-2 border-black hover:bg-[#ccff00] hover:text-black hover:-translate-y-1 hover:shadow-[4px_4px_0px_rgba(0,0,0,1)] active:translate-y-0 active:shadow-none transition-all cursor-pointer flex items-center justify-center gap-2">
                    <i data-lucide="search" class="w-5 h-5"></i> Search
                </button>
            </form>
            <p id="domain-result" class="mt-6 font-bold text-lg hidden"></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
            <div class="bg-white border-4 border-black p-6 brutal-shadow hover-brutal transition-all text-center">
                <i data-lucide="shield-check" class="w-10 h-10 mx-auto mb-3"></i>
                <h3 class="font-black uppercase">Free WHOIS Privacy</h3>
            </div>
            <div class="bg-white border-4 border-black p-6 brutal-shadow hover-brutal transition-all text-center">
                <i data-lucide="server" class="w-10 h-10 mx-auto mb-3"></i>
                <h3 class="font-black uppercase">Free DNS Management</h3>
            </div>
            <div class="bg-white border-4 border-black p-6 brutal-shadow hover-brutal transition-all text-center">
                <i data-lucide="headphones" class="w-10 h-10 mx-auto mb-3"></i>
                <h3 class="font-black uppercase">24/7 Support</h3>
            </div>
        </div>
    </section>


<?php
$extraScript = <<<'HTML'
<script>
        function handleDomainSearch(e) {
            e.preventDefault();
            const name = document.getElementById('domain-search-input').value.trim();
            const tld = document.getElementById('domain-tld').value;
            const result = document.getElementById('domain-result');
            if (!name) return false;
            result.textContent = `Great news! ${name}${tld} looks available. Contact us to register it today.`;
            result.classList.remove('hidden');
            return false;
        }
    </script>
HTML;
include __DIR__ . '/includes/footer.php';
