<?php
/**
 * Shared header include for Markhor ICT.
 * Expects (optionally) these variables to be set before including this file:
 *   $pageTitle   - string, the <title> content
 *   $activePage  - string, one of: home, about, signature, domains, hosting, contact, login (for nav highlighting)
 */
if (!isset($pageTitle))  { $pageTitle = 'Markhor ICT - Customer Satisfaction & Innovation'; }
if (!isset($activePage)) { $activePage = ''; }

function nav_link_class($page, $activePage) {
    return $page === $activePage
        ? 'border-b-2 border-black'
        : 'border-b-2 border-transparent hover:border-black';
}

$remediesActive = in_array($activePage, ['domains', 'hosting'], true)
    ? 'border-b-2 border-black'
    : 'border-b-2 border-transparent group-hover:border-black';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="icon" type="image/png" href="assets/img/logo/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        ::selection {
            background-color: #ccff00;
            color: #000000;
        }

        .brutal-shadow {
            box-shadow: 4px 4px 0px 0px rgba(0, 0, 0, 1);
        }

        .brutal-shadow-lg {
            box-shadow: 8px 8px 0px 0px rgba(0, 0, 0, 1);
        }

        .brutal-shadow-xl {
            box-shadow: 12px 12px 0px 0px rgba(0, 0, 0, 1);
        }

        .hover-brutal {
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .hover-brutal:hover {
            transform: translate(-6px, -6px);
            box-shadow: 12px 12px 0px 0px rgba(0, 0, 0, 1);
        }

        .active-brutal:active {
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0px 0px rgba(0, 0, 0, 1);
        }

        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }

        .animate-marquee {
            animation: marquee 30s linear infinite;
        }



        @keyframes marquee {
            0% { transform: translateX(-50%); }
            100% { transform: translateX(0%); }
        }

        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }

        .animate-marquee {
            animation: marquee 30s linear infinite;
        }
    </style>
    <?php if (!empty($extraHead)) { echo $extraHead; } ?>
</head>

<body class="min-h-screen bg-[#f9f9f9] text-[#111111] overflow-x-hidden">

    <!-- Navigation Bar -->
    <nav
        class="fixed top-0 w-full bg-[#f9f9f9]/95 backdrop-blur-md z-50 border-b-4 border-black flex justify-between items-center px-6 py-4 lg:px-12 transition-all">
        <a href="index.php" class="flex items-center gap-3 select-none">
            <img src="assets/img/logo/logo16fc1.png" alt="Markhor ICT Logo"
                class="h-10 md:h-12 w-auto object-contain hover:scale-105 transition-transform"
                onerror="this.onerror=null; this.outerHTML='<span class=\'w-8 h-8 bg-black flex items-center justify-center text-[#ccff00] font-black text-xs border border-white\'>M</span><span class=\'text-2xl font-black tracking-tighter uppercase\'>Markhor ICT</span>';">
            <span class="text-2xl font-black tracking-tighter uppercase hidden sm:inline-block">Markhor ICT</span>
        </a>

        <div class="hidden lg:flex items-center gap-8 font-bold text-sm uppercase tracking-wider">
            <a href="index.php" class="hover:text-[#666666] <?php echo nav_link_class('home', $activePage); ?> py-1 transition-all">Home</a>
            <a href="about.php" class="hover:text-[#666666] <?php echo nav_link_class('about', $activePage); ?> py-1 transition-all">Our Background</a>
            <a href="signature.php" class="hover:text-[#666666] <?php echo nav_link_class('signature', $activePage); ?> py-1 transition-all">Signature Selections</a>
            <div class="relative group py-1">
                <a href="#" class="hover:text-[#666666] <?php echo $remediesActive; ?> py-1 transition-all flex items-center gap-1">
                    Our Remedies
                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                </a>
                <div class="absolute left-0 top-full pt-2 hidden group-hover:block min-w-[200px] z-50">
                    <div class="bg-white border-4 border-black brutal-shadow flex flex-col">
                        <a href="domains.php" class="px-5 py-3 font-black uppercase text-xs hover:bg-[#ccff00] border-d-2 border-black transition-colors">Domains</a>
                        <a href="hosting.php" class="px-5 py-3 font-black uppercase text-xs hover:bg-[#ccff00] border-d-2 border-black transition-colors">Hostings</a>
                        <a href="index.php" class="px-5 py-3 font-black uppercase text-xs hover:bg-[#ccff00] border-d-2 border-black transition-colors">RPs</a>
                        <a href="index.php" class="px-5 py-3 font-black uppercase text-xs hover:bg-[#ccff00] border-d-2 border-black transition-colors">Sms</a>
                        <a href="index.php" class="px-5 py-3 font-black uppercase text-xs hover:bg-[#ccff00] border-d-2 border-black transition-colors">Radio Streamings</a>
                    
                    </div>
                </div>
            </div>
            <a href="contact.php" class="hover:text-[#666666] <?php echo nav_link_class('contact', $activePage); ?> py-1 transition-all">Contact</a>
        </div>

        <div class="hidden lg:block">
            <a href="login.php"
                class="inline-block bg-black text-white px-6 py-3 font-bold border-2 border-black hover:bg-[#ccff00] hover:text-black hover:-translate-y-1 hover:shadow-[4px_4px_0px_rgba(0,0,0,1)] active:translate-y-0 active:shadow-none transition-all cursor-pointer">
                Dashboard
            </a>
        </div>

        <button id="mobile-menu-toggle"
            class="lg:hidden p-2 border-2 border-black bg-white rounded-none brutal-shadow hover-brutal transition-all cursor-pointer"
            aria-label="Toggle menu">
            <i data-lucide="menu" id="menu-icon" class="w-6 h-6"></i>
        </button>
    </nav>

    <!-- Mobile Navigation Overlay -->
    <div id="mobile-menu-overlay"
        class="fixed inset-0 top-[78px] bg-[#f9f9f9] z-40 p-6 flex flex-col gap-6 font-black text-2xl uppercase tracking-tighter border-t-2 border-black hidden transition-all overflow-y-auto">
        <a href="index.php" class="border-b-2 border-black pb-4 hover:bg-[#ccff00] p-2">Home</a>
        <a href="about.php" class="border-b-2 border-black pb-4 hover:bg-[#ccff00] p-2">Our Background</a>
        <a href="signature.php" class="border-b-2 border-black pb-4 hover:bg-[#ccff00] p-2">Signature Selections</a>
        <a href="domains.php" class="border-b-2 border-black pb-4 hover:bg-[#ccff00] p-2">Domains</a>
        <a href="hosting.php" class="border-b-2 border-black pb-4 hover:bg-[#ccff00] p-2">Hostings</a>
        <a href="contact.php" class="border-b-2 border-black pb-4 hover:bg-[#ccff00] p-2">Contact</a>
        <a href="login.php"
            class="bg-[#ccff00] text-black px-6 py-4 border-4 border-black mt-auto uppercase text-xl brutal-shadow font-bold hover:bg-black hover:text-white transition-colors cursor-pointer text-center">
            Dashboard
        </a>
    </div>
