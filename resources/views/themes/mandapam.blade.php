<div class="min-h-screen bg-[#F3F7EE] text-[#173F2A] font-serif-luxury overflow-hidden">
    {{-- Thoranam: mango leaves and marigolds --}}
    <div class="flex justify-center border-t-8 border-[#8A5A1F]" aria-hidden="true">
        @for ($i = 0; $i < 40; $i++)
            <div class="shrink-0 flex flex-col items-center w-8">
                <span class="w-6 h-6 -mt-2 rounded-full bg-[#F29F05] border-4 border-dotted border-[#FFC83D]"></span>
                <span class="w-5 {{ $i % 2 ? 'h-10' : 'h-16' }} -mt-1 bg-[#2F6B3A] rounded-[0_100%_0_100%]"></span>
            </div>
        @endfor
    </div>

    <header class="text-center px-5 pt-16 pb-14">
        <p class="text-xl italic text-[#A3182B]">Om Shri Ganeshaya Namah</p>
        <h1 class="mt-8 text-6xl md:text-8xl font-semibold leading-none">Abildas<span class="block font-script font-normal text-5xl text-[#A3182B] py-3">weds</span>Archana</h1>
        <p class="mt-8 text-2xl">Wednesday, 20 January 2027</p>
        <p class="mt-6 text-lg">Counting down: <span x-text="days"></span> days, <span x-text="hours"></span> hours, <span x-text="minutes"></span> minutes, <span x-text="seconds"></span> seconds</p>
    </header>

    <div class="max-w-4xl mx-auto px-5 pb-16 space-y-14">
        <section class="grid md:grid-cols-2 gap-8 text-center text-lg">
            <div><h2 class="text-2xl font-bold text-[#A3182B] mb-2">Groom's family</h2>Mr. Sivadasan T.B. &amp; Mrs. Ambika Sivadasan<br>Thayyil (H), Kombodinjamakkal P.O., Thrissur Dist.</div>
            <div><h2 class="text-2xl font-bold text-[#A3182B] mb-2">Bride's family</h2>Mr. Shanmughan (Late) &amp; Mrs. Siji Shanmughan<br>Ambadath (H), Thumboor</div>
        </section>

        {{-- The day, in order --}}
        <ol class="relative border-l-2 border-[#F29F05] ml-3 space-y-12">
            <li class="pl-8 relative">
                <span class="absolute -left-[11px] top-2 w-5 h-5 rounded-full bg-[#A3182B]"></span>
                <p class="text-2xl text-[#A3182B]">10:15 AM to 11:00 AM</p>
                <h3 class="text-4xl font-bold">Muhurtham</h3>
                <p class="text-xl">Thamanakkal Siva Kshethram, Thrissur</p>
                <div class="mt-3 flex gap-4 font-sans-clean text-sm">
                    <button class="underline cursor-pointer" @click="downloadICS('Abildas & Archana Muhurtham', 'Thamanakkal Siva Kshethram, Thrissur', '20270120T044500Z', '20270120T053000Z', 'Wedding Muhurtham')">Add to calendar</button>
                    <a class="underline" target="_blank" href="https://maps.google.com/?q=Thamanakkal+Siva+Kshethram+Thrissur">Open map</a>
                </div>
            </li>
            <li class="pl-8 relative">
                <span class="absolute -left-[11px] top-2 w-5 h-5 rounded-full bg-[#A3182B]"></span>
                <p class="text-2xl text-[#A3182B]">5:00 PM to 8:00 PM</p>
                <h3 class="text-4xl font-bold">Reception</h3>
                <p class="text-xl">Parlak Farm House, Vallivattom, S.N. Puram</p>
                <div class="mt-3 flex gap-4 font-sans-clean text-sm">
                    <button class="underline cursor-pointer" @click="downloadICS('Abildas & Archana Reception', 'Parlak Farm House, Vallivattom, S.N. Puram', '20270120T113000Z', '20270120T143000Z', 'Wedding Reception')">Add to calendar</button>
                    <a class="underline" target="_blank" href="https://maps.google.com/?q=Parlak+Farm+House+Vallivattom+SN+Puram">Open map</a>
                </div>
            </li>
        </ol>

        <section class="bg-[#FDFBF7] rounded-t-[5rem] border-2 border-[#F29F05] pt-6 font-sans-clean"><livewire:rsvp-wall key="rsvp-mandapam" /></section>
        <footer class="text-center">Contact <a href="tel:9496289568" class="underline">9496289568</a></footer>
    </div>
</div>