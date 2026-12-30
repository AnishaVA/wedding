<div class="min-h-screen bg-[#FAF8F5] text-[#1A1A1A] selection:bg-[#C89B3C]/20">

    <!-- Minimalist Asymmetric Split Hero -->
    <section class="relative min-h-screen grid lg:grid-cols-12 items-center px-6 md:px-12 lg:px-16 pt-28 pb-16 gap-10 max-w-7xl mx-auto">
        <!-- Left Copy -->
        <div class="lg:col-span-6 space-y-6 order-2 lg:order-1">
            <div class="inline-flex items-center gap-3">
                <span class="w-8 h-px bg-[#1A1A1A]/40"></span>
                <p class="uppercase tracking-[0.3em] text-[11px] font-medium text-[#6B5B4B]">20 January 2027 &bull; Thrissur</p>
            </div>

            <h1 class="font-serif-luxury text-6xl md:text-7xl xl:text-8xl leading-[0.95] font-normal tracking-tight text-[#1A1A1A]">
                Abildas
                <span class="block font-script text-5xl md:text-6xl text-[#B8860B] my-1 ml-6">&amp;</span>
                Archana
            </h1>

            <p class="text-sm md:text-base text-[#555] max-w-md leading-relaxed font-light">
                Together with their families, warmly invite you to celebrate the beginning of their forever on Wednesday, the 20th of January, 2027.
            </p>

            <!-- Compact Live Countdown -->
            <div class="flex items-center gap-6 pt-4 border-t border-[#1A1A1A]/10 max-w-sm">
                <div>
                    <span class="block font-serif-luxury text-3xl font-semibold text-[#1A1A1A]" x-text="days"></span>
                    <span class="text-[10px] uppercase tracking-widest text-[#888]">Days</span>
                </div>
                <span class="text-[#1A1A1A]/20 text-xl">:</span>
                <div>
                    <span class="block font-serif-luxury text-3xl font-semibold text-[#1A1A1A]" x-text="hours"></span>
                    <span class="text-[10px] uppercase tracking-widest text-[#888]">Hrs</span>
                </div>
                <span class="text-[#1A1A1A]/20 text-xl">:</span>
                <div>
                    <span class="block font-serif-luxury text-3xl font-semibold text-[#1A1A1A]" x-text="minutes"></span>
                    <span class="text-[10px] uppercase tracking-widest text-[#888]">Min</span>
                </div>
                <span class="text-[#1A1A1A]/20 text-xl">:</span>
                <div>
                    <span class="block font-serif-luxury text-3xl font-semibold text-[#1A1A1A]" x-text="seconds"></span>
                    <span class="text-[10px] uppercase tracking-widest text-[#888]">Sec</span>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <a href="#modern-gallery" class="px-6 py-3 rounded-full bg-[#1A1A1A] text-[#FAF8F5] text-xs uppercase tracking-widest hover:bg-[#333] transition">
                    View Gallery
                </a>
                <button @click="downloadICS('Abildas & Archana Muhurtham', 'Thamanakkal Siva Kshethram, Thrissur', '20270120T044500Z', '20270120T053000Z', 'Wedding Muhurtham of Abildas & Archana')"
                        class="px-6 py-3 rounded-full border border-[#1A1A1A]/25 text-[#1A1A1A] text-xs uppercase tracking-widest hover:border-[#1A1A1A] transition cursor-pointer">
                    Save the Date
                </button>
            </div>
        </div>

        <!-- Right Editorial Portrait Stack -->
        <div class="lg:col-span-6 relative order-1 lg:order-2">
            <div class="relative rounded-3xl overflow-hidden shadow-[0_25px_60px_-15px_rgba(0,0,0,0.18)] aspect-[4/5] max-w-md mx-auto">
                <img src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=1200&q=85"
                     alt="Abildas & Archana"
                     @click="openLightbox('https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=1600&q=90')"
                     class="w-full h-full object-cover cursor-pointer hover:scale-105 transition duration-700">
                <div class="absolute bottom-4 left-4 right-4 bg-white/85 backdrop-blur-md rounded-2xl px-5 py-3 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] uppercase tracking-widest text-[#6B5B4B]">Muhurtham</p>
                        <p class="font-serif-luxury text-base font-semibold text-[#1A1A1A]">10:15 AM – 11:00 AM</p>
                    </div>
                    <span class="text-xs font-medium text-[#B8860B]">20 &bull; 01 &bull; 2027</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Family Hosts Strip -->
    <section class="border-y border-[#1A1A1A]/10 bg-white">
        <div class="max-w-5xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-12 text-center md:text-left">
            <div>
                <p class="text-[10px] uppercase tracking-[0.25em] text-[#B8860B] mb-2">Groom's Family</p>
                <h2 class="font-serif-luxury text-2xl font-semibold text-[#1A1A1A]">Mr. Sivadasan T.B. &amp; Mrs. Ambika Sivadasan</h2>
                <p class="text-sm text-[#666] mt-1">Thayyil (H), Kombodinjamakkal P.O., Thrissur Dist.</p>
                <a href="tel:9496289568" class="inline-block mt-3 text-xs tracking-wider text-[#1A1A1A] underline underline-offset-4 hover:text-[#B8860B]">
                    Contact: 9496289568
                </a>
            </div>
            <div class="md:border-l md:border-[#1A1A1A]/10 md:pl-12">
                <p class="text-[10px] uppercase tracking-[0.25em] text-[#B8860B] mb-2">Bride's Family</p>
                <h2 class="font-serif-luxury text-2xl font-semibold text-[#1A1A1A]">Mr. Shanmughan (Late) &amp; Mrs. Siji Shanmughan</h2>
                <p class="text-sm text-[#666] mt-1">Ambadath (H), Thumboor</p>
            </div>
        </div>
    </section>

    <!-- Modern Masonry Photo Gallery -->
    <section id="modern-gallery" class="max-w-7xl mx-auto px-6 md:px-12 py-24">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <p class="uppercase tracking-[0.3em] text-[11px] text-[#B8860B] mb-2">Captured Moments</p>
                <h2 class="font-serif-luxury text-4xl md:text-5xl text-[#1A1A1A]">The Gallery</h2>
            </div>
            <p class="text-xs text-[#777] max-w-xs">Click any photograph to view it in full resolution. Swap these URLs with your photos in <code>public/images/</code>.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <!-- Tall Feature Image -->
            <div class="group relative rounded-2xl overflow-hidden bg-[#EAE5DC] sm:row-span-2 min-h-[380px] cursor-pointer"
                 @click="openLightbox('https://images.unsplash.com/photo-1610173827002-62c0f1f05d04?auto=format&fit=crop&w=1400&q=90')">
                <img src="https://images.unsplash.com/photo-1610173827002-62c0f1f05d04?auto=format&fit=crop&w=900&q=85"
                     alt="Gallery 1" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition flex items-end p-5">
                    <span class="text-white text-xs tracking-widest uppercase opacity-0 group-hover:opacity-100 transition">View Photo</span>
                </div>
            </div>

            <!-- Landscape 2 -->
            <div class="group relative rounded-2xl overflow-hidden bg-[#EAE5DC] h-64 cursor-pointer"
                 @click="openLightbox('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1400&q=90')">
                <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=85"
                     alt="Gallery 2" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
            </div>

            <!-- Landscape 3 -->
            <div class="group relative rounded-2xl overflow-hidden bg-[#EAE5DC] h-64 cursor-pointer"
                 @click="openLightbox('https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=1400&q=90')">
                <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=900&q=85"
                     alt="Gallery 3" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
            </div>

            <!-- Wide Bottom Span -->
            <div class="group relative rounded-2xl overflow-hidden bg-[#EAE5DC] sm:col-span-2 lg:col-span-2 h-72 cursor-pointer"
                 @click="openLightbox('https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=1600&q=90')">
                <img src="https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=1200&q=85"
                     alt="Gallery 4" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                <div class="absolute bottom-4 left-4 bg-white/85 backdrop-blur-sm px-4 py-1.5 rounded-full text-[10px] uppercase tracking-widest text-[#1A1A1A]">
                    Abildas &amp; Archana &bull; 2027
                </div>
            </div>
        </div>
    </section>

    <!-- Event Schedule Cards -->
    <section class="bg-[#1A1A1A] text-[#FAF8F5] py-20 px-6">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-14">
                <p class="uppercase tracking-[0.3em] text-[11px] text-[#C89B3C] mb-2">Wednesday, 20th January 2027</p>
                <h2 class="font-serif-luxury text-4xl md:text-5xl">Celebration Schedule</h2>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Muhurtham -->
                <div class="bg-[#242424] border border-white/10 rounded-3xl p-8 flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-[#C89B3C]/20 text-[#E6C987] text-[10px] uppercase tracking-widest mb-4">01 &bull; Muhurtham</span>
                        <h3 class="font-serif-luxury text-3xl mb-2">Thamanakkal Siva Kshethram</h3>
                        <p class="text-sm text-white/70 mb-1">Thrissur District</p>
                        <p class="text-sm font-medium text-[#E6C987] mb-8">10:15 AM – 11:00 AM</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button @click="downloadICS('Abildas & Archana Muhurtham', 'Thamanakkal Siva Kshethram, Thrissur', '20270120T044500Z', '20270120T053000Z', 'Wedding Muhurtham of Abildas & Archana')"
                                class="px-5 py-2.5 rounded-full bg-[#C89B3C] text-[#1A1A1A] font-semibold text-xs hover:bg-[#e0b251] transition cursor-pointer">
                            Add to Calendar
                        </button>
                        <a href="https://maps.google.com/?q=Thamanakkal+Siva+Kshethram+Thrissur" target="_blank"
                           class="px-5 py-2.5 rounded-full border border-white/25 text-white text-xs hover:border-white transition">
                            Open Maps
                        </a>
                    </div>
                </div>

                <!-- Reception -->
                <div class="bg-[#242424] border border-white/10 rounded-3xl p-8 flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-[#C89B3C]/20 text-[#E6C987] text-[10px] uppercase tracking-widest mb-4">02 &bull; Reception</span>
                        <h3 class="font-serif-luxury text-3xl mb-2">Parlak Farm House</h3>
                        <p class="text-sm text-white/70 mb-1">Vallivattom, S.N. Puram</p>
                        <p class="text-sm font-medium text-[#E6C987] mb-8">5:00 PM – 8:00 PM</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button @click="downloadICS('Abildas & Archana Reception', 'Parlak Farm House, Vallivattom, S.N. Puram', '20270120T113000Z', '20270120T143000Z', 'Wedding Reception of Abildas & Archana')"
                                class="px-5 py-2.5 rounded-full bg-[#C89B3C] text-[#1A1A1A] font-semibold text-xs hover:bg-[#e0b251] transition cursor-pointer">
                            Add to Calendar
                        </button>
                        <a href="https://maps.google.com/?q=Parlak+Farm+House+Vallivattom+SN+Puram" target="_blank"
                           class="px-5 py-2.5 rounded-full border border-white/25 text-white text-xs hover:border-white transition">
                            Open Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Shared Livewire RSVP & Blessings Wall -->
    <section class="max-w-5xl mx-auto px-6 py-20">
        <div class="bg-white rounded-3xl shadow-sm border border-[#1A1A1A]/10 overflow-hidden">
            <livewire:rsvp-wall />
        </div>
    </section>

    <footer class="text-center pb-12 text-xs text-[#777]">
        <p class="font-serif-luxury text-xl text-[#1A1A1A] mb-1">Abildas &amp; Archana</p>
        <p>With best compliments from Family &amp; Friends &bull; <a href="tel:9496289568" class="underline hover:text-[#1A1A1A]">9496289568</a></p>
    </footer>
</div>