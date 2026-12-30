<div class="min-h-screen bg-[#FDFBF7] text-[#5A181D] relative">

    <!-- Wax Seal Cover Overlay -->
    <div x-show="!envelopeOpened"
         x-transition:leave="transition ease-in duration-700"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-105"
         class="fixed inset-0 z-40 bg-[#FDFBF7] flex flex-col items-center justify-center p-6 text-center border-[12px] border-[#C89B3C]/30">
        <div class="max-w-md w-full bg-white/90 border border-[#C89B3C]/50 rounded-3xl p-10 shadow-xl">
            <p class="uppercase tracking-[0.25em] text-xs text-[#C89B3C] mb-4">You Are Cordially Invited</p>
            <h1 class="font-script text-6xl text-[#7B1E26] mb-1">Abildas</h1>
            <p class="font-serif-luxury text-xl italic text-[#C89B3C] my-1">&amp;</p>
            <h1 class="font-script text-6xl text-[#7B1E26] mb-6">Archana</h1>
            <p class="text-xs uppercase tracking-[0.2em] text-[#5A181D]/70 mb-8">Wednesday, 20th January 2027</p>

            <button @click="envelopeOpened = true"
                    class="mx-auto w-20 h-20 rounded-full bg-gradient-to-br from-[#9E2A33] to-[#5A181D] text-[#F5E1A4] font-serif-luxury text-xl font-bold shadow-lg border-4 border-[#C89B3C] hover:scale-105 transition transform cursor-pointer flex items-center justify-center">
                A&amp;A
            </button>
            <p class="text-[11px] uppercase tracking-widest text-[#5A181D]/60 mt-4">Tap the seal to open</p>
        </div>
    </div>

    <!-- Main Kasavu Content -->
    <div class="max-w-4xl mx-auto px-4 pt-24 pb-16">
        <!-- Formal Invitation Card -->
        <section class="text-center bg-white/80 border border-[#C89B3C]/40 rounded-3xl p-8 md:p-14 shadow-sm relative overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-2 bg-gradient-to-r from-[#C89B3C] via-[#F3D88B] to-[#C89B3C]"></div>
            <p class="uppercase tracking-[0.25em] text-xs text-[#C89B3C] mb-4">With the blessings of the Almighty</p>
            <p class="font-serif-luxury text-lg text-[#5A181D] leading-relaxed mb-2">
                <strong>Mr. Sivadasan T.B.</strong> &amp; <strong>Mrs. Ambika Sivadasan</strong><br>
                Thayyil (H), Kombodinjamakkal P.O., Thrissur Dist.
            </p>
            <p class="text-xs text-[#5A181D]/70 mb-6">Contact: <a href="tel:9496289568" class="underline hover:text-[#7B1E26]">9496289568</a></p>

            <p class="text-sm text-[#5A181D]/80 max-w-lg mx-auto mb-6">
                We cordially invite your esteemed presence with family on the auspicious occasion of the marriage of our son
            </p>

            <h2 class="font-script text-6xl md:text-7xl text-[#7B1E26]">Abildas</h2>
            <p class="font-serif-luxury text-2xl text-[#C89B3C] my-2">&amp;</p>
            <h2 class="font-script text-6xl md:text-7xl text-[#7B1E26] mb-4">Archana</h2>

            <p class="font-serif-luxury text-lg text-[#5A181D]">
                D/o. Mr. Shanmughan (Late) &amp; Mrs. Siji Shanmughan<br>
                Ambadath (H), Thumboor
            </p>
        </section>

        <!-- Countdown -->
        <section class="my-12 text-center">
            <p class="uppercase tracking-[0.2em] text-xs text-[#C89B3C] mb-4">Counting Down to the Muhurtham</p>
            <div class="grid grid-cols-4 gap-3 max-w-md mx-auto">
                <div class="bg-white border border-[#C89B3C]/40 rounded-2xl p-4 shadow-sm">
                    <span class="block font-serif-luxury text-3xl font-bold text-[#7B1E26]" x-text="days"></span>
                    <span class="text-[10px] uppercase tracking-wider text-[#5A181D]/60">Days</span>
                </div>
                <div class="bg-white border border-[#C89B3C]/40 rounded-2xl p-4 shadow-sm">
                    <span class="block font-serif-luxury text-3xl font-bold text-[#7B1E26]" x-text="hours"></span>
                    <span class="text-[10px] uppercase tracking-wider text-[#5A181D]/60">Hours</span>
                </div>
                <div class="bg-white border border-[#C89B3C]/40 rounded-2xl p-4 shadow-sm">
                    <span class="block font-serif-luxury text-3xl font-bold text-[#7B1E26]" x-text="minutes"></span>
                    <span class="text-[10px] uppercase tracking-wider text-[#5A181D]/60">Mins</span>
                </div>
                <div class="bg-white border border-[#C89B3C]/40 rounded-2xl p-4 shadow-sm">
                    <span class="block font-serif-luxury text-3xl font-bold text-[#7B1E26]" x-text="seconds"></span>
                    <span class="text-[10px] uppercase tracking-wider text-[#5A181D]/60">Secs</span>
                </div>
            </div>
        </section>

        <!-- Event Details -->
        <section class="grid md:grid-cols-2 gap-6 mb-12">
            <!-- Muhurtham -->
            <div class="bg-white border border-[#C89B3C]/40 rounded-2xl p-8 text-center shadow-sm">
                <p class="uppercase tracking-[0.2em] text-xs text-[#C89B3C] mb-2">Wedding Muhurtham</p>
                <h3 class="font-serif-luxury text-2xl font-bold text-[#7B1E26] mb-3">Thamanakkal Siva Kshethram</h3>
                <p class="text-sm text-[#5A181D]/80 mb-1">Wednesday, 20th January 2027</p>
                <p class="text-sm font-semibold text-[#7B1E26] mb-6">10:15 AM – 11:00 AM</p>
                <div class="flex flex-wrap justify-center gap-2">
                    <button @click="downloadICS('Abildas & Archana Muhurtham', 'Thamanakkal Siva Kshethram, Thrissur', '20270120T044500Z', '20270120T053000Z', 'Wedding Muhurtham of Abildas & Archana')"
                            class="px-4 py-2 rounded-full bg-[#7B1E26] text-white text-xs hover:bg-[#5A181D] transition cursor-pointer">
                        Add to Calendar
                    </button>
                    <a href="https://maps.google.com/?q=Thamanakkal+Siva+Kshethram+Thrissur" target="_blank"
                       class="px-4 py-2 rounded-full border border-[#C89B3C] text-[#5A181D] text-xs hover:bg-[#C89B3C]/10 transition">
                        Google Maps
                    </a>
                </div>
            </div>

            <!-- Reception -->
            <div class="bg-white border border-[#C89B3C]/40 rounded-2xl p-8 text-center shadow-sm">
                <p class="uppercase tracking-[0.2em] text-xs text-[#C89B3C] mb-2">Evening Reception</p>
                <h3 class="font-serif-luxury text-2xl font-bold text-[#7B1E26] mb-3">Parlak Farm House</h3>
                <p class="text-sm text-[#5A181D]/80 mb-1">Vallivattom, S.N. Puram</p>
                <p class="text-sm font-semibold text-[#7B1E26] mb-6">5:00 PM – 8:00 PM</p>
                <div class="flex flex-wrap justify-center gap-2">
                    <button @click="downloadICS('Abildas & Archana Reception', 'Parlak Farm House, Vallivattom, S.N. Puram', '20270120T113000Z', '20270120T143000Z', 'Wedding Reception of Abildas & Archana')"
                            class="px-4 py-2 rounded-full bg-[#7B1E26] text-white text-xs hover:bg-[#5A181D] transition cursor-pointer">
                        Add to Calendar
                    </button>
                    <a href="https://maps.google.com/?q=Parlak+Farm+House+Vallivattom+SN+Puram" target="_blank"
                       class="px-4 py-2 rounded-full border border-[#C89B3C] text-[#5A181D] text-xs hover:bg-[#C89B3C]/10 transition">
                        Google Maps
                    </a>
                </div>
            </div>
        </section>

        <!-- Shared Livewire RSVP & Blessings Wall -->
        <section class="bg-white/60 border border-[#C89B3C]/30 rounded-3xl shadow-sm">
            <livewire:rsvp-wall />
        </section>

        <footer class="text-center mt-12 text-xs text-[#5A181D]/60">
            <p>With best compliments from Family &amp; Friends</p>
            <div class="mt-3 flex justify-center gap-4">
                <a href="tel:9496289568" class="underline hover:text-[#7B1E26]">Call 9496289568</a>
                <a href="https://wa.me/919496289568?text=Congratulations%20Abildas%20%26%20Archana!" target="_blank" class="underline hover:text-[#7B1E26]">WhatsApp</a>
            </div>
        </footer>
    </div>
</div>