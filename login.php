<?php
$pageTitle  = 'Client Login | Markhor ICT | The Leading IT Company in Buner KP';
$activePage = 'login';
include __DIR__ . '/includes/header.php';
?>

    <section class="pt-32 pb-24 px-6 lg:px-12 min-h-screen flex items-center">
        <div class="max-w-6xl mx-auto w-full grid grid-cols-1 lg:grid-cols-2 border-4 border-black brutal-shadow-xl bg-white overflow-hidden">
            <!-- Left: Form -->
            <div class="p-8 md:p-14">
                <span class="border-2 border-black px-3 py-1 font-black text-xs uppercase bg-[#ccff00] brutal-shadow">Client Login</span>
                <h1 class="text-3xl md:text-4xl font-black uppercase tracking-tighter mt-4 mb-2">Welcome Back</h1>
                <p class="font-semibold text-neutral-600 mb-8">👋 Please enter your details to sign in.</p>
                <form class="space-y-5" onsubmit="return handleLogin(event)">
                    <div>
                        <label class="block text-xs font-black uppercase tracking-wider mb-2">Email / Username</label>
                        <input type="text" required placeholder="eg. you@domain.com"
                            class="w-full bg-[#f9f9f9] border-2 border-black p-3 font-bold focus:bg-[#ccff00] focus:text-black outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-wider mb-2">Password</label>
                        <input type="password" required placeholder="••••••••"
                            class="w-full bg-[#f9f9f9] border-2 border-black p-3 font-bold focus:bg-[#ccff00] focus:text-black outline-none transition-all">
                    </div>
                    <div class="flex justify-between items-center text-xs font-bold">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" class="w-4 h-4 border-2 border-black"> Remember for 30 days
                        </label>
                        <a href="#" class="hover:underline">Forgot Password?</a>
                    </div>
                    <button type="submit"
                        class="w-full bg-black text-white font-black uppercase p-4 border-2 border-black tracking-wider hover:bg-[#ccff00] hover:text-black active:scale-95 transition-all cursor-pointer">
                        Sign In
                    </button>
                </form>
                <p class="text-sm font-semibold text-neutral-600 mt-6">Don't have an account?
                    <a href="register.php" class="font-black text-black hover:underline">Sign up for free</a>
                </p>

            </div>
            <!-- Right: Brand Panel -->
            <div class="hidden lg:flex flex-col justify-center items-start bg-black text-white p-14 relative overflow-hidden">
                <div class="absolute right-0 bottom-0 text-[140px] font-black tracking-tighter text-white/5 leading-none select-none pointer-events-none translate-x-8 translate-y-8">M</div>
                <span class="border-2 border-[#ccff00] px-3 py-1 font-black text-xs uppercase text-[#ccff00] bg-neutral-900 brutal-shadow mb-6 relative z-10">Client Portal</span>
                <h2 class="text-4xl xl:text-5xl font-black uppercase tracking-tighter leading-[0.95] relative z-10">
                    Welcome to a<br>New Experience<br><span class="text-[#ccff00]">Markhor ICT</span>
                </h2>
                <p class="text-neutral-400 font-semibold mt-6 relative z-10">Manage your domains, hosting, and
                    projects from one secure dashboard.</p>
            </div>
        </div>
    </section>


<?php
$extraScript = <<<'HTML'
<script>
        function handleLogin(e) {
            e.preventDefault();
            alert("Login is not connected to a backend in this preview.");
            return false;
        }
    </script>
HTML;
include __DIR__ . '/includes/footer.php';
