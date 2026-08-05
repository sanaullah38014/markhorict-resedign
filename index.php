<?php
$pageTitle  = 'Markhor ICT - Customer Satisfaction & Innovation';
$activePage = 'home';
include __DIR__ . '/includes/header.php';
?>

    <!-- Hero Section -->
<header class="pt-36 pb-20 px-6 lg:px-12 lg:pt-48 lg:pb-32 flex flex-col items-start max-w-7xl mx-auto">
        <div
            class="inline-block border-2 border-black px-4 py-1.5 mb-8 text-xs font-black bg-[#ccff00] uppercase tracking-widest brutal-shadow">
            Markhor ICT in Buner KP Since 2008
        </div>
        <h1 class="text-4xl md:text-6xl lg:text-[70px] font-black uppercase leading-[0.80] tracking-tighter mb-8 max-w-6xl select-none">
            Where Customer satisfaction and
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-black to-neutral-600"
                style="-webkit-text-stroke: 2px black;">
                Innovation Meet for
                <span class="text-transparent bg-clip-text bg-[#ccff00] from-black to-neutral-600" id="typewriter-word">Success</span><span id="typewriter-cursor" class="inline-block w-[3px] md:w-[6px] bg-black align-middle animate-pulse">&nbsp;</span>
            </span>
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 w-full mt-12 items-end">
            <p
                class="text-lg md:text-2xl font-semibold text-neutral-800 max-w-xl leading-relaxed border-l-4 border-black pl-4">
                Empowering businesses with innovative digital solutions. Driving success through customer-centric excellence.
            </p>
            <div class="flex justify-start md:justify-end">
                <a href="domains.php"
                    class="flex items-center gap-3 text-xl md:text-3xl font-black uppercase border-b-4 border-black pb-2 hover:text-[#ccff00] hover:border-[#ccff00] transition-all group cursor-pointer">
                    Search for a Domain
                    <i data-lucide="arrow-up-right"
                        class="w-8 h-8 group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
                </a>
            </div>
        </div>
    </header>
    <!-- Infinite Marquee Section -->
    <div class="bg-black text-white border-y-4 border-black py-4 overflow-hidden flex whitespace-nowrap">
        <div class="flex space-x-12 animate-marquee uppercase font-black text-sm md:text-lg tracking-wider">
            <span>• WEB DEVELOPMENT</span><span>• MOBILE COACH APP EXPERTS</span><span>• SEO SYSTEMS</span><span>•
                DIGITAL STRATEGY</span><span>• IoT SYSTEMS</span><span>• QUALITY ASSURANCE</span>
            <span>• WEB DEVELOPMENT</span><span>• MOBILE COACH APP EXPERTS</span><span>• SEO SYSTEMS</span><span>•
                DIGITAL STRATEGY</span><span>• IoT SYSTEMS</span><span>• QUALITY ASSURANCE</span>
        </div>
    </div>

    <!-- Metrics Section -->
    <section id="metrics"
        class="border-b-4 border-black bg-white grid grid-cols-1 md:grid-cols-3 divide-y-4 md:divide-y-0 md:divide-x-4 divide-black">
        <div class="p-8 lg:p-12 hover:bg-[#ccff00] transition-colors cursor-default group">
            <div
                class="text-6xl lg:text-8xl font-black tracking-tighter mb-2 group-hover:scale-105 transition-transform origin-left">
                400+</div>
            <div class="text-sm font-black uppercase tracking-wider text-neutral-600">Websites Delivered</div>
        </div>
        <div class="p-8 lg:p-12 hover:bg-[#ccff00] transition-colors cursor-default group">
            <div
                class="text-6xl lg:text-8xl font-black tracking-tighter mb-2 group-hover:scale-105 transition-transform origin-left">
                100+</div>
            <div class="text-sm font-black uppercase tracking-wider text-neutral-600">Desktop Apps</div>
        </div>
        <div class="p-8 lg:p-12 hover:bg-[#ccff00] transition-colors cursor-default group">
            <div
                class="text-6xl lg:text-8xl font-black tracking-tighter mb-2 group-hover:scale-105 transition-transform origin-left">
                80+</div>
            <div class="text-sm font-black uppercase tracking-wider text-neutral-600">Mobile Apps</div>
        </div>
    </section>

    <!-- Services Section with Premium Interactive Neo-Brutalist Tabs -->
    <section id="services" class="py-24 px-6 lg:px-12 max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start mb-16 gap-8">
            <div>
                <span
                    class="border-2 border-black px-3 py-1 font-black text-xs uppercase bg-[#ccff00] brutal-shadow">Solutions
                    Portfolio</span>
                <h2 class="text-5xl md:text-7xl font-black uppercase tracking-tighter mt-4">Here are our
