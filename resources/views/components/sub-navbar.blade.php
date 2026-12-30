<nav aria-label="Menu publik" class="w-full bg-white border-b-[3px] border-[#1A1A2E] py-2 overflow-x-auto scrollbar-none">
    <div class="flex items-center gap-2.5 md:gap-3 px-4 md:px-8 mx-auto max-w-6xl w-max text-xs md:text-sm font-heading font-extrabold">

        <!-- Link 1: Utama -->
        <a href="{{ route('landing') }}"
           class="min-h-[44px] px-4 py-2 rounded-xl border-[3px] border-[#1A1A2E] transition-all whitespace-nowrap inline-flex items-center gap-2 cursor-pointer focus-visible:outline-[3px] focus-visible:outline-[#7B2FF7] focus-visible:outline-offset-2 {{ request()->routeIs('landing') ? 'bg-[#FFE156] text-[#1A1A2E] shadow-[2px_2px_0px_#1A1A2E]' : 'bg-white hover:bg-[#FFFBEB] text-[#1A1A2E] shadow-[2px_2px_0px_#1A1A2E]' }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/>
            </svg>
            <span>Utama</span>
        </a>

        <!-- Link 2: Berita -->
        <a href="{{ route('news.index') }}"
           class="min-h-[44px] px-4 py-2 rounded-xl border-[3px] border-[#1A1A2E] transition-all whitespace-nowrap inline-flex items-center gap-2 cursor-pointer focus-visible:outline-[3px] focus-visible:outline-[#7B2FF7] focus-visible:outline-offset-2 {{ request()->routeIs('news.*') ? 'bg-[#FFE156] text-[#1A1A2E] shadow-[2px_2px_0px_#1A1A2E]' : 'bg-white hover:bg-[#FFFBEB] text-[#1A1A2E] shadow-[2px_2px_0px_#1A1A2E]' }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 4h14v16H4z"/><path d="M18 8h2v12H6"/><path d="M8 9h6"/><path d="M8 13h6"/><path d="M8 17h4"/>
            </svg>
            <span>Berita</span>
        </a>

        <!-- Link 3: Kontak -->
        <a href="{{ route('contact.index') }}"
           class="min-h-[44px] px-4 py-2 rounded-xl border-[3px] border-[#1A1A2E] transition-all whitespace-nowrap inline-flex items-center gap-2 cursor-pointer focus-visible:outline-[3px] focus-visible:outline-[#7B2FF7] focus-visible:outline-offset-2 {{ request()->routeIs('contact.*') ? 'bg-[#FFE156] text-[#1A1A2E] shadow-[2px_2px_0px_#1A1A2E]' : 'bg-white hover:bg-[#FFFBEB] text-[#1A1A2E] shadow-[2px_2px_0px_#1A1A2E]' }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
            </svg>
            <span>Kontak</span>
        </a>

        <!-- Link 4: Photobooth Digital -->
        <a href="{{ route('photobooth.index') }}"
           class="min-h-[44px] px-4 py-2 rounded-xl border-[3px] border-[#1A1A2E] transition-all whitespace-nowrap inline-flex items-center gap-2 cursor-pointer focus-visible:outline-[3px] focus-visible:outline-[#7B2FF7] focus-visible:outline-offset-2 {{ request()->routeIs('photobooth.*') ? 'bg-[#FFE156] text-[#1A1A2E] shadow-[2px_2px_0px_#1A1A2E]' : 'bg-[#FF6B9D] hover:bg-[#ff578f] text-[#1A1A2E] shadow-[2px_2px_0px_#1A1A2E]' }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13.5" r="3.5"/>
            </svg>
            <span>Photobooth Digital</span>
            <span class="px-1.5 py-0.5 bg-[#FFE156] text-[#1A1A2E] text-[10px] rounded-md border-[2px] border-[#1A1A2E] font-extrabold">BARU</span>
        </a>

    </div>
</nav>
