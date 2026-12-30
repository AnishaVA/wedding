<div class="max-w-4xl mx-auto px-4 py-12">
    <h2 class="font-serif text-3xl text-center text-[#5A181D] mb-2">RSVP & Blessings</h2>
    <p class="text-center text-[#5A181D]/70 mb-8 text-sm">Kindly share your confirmation and warm wishes for Abildas & Archana</p>

    @if ($submitted)
        <div class="mb-6 p-4 rounded-xl bg-[#FDFBF7] border border-[#C89B3C] text-center text-[#5A181D]">
            Thank you for your blessings! Your message has been added to the wall.
        </div>
    @endif

    <form wire:submit="save" class="bg-[#FDFBF7] border border-[#C89B3C]/40 rounded-2xl p-6 shadow-sm space-y-4 mb-10">
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#5A181D]/80 mb-1">Your Name / Family</label>
                <input type="text" wire:model="name" class="w-full rounded-lg border border-[#C89B3C]/50 px-3 py-2 bg-white focus:outline-none focus:border-[#7B1E26]" placeholder="e.g., Ramesh & Family">
                @error('name') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-[#5A181D]/80 mb-1">Attendance</label>
                    <select wire:model.live="attendance" class="w-full rounded-lg border border-[#C89B3C]/50 px-3 py-2 bg-white">
                        <option value="Attending">Attending</option>
                        <option value="Sending Blessings">Sending Blessings</option>
                    </select>
                </div>
                @if ($attendance === 'Attending')
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-[#5A181D]/80 mb-1">Guests</label>
                        <input type="number" wire:model="guests" min="1" max="15" class="w-full rounded-lg border border-[#C89B3C]/50 px-3 py-2 bg-white">
                    </div>
                @endif
            </div>
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-[#5A181D]/80 mb-1">Your Blessing / Wish</label>
            <textarea wire:model="message" rows="3" class="w-full rounded-lg border border-[#C89B3C]/50 px-3 py-2 bg-white" placeholder="Wishing you a lifetime of love and happiness..."></textarea>
            @error('message') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
        </div>

        <button type="submit" wire:loading.attr="disabled" class="w-full md:w-auto px-8 py-2.5 rounded-full bg-[#7B1E26] text-[#FDFBF7] font-medium hover:bg-[#5A181D] transition">
            <span wire:loading.remove>Send Wishes & RSVP</span>
            <span wire:loading>Sending...</span>
        </button>
    </form>

    <div class="grid md:grid-cols-2 gap-4">
        @forelse ($blessings as $item)
            <div class="p-5 rounded-xl bg-white/80 border border-[#C89B3C]/30 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="font-semibold text-[#5A181D]">{{ $item->name }}</h4>
                    <span class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded-full {{ $item->attendance === 'Attending' ? 'bg-[#C89B3C]/20 text-[#7B1E26]' : 'bg-stone-200 text-stone-700' }}">
                        {{ $item->attendance }}
                    </span>
                </div>
                <p class="text-sm text-[#5A181D]/80 italic">"{{ $item->message }}"</p>
            </div>
        @empty
            <p class="text-center text-sm text-[#5A181D]/60 md:col-span-2">Be the first to leave your blessings!</p>
        @endforelse
    </div>
</div>