working & steps
to organize our
projects.</h2>
            </div>
            <p class="text-xl max-w-md font-medium text-neutral-600 pt-[45px]">
                We believe that we can provide the required solutions within a short response time. The implementation methodology to be adopted for all the application modules to be implemented would be followed by the principle of AGILE Methodology, provides opportunities to assess the direction throughout the development lifecycle. .
            </p>
        </div>

        <!-- Interactive Tab Workspace -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Side Segment Selectors -->
            <div class="lg:col-span-4 flex flex-col gap-4" id="tab-selectors-container">
                <!-- Toggled buttons populated via JS with active high-contrast states -->
            </div>

            <!-- Right Side Preview Screen -->
            <div class="lg:col-span-8 bg-white border-4 border-black p-6 md:p-10 brutal-shadow-lg"
                id="tab-preview-screen">
                <!-- Dynamic active contents with 'display: flex; align-items: center;' parent container loaded below -->
            </div>
        </div>
    </section>

    <!-- Process Section with Column Process Steps -->
    <section id="process" class="bg-black text-white py-24 px-6 lg:px-12 border-t-4 border-black">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col lg:flex-row justify-between items-start mb-16 gap-8">
                <div>
                    <span
                        class="border-2 border-[#ccff00] px-3 py-1 font-black text-xs uppercase text-[#ccff00] brutal-shadow bg-neutral-900">How
                        we deliver</span>
                    <h2 class="text-5xl md:text-7xl font-black uppercase tracking-tighter mt-4">Our Process</h2>
                </div>
                <p class="text-lg max-w-md font-bold text-neutral-400 pt-[30px]">
                    Transparent, milestone-centric delivery cycle. No guesswork, just pure engineering progress equipped
                    with custom pipeline visualizers.
                </p>
            </div>

            <!-- Process container formatted as vertical rows list layout -->
            <div class="flex flex-col gap-10 w-full" id="process-rows-container">
                <!-- Dynamically loaded via JavaScript containing correct local images, styled with display:flex; align-items:center; -->
            </div>
        </div>
    </section>

    <!-- Interactive Contact Modal -->
    <div id="contact-modal"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <!-- <div class="bg-white border-4 border-black max-w-lg w-full brutal-shadow-xl relative overflow-hidden"> -->
            <!-- Modal Header -->
            

            <!-- Modal Body (Wizard steps) -->
            <div class="p-6">
                <form id="connection-form" class="space-y-6">
                    <!-- Progress Indicators -->
                    

                </form>
            </div>
        </div>
    </div>

    <!-- Custom Success State Notification Drawer -->



