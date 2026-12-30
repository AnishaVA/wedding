<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abildas & Archana | Wedding Invitation</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        .font-serif-luxury { font-family: 'Cormorant Garamond', serif; }
        .font-script { font-family: 'Great Vibes', cursive; }
        .font-sans-clean { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }

        .gold-foil {
            background: linear-gradient(120deg, #B8860B 0%, #F3E5AB 25%, #D4AF37 50%, #F3E5AB 75%, #AA7C11 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 5s linear infinite;
        }
        @keyframes shimmer {
            to { background-position: 200% center; }
        }
        .animate-spin-slow {
            animation: spin 45s linear infinite;
        }
    </style>
</head>
<body class="font-sans-clean antialiased overflow-x-hidden" x-data="weddingApp()" x-init="initCountdown()">

    <!-- Floating Design Switcher Bar -->
    <div class="fixed top-4 left-1/2 -translate-x-1/2 z-50 flex gap-1 bg-black/75 backdrop-blur-md p-1.5 rounded-full border border-white/20 shadow-2xl">
        @foreach (['kasavu' => 'Kasavu', 'emerald' => 'Emerald', 'royal' => 'Royal', 'modern' => 'Modern', 'palace' => 'Palace', 'mandapam' => 'Mandapam'] as $key => $label)            <button @click="design = '{{ $key }}'; window.scrollTo({top: 0, behavior: 'smooth'})"
                    :class="design === '{{ $key }}' ? 'bg-[#C89B3C] text-white' : 'text-white/75 hover:text-white'"
                    class="px-3 py-1.5 rounded-full text-xs font-medium cursor-pointer whitespace-nowrap">{{ $label }}</button>
        @endforeach
    </div>

    <!-- Theme 1: Kasavu & Temple Gold -->
    <div x-show="design === 'kasavu'" x-transition.opacity.duration.500ms>
        @include('themes.kasavu')
    </div>

    <!-- Theme 2: Royal Emerald Photo Editorial -->
    <div x-show="design === 'emerald'" x-cloak x-transition.opacity.duration.500ms>
        @include('themes.emerald')
    </div>

    <!-- Theme 3: Royal Temple Gold Edition -->
    <div x-show="design === 'royal'" x-cloak x-transition.opacity.duration.500ms>
        @include('themes.royal')
    </div>

    <div x-show="design === 'palace'" x-cloak x-transition.opacity.duration.500ms>
        @include('themes.palace')
    </div>

    <div x-show="design === 'mandapam'" x-cloak x-transition.opacity.duration.500ms>
        @include('themes.mandapam')
    </div>

    <div x-show="design === 'modern'" x-cloak x-transition.opacity.duration.500ms>
        @include('themes.modern')
    </div>

    <!-- Photo Lightbox Modal (for Emerald Editorial) -->
    <div x-show="lightboxOpen" x-cloak
         x-transition.opacity
         @keydown.escape.window="lightboxOpen = false"
         @click.self="lightboxOpen = false"
         class="fixed inset-0 z-[100] bg-black/90 backdrop-blur-sm flex items-center justify-center p-4">
        <button @click="lightboxOpen = false" class="absolute top-6 right-6 text-white/80 hover:text-white text-3xl leading-none cursor-pointer">&times;</button>
        <img :src="lightboxImage" alt="Wedding Gallery" class="max-h-[88vh] max-w-full rounded-xl shadow-2xl border border-white/10">
    </div>

    @livewireScripts

    <script>
        function weddingApp() {
            return {
                design: 'kasavu',
                envelopeOpened: false,
                royalOpened: false,
                lightboxOpen: false,
                lightboxImage: '',
                days: '00',
                hours: '00',
                minutes: '00',
                seconds: '00',

                openLightbox(src) {
                    this.lightboxImage = src;
                    this.lightboxOpen = true;
                },

                initCountdown() {
                    const target = new Date('2027-01-20T10:15:00+05:30').getTime();
                    const update = () => {
                        const now = new Date().getTime();
                        const diff = Math.max(0, target - now);
                        this.days = String(Math.floor(diff / (1000 * 60 * 60 * 24))).padStart(2, '0');
                        this.hours = String(Math.floor((diff / (1000 * 60 * 60)) % 24)).padStart(2, '0');
                        this.minutes = String(Math.floor((diff / 1000 / 60) % 60)).padStart(2, '0');
                        this.seconds = String(Math.floor((diff / 1000) % 60)).padStart(2, '0');
                    };
                    update();
                    setInterval(update, 1000);
                },

                downloadICS(title, location, startUtc, endUtc, description) {
                    const ics = [
                        'BEGIN:VCALENDAR',
                        'VERSION:2.0',
                        'PRODID:-//Abildas and Archana//Wedding//EN',
                        'BEGIN:VEVENT',
                        `SUMMARY:${title}`,
                        `LOCATION:${location}`,
                        `DESCRIPTION:${description}`,
                        `DTSTART:${startUtc}`,
                        `DTEND:${endUtc}`,
                        'END:VEVENT',
                        'END:VCALENDAR'
                    ].join('\r\n');

                    const blob = new Blob([ics], { type: 'text/calendar;charset=utf-8' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `${title.toLowerCase().replace(/\s+/g, '-')}.ics`;
                    a.click();
                    URL.revokeObjectURL(url);
                }
            }
        }
    </script>
</body>
</html>