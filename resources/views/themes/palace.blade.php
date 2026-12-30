@php
    $events = [
        ['Wedding', 'Thamanakkal Siva Kshethram', 'Thrissur', 'Muhurtham, 10:15 AM to 11:00 AM', '20270120T044500Z', '20270120T053000Z'],
        ['Reception', 'Parlak Farm House', 'Vallivattom, S.N. Puram', '5:00 PM to 8:00 PM', '20270120T113000Z', '20270120T143000Z'],
    ];
    $gallery = glob(public_path('images/wedding/gallery/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];
    $reveal = 'x-data="{ s: false }" x-intersect.once="s = true" :class="s ? \'opacity-100 translate-y-0\' : \'opacity-0 translate-y-10\'"';
    $heart = 'M12 21C5 16 2 12.500 2 8.500 2 5.500 4.300 3 7.200 3c2 0 3.800 1.100 4.800 2.800C13 4.100 14.800 3 16.800 3 19.700 3 22 5.500 22 8.500c0 4-3 7.500-10 12.500Z';
@endphp
<style>
    .petal{position:fixed;top:-20px;width:12px;height:14px;border-radius:100% 0;background:#EBA0A8;pointer-events:none;z-index:30;animation:fall linear infinite}
    @keyframes fall{to{transform:translate(60px,105vh) rotate(540deg)}}
    .beat{transform-origin:center;animation:beat 1.4s ease-in-out infinite}
    @keyframes beat{15%{transform:scale(1.18)}30%{transform:scale(1)}}
    @media (prefers-reduced-motion:reduce){.petal{display:none}.beat{animation:none}}
</style>
<div x-data="{ open: false, playing: false,
        play() { this.$refs.song?.play().then(() => this.playing = true).catch(() => {}) },
        stop() { this.$refs.song?.pause(); this.playing = false } }"
     x-effect="if (design !== 'palace') stop()"
     class="min-h-screen bg-[#FAF5EC] text-[#4A2314] font-serif-luxury text-center overflow-hidden pb-24">

    @if (file_exists(public_path('audio/wedding.mp3')))
        <audio x-ref="song" src="{{ asset('audio/wedding.mp3') }}" loop preload="none"></audio>
        <button x-show="open" @click="playing ? stop() : play()" x-text="playing ? 'Pause music' : 'Play music'" class="fixed right-3 bottom-20 z-30 rounded-full bg-[#7A2E12] text-white px-4 py-2 text-sm font-bold cursor-pointer"></button>
    @endif

    <div x-show="!open" x-transition:leave="transition duration-1000" x-transition:leave-end="opacity-0 -translate-y-full" class="fixed inset-0 z-40 flex flex-col items-center justify-center gap-4 p-6 bg-[#FAF5EC]">
        <img src="{{ asset('images/wedding/couple.jpg') }}" alt="Abildas and Archana" class="max-h-[55vh] rounded-3xl shadow-xl">
        <p class="font-script text-5xl text-[#7A2E12]">Abildas &amp; Archana</p>
        <button @click="open = true; play()" class="rounded-full bg-[#7A2E12] text-white px-8 py-3 text-lg font-bold cursor-pointer">Open invitation</button>
    </div>

    <template x-if="open && design === 'palace'">
        <div aria-hidden="true">
            @for ($i = 0; $i < 12; $i++)
                <span class="petal" style="left:{{ $i * 8 + 3 }}%;animation-duration:{{ 8 + $i % 5 }}s;animation-delay:{{ $i * 7 % 11 }}s"></span>
            @endfor
        </div>
    </template>

    <header id="p-home" class="max-w-5xl mx-auto px-5 pt-20 grid md:grid-cols-2 gap-8 items-center">
        <img src="{{ asset('images/wedding/couple.jpg') }}" alt="Illustration of Abildas and Archana with their rings" class="w-full max-w-md mx-auto [mask-image:linear-gradient(to_bottom,black_85%,transparent)]">
        <div>
            <h1 class="font-script text-7xl md:text-8xl text-[#7A2E12]">Abildas<svg viewBox="0 0 24 24" class="beat w-10 mx-auto my-3 fill-[#D9707F]"><path d="{{ $heart }}"/></svg>Archana</h1>
            <p class="mt-6 text-2xl">are getting married on<br><strong>Wednesday, 20 January 2027</strong></p>
        </div>
    </header>

    <div class="max-w-3xl mx-auto px-5 mt-14 space-y-20">
        <section class="text-xl leading-relaxed">
            <p><strong>Mr. Sivadasan T.B. &amp; Mrs. Ambika Sivadasan</strong><br>Thayyil (H), Kombodinjamakkal P.O., Thrissur Dist.</p>
            <p class="my-5">We cordially invite your esteemed presence with family on the auspicious occasion of the marriage of our son <strong>Abildas</strong> with <strong>Archana</strong></p>
            <p>D/o. Mr. Shanmughan (Late) &amp; Mrs. Siji Shanmughan<br>Ambadath (H), Thumboor</p>
        </section>

        {{-- Calendar: 1 January 2027 is a Friday --}}
        <section {!! $reveal !!} class="transition duration-1000 max-w-sm mx-auto rounded-3xl bg-white shadow-xl p-5">
            <h2 class="font-script text-5xl text-[#7A2E12] mb-4">January 2027</h2>
            <div class="grid grid-cols-7 gap-y-2 items-center text-lg">
                @foreach (['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'] as $d)<b class="text-[#8FA77A]">{{ $d }}</b>@endforeach
                @for ($i = 0; $i < 5; $i++)<span></span>@endfor
                @for ($day = 1; $day <= 31; $day++)
                    <span class="relative h-10 flex items-center justify-center">
                        @if ($day === 20)<svg viewBox="0 0 24 24" class="beat absolute w-12 h-12 fill-[#C8455A]" aria-hidden="true"><path d="{{ $heart }}"/></svg>@endif
                        <span class="relative {{ $day === 20 ? 'text-white font-bold' : '' }}">{{ $day }}</span>
                    </span>
                @endfor
            </div>
        </section>

        <section class="grid grid-cols-4 gap-3">
            @foreach (['days' => 'Days', 'hours' => 'Hours', 'minutes' => 'Mins', 'seconds' => 'Secs'] as $key => $label)
                <div class="rounded-2xl bg-[#FBE6B5] py-4"><span class="block text-4xl tabular-nums" x-text="{{ $key }}"></span>{{ $label }}</div>
            @endforeach
        </section>

        <section id="p-events" class="grid md:grid-cols-2 gap-6">
            @foreach ($events as [$title, $venue, $place, $time, $start, $end])
                <div {!! $reveal !!} class="transition duration-1000 rounded-3xl bg-white border border-[#E7C9A0] p-6">
                    <h2 class="font-script text-5xl text-[#D9707F]">{{ $title }}</h2>
                    <h3 class="text-2xl font-bold mt-3">{{ $venue }}</h3>
                    <p class="text-lg">{{ $place }}<br>{{ $time }}</p>
                    <div class="mt-4 flex flex-wrap justify-center gap-2 font-sans-clean text-sm">
                        <button @click="downloadICS(@js("Abildas & Archana $title"), @js("$venue, $place"), '{{ $start }}', '{{ $end }}', @js("$title of Abildas & Archana"))" class="rounded-full bg-[#7A2E12] text-white px-4 py-2 cursor-pointer">Add to calendar</button>
                        <a href="https://maps.google.com/?q={{ urlencode("$venue, $place") }}" target="_blank" class="rounded-full border border-[#7A2E12] px-4 py-2">Get directions</a>
                    </div>
                </div>
            @endforeach
        </section>

        @if ($gallery)
            <section id="p-gallery">
                <h2 class="font-script text-6xl text-[#7A2E12] mb-6">Our moments</h2>
                <div class="columns-2 md:columns-3 gap-3">
                    @foreach ($gallery as $file)
                        @php $url = asset('images/wedding/gallery/'.basename($file)); @endphp
                        <button @click="openLightbox(@js($url))" class="mb-3 block w-full cursor-pointer"><img src="{{ $url }}" alt="Abildas and Archana" loading="lazy" class="w-full rounded-xl border border-[#E7C9A0]"></button>
                    @endforeach
                </div>
            </section>
        @endif

        <section id="p-rsvp" class="bg-[#FDFBF7] text-[#5A181D] rounded-3xl text-left font-sans-clean"><livewire:rsvp-wall key="rsvp-palace" /></section>
        <footer>With love from our families<br><a href="https://wa.me/919496289568" class="underline">WhatsApp 9496289568</a></footer>
    </div>

    <nav x-show="open" class="fixed bottom-3 inset-x-3 z-30 mx-auto max-w-sm flex justify-around rounded-full bg-white text-[#4A2314] py-3 shadow-2xl font-bold">
        @foreach (['home' => 'Home', 'events' => 'Venues'] + ($gallery ? ['gallery' => 'Photos'] : []) + ['rsvp' => 'RSVP'] as $id => $label)
            <a href="#p-{{ $id }}">{{ $label }}</a>
        @endforeach
    </nav>
</div>