<?php
$extraScript = <<<'HTML'
<script>
         (function () {
                const words = ["Success", "Excellence"];
                const el = document.getElementById('typewriter-word');
                let wordIndex = 0;
                let charIndex = words[0].length; // start fully typed with "Success"
                let deleting = false;

                const typeSpeed = 120;   // ms per character while typing
                const deleteSpeed = 70;  // ms per character while backspacing
                const holdTime = 1400;   // ms to pause once a word is fully typed

                function tick() {
                    const currentWord = words[wordIndex];

                    if (!deleting) {
                        el.textContent = currentWord.slice(0, charIndex);
                        if (charIndex < currentWord.length) {
                            charIndex++;
                            setTimeout(tick, typeSpeed);
                        } else {
                            deleting = true;
                            setTimeout(tick, holdTime);
                        }
                    } else {
                        el.textContent = currentWord.slice(0, charIndex);
                        if (charIndex > 0) {
                            charIndex--;
                            setTimeout(tick, deleteSpeed);
                        } else {
                            deleting = false;
                            wordIndex = (wordIndex + 1) % words.length;
                            setTimeout(tick, 300);
                        }
                    }
                }

                setTimeout(tick, holdTime); // hold on initial "Success" before first backspace
            })();



        // Interactive Service Data aligned precisely to your upload files
        const servicesData = [
            {
                id: "website",
                title: "Website",
                desc: "Transforming ideas into digital masterpieces with responsive design, seamless functionality, and intuitive user experiences for online success.",
                tags: ["PHP", "Laravel", "E-Commerce", "SaaS"],
                image: "wp-content/uploads/2023/08/website.png"
            },
            {
                id: "social-media",
                title: "Social Media",
                desc: "Maximizing brand visibility and engagement through strategic content, community building, and targeted advertising across social media platforms.",
                tags: ["Social APIs", "Syndication", "Engagement"],
                image: "wp-content/uploads/2023/08/social_media.png"
            },
            {
                id: "marketing",
                title: "Marketing",
                desc: "Elevating brands through innovative strategies, compelling storytelling, and data-driven approaches to achieve marketing excellence and drive business growth.",
                tags: ["SEO Systems", "Content Strategy", "Performance Ops"],
                image: "wp-content/uploads/2023/08/marketing.png"
            },
            {
                id: "brand-designing",
                title: "Brand Designing",
                desc: "Crafting memorable brand identities that resonate with audiences, foster loyalty, and set businesses apart in competitive markets.",
                tags: ["Branding Systems", "UI/UX", "Visual Guides"],
                image: "wp-content/uploads/2023/08/designing.png"
            },
            {
                id: "app-development",
                title: "App Development",
                desc: "Innovative app solutions tailored to client needs, ensuring seamless functionality, intuitive design, and exceptional user experiences for digital success.",
                tags: ["iOS/Android Native", "Bilal Coach Frameworks", "Cross-Platform"],
                image: "wp-content/uploads/2023/08/app_development.png"
            },
        ];

        // Process milestones with exact matching local illustration images
        const processesData = [
            {
                num: "01",
                title: "Discover",
                desc: "Craft tailor-made IT solutions that align perfectly with your company's vision and goals. Innovate cutting-edge technologies to propel your business ahead of the competition. Implement seamless systems designed to streamline operations and boost productivity. Empower your team with efficient tools and resources to maximize their potential. Transform challenges into opportunities, driving sustainable growth and success.",
                image: "wp-content/uploads/2023/08/descover.png"
            },
            {
                num: "02",
                title: "Design",
                desc: "Utilize innovative design techniques to create visually captivating websites that prioritize user experience. Collaborate closely with clients to understand their specific needs and preferences, ensuring the final product exceeds expectations. Implement responsive designs that adapt seamlessly to various devices, providing a consistent and engaging experience for all users. Incorporate intuitive navigation and interactive elements to enhance user engagement and retention. Strive for excellence in every detail, from layout and color scheme to typography and imagery, to leave a lasting impression on your audience. Elevate your online presence with bespoke designs that reflect the ",
                image: "wp-content/uploads/2023/08/design.png"
            },
            {
                num: "03",
                title: "Develop Magic",
                desc: "Harness the power of cutting-edge development techniques to bring your website to life with seamless functionality and performance. Leverage industry-leading tools and frameworks to ensure compatibility across various platforms and devices, maximizing your reach and impact. Focus on user-centric design principles to enhance the overall browsing experience, encouraging longer visits and higher conversion rates. Employ agile development methodologies to iterate quickly and adapt to evolving market trends and user feedback. Integrate advanced analytics and tracking systems to gain valuable insights into user behavior and optimize your website for maximum effectiveness. Transform your online presence into a magical digital experience that captivates audiences and drives meaningful results for your business.",
                image: "wp-content/uploads/2023/08/develop magic.png"
            }
        ];

        let activeTabId = "website";

        // Generate the Tab selectors and preview panel dynamically
        function loadServices() {
            const selectorsContainer = document.getElementById('tab-selectors-container');
            selectorsContainer.innerHTML = '';

            servicesData.forEach((svc, index) => {
                const button = document.createElement('button');
                button.className = `w-full text-left p-5 border-4 border-black font-black uppercase text-xl md:text-2xl tracking-tight transition-all duration-200 flex justify-between items-center cursor-pointer ${svc.id === activeTabId
                        ? 'bg-[#ccff00] text-black brutal-shadow translate-x-1'
                        : 'bg-white text-black hover:bg-neutral-100 hover:translate-x-1'
                    }`;
                button.setAttribute('onclick', `switchActiveTab('${svc.id}')`);
                button.innerHTML = `
                    <span>${svc.title}</span>
                    <i data-lucide="chevron-right" class="w-6 h-6 transition-transform ${svc.id === activeTabId ? 'translate-x-2' : ''}"></i>
                `;
                selectorsContainer.appendChild(button);
            });

            renderActiveTabPreview();
        }

        // Render the active tab on the right side using: display: flex; align-items: center;
        function renderActiveTabPreview() {
            const previewScreen = document.getElementById('tab-preview-screen');
            const svc = servicesData.find(item => item.id === activeTabId);

            const tagsMarkup = svc.tags.map(tag => `
                <span class="border-2 border-black px-3 py-1 text-xs font-black uppercase tracking-wide bg-[#ccff00] text-black">
                    ${tag}
                </span>
            `).join('');

            previewScreen.innerHTML = `
                <div class="flex flex-col lg:flex-row gap-8 w-full justify-between" style="display: flex; align-items: center;">
                    
                    <!-- Service Description Column -->
                    <div class="w-full lg:w-7/12 flex flex-col justify-between space-y-6">
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-xs font-black uppercase bg-black text-white px-2 py-1">Ready Remedy</span>
                            </div>
                            <h3 class="text-3xl lg:text-5xl font-black uppercase tracking-tighter mb-4">
                                ${svc.title}
                            </h3>
                            <p class="text-neutral-700 font-semibold text-base leading-relaxed">
                                ${svc.desc}
                            </p>
                        </div>
                        
                        <div>
                            <div class="flex flex-wrap gap-2 mb-6">
                                ${tagsMarkup}
                            </div>
                        </div>
                    </div>
                    
                    <!-- Service Illustration Column -->
                    <div class="w-full lg:w-5/12">
                        <div class="border-4 border-black p-4 bg-gradient-to-tr from-[#eceeff] to-[#f4f3ff] brutal-shadow relative overflow-hidden group">
                            <img src="${svc.image}" alt="${svc.title}" class="w-full h-auto max-h-[320px] object-contain mx-auto group-hover:scale-105 transition-transform duration-300" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=400&q=80';">
                        </div>
                    </div>
                    
                </div>
            `;
            lucide.createIcons();
        }

        // Handle Active Tab State Switches
        function switchActiveTab(tabId) {
            activeTabId = tabId;
            loadServices();
        }

        // Populates Process milestones with exact matching local illustration images in horizontal rows
        // Populates Process milestones with exact matching local illustration images in horizontal rows
        function loadProcess() {
            const container = document.getElementById('process-rows-container');
            container.innerHTML = '';
            processesData.forEach((proc, index) => {
                const row = document.createElement('div');

                // Neo-Brutalist horizontal row wrapper
                row.className = "bg-[#111111] border-4 border-black p-6 md:p-8 lg:p-10 brutal-shadow-lg hover:border-[#ccff00] transition-all duration-300";

                // Step 1 & 3 (even index) = image left, text right
                // Step 2 (odd index) = text left, image right
                const isEven = index % 2 === 0;
                const flexDirectionClass = isEven ? "lg:flex-row-reverse" : "lg:flex-row";

                row.innerHTML = `
                    <div class="flex flex-col ${flexDirectionClass} gap-8 w-full justify-between" style="display: flex; align-items: center;">

                        <!-- Description Column -->
                        <div class="w-full lg:w-7/12 flex flex-col justify-center space-y-4">
                            <div class="flex items-center gap-4">
                                <span class="text-2xl font-black text-black bg-[#ccff00] px-3 py-1 border-2 border-black brutal-shadow">STAGE ${proc.num}</span>
                                <h3 class="text-3xl lg:text-4xl font-black uppercase tracking-tighter text-white">
                                    ${proc.title}
                                </h3>
                            </div>
                            <p class="text-neutral-300 font-bold text-base leading-relaxed">
                                ${proc.desc}
                            </p>
                        </div>

                        <!-- Image Column -->
                        <div class="w-full lg:w-5/12 flex justify-center">
                            <div class="border-4 border-black p-4 bg-white/5 brutal-shadow relative overflow-hidden group w-full max-w-md">
                                <img src="${proc.image}" alt="${proc.title}" class="max-w-full max-h-[260px] object-contain mx-auto transition-transform duration-500 group-hover:scale-105" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=400&q=80';">
                            </div>
                        </div>

                    </div>
                `;
                container.appendChild(row);
            });
        }
        
        // Interactive Connection Form Wizard State
        let currentFormStep = 1;

        function openModal() {
            document.getElementById('contact-modal').classList.remove('hidden');
            setFormStep(1);
        }

        function openModalWithClassification(serviceTitle) {
            openModal();
            // Target the selection menu and map it to user's clicked choice 
            const classificationSelect = document.getElementById('form-project-type');
            if (serviceTitle.toUpperCase().includes("WEB") || serviceTitle.toUpperCase().includes("WEBSITE")) classificationSelect.value = "Web Engineering";
            if (serviceTitle.toUpperCase().includes("MOBILE") || serviceTitle.toUpperCase().includes("APP")) classificationSelect.value = "Mobile Engineering";
            if (serviceTitle.toUpperCase().includes("IOT")) classificationSelect.value = "IoT Engineering";
            if (serviceTitle.toUpperCase().includes("MARKETING") || serviceTitle.toUpperCase().includes("SEO") || serviceTitle.toUpperCase().includes("SOCIAL")) classificationSelect.value = "SEO Optimization";
        }

        function closeModal() {
            document.getElementById('contact-modal').classList.add('hidden');
            document.getElementById('connection-form').reset();
        }

        function setFormStep(step) {
            currentFormStep = step;
            const progressIndicator = document.getElementById('form-progress-indicator');
            const progressBar = document.getElementById('form-progress-bar');

            const step1Div = document.getElementById('form-step-1');
            const step2Div = document.getElementById('form-step-2');

            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            const submitBtn = document.getElementById('submit-btn');

            if (step === 1) {
                progressIndicator.innerText = "STEP 1 OF 2: Identification";
                progressBar.style.width = "50%";
                step1Div.classList.remove('hidden');
                step2Div.classList.add('hidden');
                prevBtn.classList.add('hidden');
                nextBtn.classList.remove('hidden');
                submitBtn.classList.add('hidden');
            } else {
                progressIndicator.innerText = "STEP 2 OF 2: Project Intel";
                progressBar.style.width = "100%";
                step1Div.classList.add('hidden');
                step2Div.classList.remove('hidden');
                prevBtn.classList.remove('hidden');
                nextBtn.classList.add('hidden');
                submitBtn.classList.remove('hidden');
            }
        }

        // Field Validation and Progress Handler
        function nextFormStep() {
            const name = document.getElementById('form-name').value;
            const email = document.getElementById('form-email').value;

            if (!name || !email) {
                triggerCustomNotification("Identification Required", "Please input an operator name and email to continue.");
                return;
            }
            setFormStep(2);
        }

        function prevFormStep() {
            setFormStep(1);
        }

        // Safe custom alert drawer framework
        function triggerCustomNotification(title, message) {
            const drawer = document.getElementById('custom-success-alert');
            drawer.querySelector('h4').innerText = title;
            document.getElementById('alert-message').innerText = message;

            // Pop up the drawer
            drawer.classList.remove('translate-y-[200%]');

            // Auto hide after 6 seconds
            setTimeout(() => {
                dismissSuccessAlert();
            }, 6000);
        }

        function dismissSuccessAlert() {
            const drawer = document.getElementById('custom-success-alert');
            drawer.querySelector('h4').innerText = ''; // Reset alert header on dismiss
            drawer.classList.add('translate-y-[200%]');
        }

        // Connection submit integration handler
        document.getElementById('connection-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const operator = document.getElementById('form-name').value;
            const category = document.getElementById('form-project-type').value;

            closeModal();
            triggerCustomNotification(
                "Telemetry Channel Synced",
                `Hello ${operator}. Your project inquiry regarding '${category}' has been integrated into our pipeline queues. We will connect shortly!`
            );
        });

        // Initialize elements on load
        window.onload = function () {
            loadServices();
            loadProcess();
            lucide.createIcons();
        };

        
    </script>

HTML;
include __DIR__ . '/includes/footer.php';
