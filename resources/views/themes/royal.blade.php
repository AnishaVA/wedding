<div class="min-h-screen bg-[#1C0508] text-[#F7ECD0] relative overflow-hidden">

    <!-- Subtle Ambient Background Texture -->
    <div class="fixed inset-0 pointer-events-none opacity-20"
         style="background-image: radial-gradient(circle at 20% 20%, #D4AF37 0%, transparent 40%), radial-gradient(circle at 80% 80%, #8E1B24 0%, transparent 45%);">
    </div>

    <!-- Split-Door Royal Gate Reveal -->
    <div x-show="!royalOpened"
         x-transition:leave="transition ease-in-out duration-1000"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0 pointer-events-none"
         class="fixed inset-0 z-40 flex items-center justify-center bg-[#140305]">

        <!-- Left & Right Decorative Doors -->
        <div class="absolute inset-y-0 left-0 w-1/2 bg-gradient-to-r from-[#1A0407] to-[#2E090F] border-r border-[#D4AF37]/40 transition-transform duration-1000"
             :class="royalOpened ? '-translate-x-full' : 'translate-x-0'"></div>
        <div class="absolute inset-y-0 right-0 w-1/2 bg-gradient-to-l from-[#1A0407] to-[#2E090F] border-l border-[#D4AF37]/40 transition-transform duration-1000"
             :class="royalOpened ? 'translate-x-full' : 'translate-x-0'"></div>

        <!-- Center Mandala & Seal -->
        <div class="relative z-10 text-center px-6">
            <div class="relative inline-flex items-center justify-center mb-6">
                <!-- Rotating SVG Mandala -->
                <svg class="w-56 h-56 text-[#D4AF37]/30 animate-spin-slow" viewBox="0 0 200 200" fill="none" stroke="currentColor">
                    <circle cx="100" cy="100" r="90" stroke-width="1" stroke-dasharray="4 4"/>
                    <circle cx="100" cy="100" r="76" stroke-width="0.75"/>
                    <path d="M100 10 L115 45 L150 30 L135 65 L170 65 L145 90 L180 100 L145 110 L170 135 L135 135 L150 170 L115 155 L100 190 L85 155 L50 170 L65 135 L30 135 L55 110 L20 100 L55 90 L30 65 L65 65 L50 30 L85 45 Z" stroke-width="0.8"/>
                </svg>

                <button @click="royalOpened = true"
                        class="absolute w-28 h-28 rounded-full bg-gradient-to-br from-[#D4AF37] via-[#F3E5AB] to-[#9E7316] p-[3px] shadow-[0_0_40px_rgba(212,175,55,0.45)] hover:scale-105 transition transform cursor-pointer">
                    <div class="w-full h-full rounded-full bg-[#2A080C] flex flex-col items-center justify-center border border-[#D4AF37]/60">
                        <span class="font-serif-luxury text-2xl font-bold gold-foil tracking-widest">A&amp;A</span>
                        <span class="text-[9px] uppercase tracking-[0.2em] text-[#F3E5AB]/80 mt-0.5">Open</span>
                    </div>
                </button>
            </div>

            <p class="uppercase tracking-[0.35em] text-[11px] text-[#D4AF37] mb-2">॥ ശ്രീ ഗണേശായ നമഃ ॥</p>
            <h1 class="font-serif-luxury text-3xl text-[#F7ECD0] tracking-wide">Abildas &amp; Archana</h1>
            <p class="text-xs text-[#F3E5AB]/60 mt-2 tracking-widest">20 &bull; 01 &bull; 2027</p>
        </div>
    </div>

    <!-- HERO SECTION -->
    <section class="relative min-h-screen flex flex-col items-center justify-center text-center px-6 pt-24 pb-16 overflow-hidden">
        <!-- Giant subtle mandala behind hero -->
        <svg class="absolute w-[620px] h-[620px] text-[#D4AF37]/[0.07] animate-spin-slow pointer-events-none" viewBox="0 0 200 200" fill="none" stroke="currentColor">
            <circle cx="100" cy="100" r="95" stroke-width="0.6"/>
            <circle cx="100" cy="100" r="80" stroke-width="0.6" stroke-dasharray="3 3"/>
            <path d="M100 5 L120 50 L165 25 L145 70 L195 75 L155 100 L195 125 L145 130 L165 175 L120 150 L100 195 L80 150 L35 175 L55 130 L5 125 L45 100 L5 75 L55 70 L35 25 L80 50 Z" stroke-width="0.6"/>
        </svg>

        <!-- Ornamental Top Divider -->
        <p class="relative z-10 text-xs uppercase tracking-[0.35em] text-[#D4AF37] mb-4">Shubh Vivah &bull; Thrissur, Kerala</p>
        <div class="relative z-10 flex items-center gap-3 mb-6">
            <span class="h-px w-12 bg-gradient-to-r from-transparent to-[#D4AF37]"></span>
            <span class="text-[#D4AF37] text-sm">✦</span>
            <span class="h-px w-12 bg-gradient-to-l from-transparent to-[#D4AF37]"></span>
        </div>

        <h1 class="relative z-10 font-script text-7xl md:text-8xl gold-foil leading-tight drop-shadow-lg">Abildas</h1>
        <p class="relative z-10 font-serif-luxury text-2xl italic text-[#D4AF37] my-1">&amp;</p>
        <h1 class="relative z-10 font-script text-7xl md:text-8xl gold-foil leading-tight drop-shadow-lg">Archana</h1>

        <p class="relative z-10 mt-6 font-serif-luxury text-xl tracking-[0.2em] uppercase text-[#F3E5AB]/90">
            Wednesday &bull; 20th January 2027
        </p>

        <!-- Countdown Grid -->
        <div class="relative z-10 grid grid-cols-4 gap-3 md:gap-5 max-w-md w-full mt-12">
            <div class="bg-[#2A080C]/80 border border-[#D4AF37]/40 rounded-2xl p-4 backdrop-blur-sm shadow-lg">
                <span class="block font-serif-luxury text-3xl md:text-4xl font-bold gold-foil" x-text="days"></span>
                <span class="text-[10px] uppercase tracking-widest text-[#F3E5AB]/70">Days</span>
            </div>
            <div class="bg-[#2A080C]/80 border border-[#D4AF37]/40 rounded-2xl p-4 backdrop-blur-sm shadow-lg">
                <span class="block font-serif-luxury text-3xl md:text-4xl font-bold gold-foil" x-text="hours"></span>
                <span class="text-[10px] uppercase tracking-widest text-[#F3E5AB]/70">Hours</span>
            </div>
            <div class="bg-[#2A080C]/80 border border-[#D4AF37]/40 rounded-2xl p-4 backdrop-blur-sm shadow-lg">
                <span class="block font-serif-luxury text-3xl md:text-4xl font-bold gold-foil" x-text="minutes"></span>
                <span class="text-[10px] uppercase tracking-widest text-[#F3E5AB]/70">Mins</span>
            </div>
            <div class="bg-[#2A080C]/80 border border-[#D4AF37]/40 rounded-2xl p-4 backdrop-blur-sm shadow-lg">
                <span class="block font-serif-luxury text-3xl md:text-4xl font-bold gold-foil" x-text="seconds"></span>
                <span class="text-[10px] uppercase tracking-widest text-[#F3E5AB]/70">Secs</span>
            </div>
        </div>
    </section>

    <div class="relative z-10 max-w-5xl mx-auto px-5 pb-20 space-y-20">

        <!-- ORNATE INVITATION CARD -->
        <section class="relative bg-gradient-to-b from-[#2E090F] to-[#1F0508] border border-[#D4AF37]/50 rounded-3xl p-8 md:p-16 text-center shadow-[0_20px_60px_rgba(0,0,0,0.6)]">
            <!-- Corner Gold Brackets -->
            <div class="absolute top-3 left-3 w-8 h-8 border-t-2 border-l-2 border-[#D4AF37]"></div>
            <div class="absolute top-3 right-3 w-8 h-8 border-t-2 border-r-2 border-[#D4AF37]"></div>
            <div class="absolute bottom-3 left-3 w-8 h-8 border-b-2 border-l-2 border-[#D4AF37]"></div>
            <div class="absolute bottom-3 right-3 w-8 h-8 border-b-2 border-r-2 border-[#D4AF37]"></div>

            <p class="uppercase tracking-[0.3em] text-xs text-[#D4AF37] mb-6">With Divine Blessings</p>

            <div class="grid md:grid-cols-2 gap-10 items-center max-w-3xl mx-auto">
                <div class="p-6 rounded-2xl bg-black/20 border border-[#D4AF37]/20">
                    <p class="text-[10px] uppercase tracking-[0.25em] text-[#D4AF37] mb-2">The Groom</p>
                    <h2 class="font-script text-5xl gold-foil mb-3">Abildas</h2>
                    <p class="font-serif-luxury text-base text-[#F7ECD0]/90 leading-relaxed">
                        Son of <strong>Mr. Sivadasan T.B.</strong> &amp; <strong>Mrs. Ambika Sivadasan</strong><br>
                        Thayyil (H), Kombodinjamakkal P.O., Thrissur Dist.
                    </p>
                    <p class="text-xs text-[#D4AF37]/80 mt-2">Ph: <a href="tel:9496289568" class="underline hover:text-white">9496289568</a></p>
                </div>

                <div class="p-6 rounded-2xl bg-black/20 border border-[#D4AF37]/20">
                    <p class="text-[10px] uppercase tracking-[0.25em] text-[#D4AF37] mb-2">The Bride</p>
                    <h2 class="font-script text-5xl gold-foil mb-3">Archana</h2>
                    <p class="font-serif-luxury text-base text-[#F7ECD0]/90 leading-relaxed">
                        Daughter of <strong>Mr. Shanmughan (Late)</strong> &amp; <strong>Mrs. Siji Shanmughan</strong><br>
                        Ambadath (H), Thumboor
                    </p>
                </div>
            </div>
        </section>

        <!-- SACRED TIMELINE & SAVE THE DATE CALENDAR -->
        <section class="grid lg:grid-cols-5 gap-8 items-start">

            <!-- Timeline (3 cols) -->
            <div class="lg:col-span-3 space-y-6">
                <div class="mb-6">
                    <p class="uppercase tracking-[0.25em] text-xs text-[#D4AF37]">Wedding Itinerary</p>
                    <h2 class="font-serif-luxury text-4xl text-[#F7ECD0]">The Auspicious Events</h2>
                </div>

                <div class="relative pl-8 border-l border-[#D4AF37]/40 space-y-8">
                    <!-- Event 1 -->
                    <div class="relative bg-[#2A080C]/90 border border-[#D4AF37]/30 rounded-2xl p-6 shadow-lg">
                        <span class="absolute -left-[41px] top-6 w-5 h-5 rounded-full bg-[#D4AF37] border-4 border-[#1C0508]"></span>
                        <p class="text-xs uppercase tracking-widest text-[#D4AF37] mb-1">10:15 AM – 11:00 AM</p>
                        <h3 class="font-serif-luxury text-2xl font-bold text-[#F3E5AB] mb-1">Wedding Muhurtham</h3>
                        <p class="text-sm text-[#F7ECD0]/80 mb-4">Thamanakkal Siva Kshethram, Thrissur</p>
                        <div class="flex flex-wrap gap-2">
                            <button @click="downloadICS('Abildas & Archana Muhurtham', 'Thamanakkal Siva Kshethram, Thrissur', '20270120T044500Z', '20270120T053000Z', 'Wedding Muhurtham of Abildas & Archana')"
                                    class="px-4 py-2 rounded-full bg-gradient-to-r from-[#D4AF37] to-[#AA7C11] text-[#1C0508] font-semibold text-xs hover:brightness-110 transition cursor-pointer">
                                Add to Calendar
                            </button>
                            <a href="https://maps.google.com/?q=Thamanakkal+Siva+Kshethram+Thrissur" target="_blank"
                               class="px-4 py-2 rounded-full border border-[#D4AF37]/50 text-[#F3E5AB] text-xs hover:bg-[#D4AF37]/10 transition">
                                Directions
                            </a>
                        </div>
                    </div>

                    <!-- Event 2 -->
                    <div class="relative bg-[#2A080C]/90 border border-[#D4AF37]/30 rounded-2xl p-6 shadow-lg">
                        <span class="absolute -left-[41px] top-6 w-5 h-5 rounded-full bg-[#D4AF37] border-4 border-[#1C0508]"></span>
                        <p class="text-xs uppercase tracking-widest text-[#D4AF37] mb-1">5:00 PM – 8:00 PM</p>
                        <h3 class="font-serif-luxury text-2xl font-bold text-[#F3E5AB] mb-1">Evening Reception</h3>
                        <p class="text-sm text-[#F7ECD0]/80 mb-4">Parlak Farm House, Vallivattom, S.N. Puram</p>
                        <div class="flex flex-wrap gap-2">
                            <button @click="downloadICS('Abildas & Archana Reception', 'Parlak Farm House, Vallivattom, S.N. Puram', '20270120T113000Z', '20270120T143000Z', 'Wedding Reception of Abildas & Archana')"
                                    class="px-4 py-2 rounded-full bg-gradient-to-r from-[#D4AF37] to-[#AA7C11] text-[#1C0508] font-semibold text-xs hover:brightness-110 transition cursor-pointer">
                                Add to Calendar
                            </button>
                            <a href="https://maps.google.com/?q=Parlak+Farm+House+Vallivattom+SN+Puram" target="_blank"
                               class="px-4 py-2 rounded-full border border-[#D4AF37]/50 text-[#F3E5AB] text-xs hover:bg-[#D4AF37]/10 transition">
                                Directions
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Save the Date Mini Calendar: January 2027 (2 cols) -->
            <div class="lg:col-span-2 bg-[#2A080C]/90 border border-[#D4AF37]/40 rounded-3xl p-6 text-center shadow-xl">
                <p class="text-[11px] uppercase tracking-[0.25em] text-[#D4AF37] mb-1">Save The Date</p>
                <h3 class="font-serif-luxury text-2xl text-[#F7ECD0] mb-5">January 2027</h3>

                <div class="grid grid-cols-7 gap-1 text-[10px] uppercase tracking-wider text-[#D4AF37]/80 mb-3">
                    <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
                </div>
                <div class="grid grid-cols-7 gap-1 text-xs text-[#F7ECD0]/80">
                    <!-- Jan 1, 2027 is Friday (5 empty slots) -->
                    <span></span><span></span><span></span><span></span><span></span>
                    @for ($d = 1; $d <= 31; $d++)
                        @if ($d === 20)
                            <span class="relative flex items-center justify-center w-8 h-8 mx-auto rounded-full bg-gradient-to-br from-[#D4AF37] to-[#AA7C11] text-[#1C0508] font-bold shadow-[0_0_15px_rgba(212,175,55,0.7)] animate-pulse">
                                {{ $d }}
                            </span>
                        @else
                            <span class="flex items-center justify-center w-8 h-8 mx-auto rounded-full hover:bg-white/5">{{ $d }}</span>
                        @endif
                    @endfor
                </div>
                <p class="text-xs text-[#F3E5AB]/70 mt-5 italic">We eagerly await your presence</p>
            </div>
        </section>

        <!-- ROYAL PHOTO GALLERY -->
        <section>
            <div class="text-center mb-10">
                <p class="uppercase tracking-[0.25em] text-xs text-[#D4AF37] mb-2">Memories</p>
                <h2 class="font-serif-luxury text-4xl text-[#F7ECD0]">Pre-Wedding Gallery</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <img @click="openLightbox('https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=1000&q=80')"
                     src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=600&q=80"
                     class="w-full h-64 object-cover rounded-2xl border border-[#D4AF37]/30 cursor-pointer hover:scale-[1.03] transition" alt="Photo 1">
                <img @click="openLightbox('https://images.unsplash.com/photo-1610173827002-62c0f1f05d04?auto=format&fit=crop&w=1000&q=80')"
                     src="https://images.unsplash.com/photo-1610173827002-62c0f1f05d04?auto=format&fit=crop&w=600&q=80"
                     class="w-full h-64 object-cover rounded-2xl border border-[#D4AF37]/30 cursor-pointer hover:scale-[1.03] transition" alt="Photo 2">
                <img @click="openLightbox('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1000&q=80')"
                     src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80"
                     class="w-full h-64 object-cover rounded-2xl border border-[#D4AF37]/30 cursor-pointer hover:scale-[1.03] transition" alt="Photo 3">
                <img @click="openLightbox('https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=1000&q=80')"
                     src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=600&q=80"
                     class="w-full h-64 object-cover rounded-2xl border border-[#D4AF37]/30 cursor-pointer hover:scale-[1.03] transition" alt="Photo 4">
            </div>
        </section>

        <!-- SHARED LIVEWIRE RSVP & BLESSINGS WALL -->
        <section class="bg-[#FDFBF7] text-[#5A181D] rounded-3xl shadow-2xl border-2 border-[#D4AF37]/40 overflow-hidden">
            <livewire:rsvp-wall />
        </section>

        <footer class="text-center text-xs text-[#F3E5AB]/60 pt-4">
            <p class="font-serif-luxury text-lg gold-foil mb-2">Abildas &amp; Archana</p>
            <p>With best compliments from Family &amp; Friends &bull; <a href="tel:9496289568" class="underline hover:text-[#D4AF37]">9496289568</a></p>
        </footer>
    </div>
</div>