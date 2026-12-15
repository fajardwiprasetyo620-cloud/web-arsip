<div x-data="{ showTop: false }"
     @scroll.window="showTop = (window.pageYOffset > 250)"
     class="fixed bottom-6 right-6 z-30 pointer-events-none">
    
    <button type="button"
            x-show="showTop"
            x-cloak
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 scale-75"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 scale-75"
            title="Kembali ke Bagian Paling Atas"
            aria-label="Kembali ke atas"
            class="pointer-events-auto group relative flex items-center justify-center w-11 h-11 sm:w-12 sm:h-12 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white rounded-full shadow-lg hover:shadow-xl hover:shadow-emerald-600/30 border-2 border-white transition-all duration-200 cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
        
        <svg class="w-5 h-5 sm:w-6 sm:h-6 transition-transform duration-200 group-hover:-translate-y-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>

        <!-- Tooltip Hover -->
        <span class="absolute right-full mr-3 px-2.5 py-1 bg-slate-900/90 text-white text-[11px] font-bold rounded-lg shadow-md whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none hidden sm:block">
            Kembali ke Atas
        </span>
    </button>
</div>
