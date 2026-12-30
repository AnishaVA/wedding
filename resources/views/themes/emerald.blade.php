<div class="min-h-screen bg-[#0D2B22] text-[#F5EFE0]">

    <!-- Editorial Hero Section -->
    <section class="relative min-h-[90vh] flex items-end justify-center text-center px-6 pb-20 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=1600&q=80"
             alt="Abildas & Archana"
             class="absolute inset-0 w-full h-full object-cover opacity-50">
        <div class="absolute inset-0 bg-gradient-to-t from-[#0D2B22] via-[#0D2B22]/40 to-transparent"></div>

        <div class="relative z-10 max-w-3xl mx-auto">
            <p class="uppercase tracking-[0.35em] text-xs text-[#E6C987] mb-4">The Wedding Celebration</p>
            <h1 class="font-serif-luxury text-6xl md:text-8xl font-semibold tracking-wide text-[#FDFBF7]">
                Abildas <span class="font-script text-[#E6C987] font-normal text-5xl md:text-7xl mx-1">&amp;</span> Archana
            </h1>
            <p class="mt-4 text-sm tracking-[0.25em] uppercase text-[#E6C987]/90">20 January 2027 &bull; Thrissur, Kerala</p>
        </div>
    </section>

    <div class="max-w-5xl mx-auto px-6 py-16 space-y-20">

        <!-- Family Note -->
        <section class="text-center max-w-2xl mx-auto border-y border-[#E6C987]/30 py-10">
            <p class="font-serif-luxury text-2xl italic text-[#E6C987] mb-4">
                “Two souls, one sacred journey.”
            </p>
            <p class="text-sm text-[#F5EFE0]/85 leading-relaxed">
                With the blessings of <strong>Mr. Sivadasan T.B. &amp; Mrs. Ambika Sivadasan</strong> (Thayyil (H), Kombodinjamakkal P.O., Thrissur)
                and <strong>Mr. Shanmughan (Late) &amp; Mrs. Siji Shanmughan</strong> (Ambadath (H), Thumboor), we invite you to celebrate the union of Abildas &amp; Archana.
            </p>
        </section>

        <!-- Countdown Bar -->
        <section class="grid grid-cols-4 gap-4 max-w-lg mx-auto text-center">
            <div class="bg-[#143D30] border border-[#E6C987]/30 rounded-xl p-4">
                <span class="block font-serif-luxury text-4xl text-[#E6C987]" x-text="days"></span>
                <span class="text-[10px] uppercase tracking-widest text-[#F5EFE0]/70">Days</span>
            </div>
            <div class="bg-[#143D30] border border-[#E6C987]/30 rounded-xl p-4">
                <span class="block font-serif-luxury text-4xl text-[#E6C987]" x-text="hours"></span>
                <span class="text-[10px] uppercase tracking-widest text-[#F5EFE0]/70">Hours</span>
            </div>
            <div class="bg-[#143D30] border border-[#E6C987]/30 rounded-xl p-4">
                <span class="block font-serif-luxury text-4xl text-[#E6C987]" x-text="minutes"></span>
                <span class="text-[10px] uppercase tracking-widest text-[#F5EFE0]/70">Mins</span>
            </div>
            <div class="bg-[#143D30] border border-[#E6C987]/30 rounded-xl p-4">
                <span class="block font-serif-luxury text-4xl text-[#E6C987]" x-text="seconds"></span>
                <span class="text-[10px] uppercase tracking-widest text-[#F5EFE0]/70">Secs</span>
            </div>
        </section>

        <!-- Staggered Editorial Photo Gallery (Click to Lightbox) -->
        <section>
            <div class="text-center mb-10">
                <p class="uppercase tracking-[0.25em] text-xs text-[#E6C987] mb-2">Captured Moments</p>
                <h2 class="font-serif-luxury text-4xl text-[#FDFBF7]">Gallery</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-4">
                <img @click="openLightbox('https://images.unsplash.com/photo-1610173827002-62c0f1f05d04?auto=format&fit=crop&w=1000&q=80')"
                     src="https://images.unsplash.com/photo-1610173827002-62c0f1f05d04?auto=format&fit=crop&w=800&q=80"
                     alt="Gallery 1"
                     class="w-full h-80 object-cover rounded-2xl border border-[#E6C987]/20 cursor-pointer hover:scale-[1.02] transition">
                <img @click="openLightbox('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1000&q=80')"
                     src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80"
                     alt="Gallery 2"
                     class="w-full h-80 object-cover rounded-2xl border border-[#E6C987]/20 cursor-pointer hover:scale-[1.02] transition md:translate-y-6">
                <img @click="openLightbox('https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=1000&q=80')"
                     src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=800&q=80"
                     alt="Gallery 3"
                     class="w-full h-80 object-cover rounded-2xl border border-[#E6C987]/20 cursor-pointer hover:scale-[1.02] transition">
            </div>
        </section>

        <!-- Itinerary Cards -->
        <section class="grid md:grid-cols-2 gap-6 pt-6">
            <div class="bg-[#143D30] border border-[#E6C987]/30 rounded-2xl p-8">
                <p class="uppercase tracking-[0.2em] text-xs text-[#E6C987] mb-2">01 &bull; Muhurtham</p>
                <h3 class="font-serif-luxury text-3xl text-[#FDFBF7] mb-2">Thamanakkal Siva Kshethram</h3>
                <p class="text-sm text-[#F5EFE0]/80 mb-6">Wednesday, 20th January 2027 &bull; 10:15 AM – 11:00 AM</p>
                <div class="flex flex-wrap gap-3">
                    <button @click="downloadICS('Abildas & Archana Muhurtham', 'Thamanakkal Siva Kshethram, Thrissur', '20270120T044500Z', '20270120T053000Z', 'Wedding Muhurtham of Abildas & Archana')"
                            class="px-5 py-2 rounded-full bg-[#E6C987] text-[#0D2B22] font-semibold text-xs hover:bg-[#f2d99d] transition cursor-pointer">
                        Save Date (.ics)
                    </button>
                    <a href="https://maps.google.com/?q=Thamanakkal+Siva+Kshethram+Thrissur" target="_blank"
                       class="px-5 py-2 rounded-full border border-[#E6C987]/50 text-[#E6C987] text-xs hover:bg-white/5 transition">
                        Open Maps
                    </a>
                </div>
            </div>

            <div class="bg-[#143D30] border border-[#E6C987]/30 rounded-2xl p-8">
                <p class="uppercase tracking-[0.2em] text-xs text-[#E6C987] mb-2">02 &bull; Reception</p>
                <h3 class="font-serif-luxury text-3xl text-[#FDFBF7] mb-2">Parlak Farm House</h3>
                <p class="text-sm text-[#F5EFE0]/80 mb-6">Vallivattom, S.N. Puram &bull; 5:00 PM – 8:00 PM</p>
                <div class="flex flex-wrap gap-3">
                    <button @click="downloadICS('Abildas & Archana Reception', 'Parlak Farm House, Vallivattom, S.N. Puram', '20270120T113000Z', '20270120T143000Z', 'Wedding Reception of Abildas & Archana')"
                            class="px-5 py-2 rounded-full bg-[#E6C987] text-[#0D2B22] font-semibold text-xs hover:bg-[#f2d99d] transition cursor-pointer">
                        Save Date (.ics)
                    </button>
                    <a href="https://maps.google.com/?q=Parlak+Farm+House+Vallivattom+SN+Puram" target="_blank"
                       class="px-5 py-2 rounded-full border border-[#E6C987]/50 text-[#E6C987] text-xs hover:bg-white/5 transition">
                        Open Maps
                    </a>
                </div>
            </div>
        </section>

        <!-- Shared Livewire RSVP & Blessings Wall (Light card contrast) -->
        <section class="bg-[#FDFBF7] text-[#5A181D] rounded-3xl shadow-xl overflow-hidden">
            <livewire:rsvp-wall />
        </section>

        <footer class="text-center text-xs text-[#F5EFE0]/60 pb-6">
            <p>Contact: <a href="tel:9496289568" class="text-[#E6C987] underline">9496289568</a> &bull; With love, Family &amp; Friends</p>
        </footer>
    </div>
</div>