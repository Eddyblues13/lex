@php
    $currencyToFlag = [
        'GBP' => 'gb',
        'USD' => 'us',
        'EUR' => 'eu',
        'CAD' => 'ca',
        'NGN' => 'ng',
        'BRL' => 'br',
        'MXN' => 'es',
    ];
    $defaultFlag = $currencyToFlag[strtoupper((string) (Auth::user()->currency ?? 'USD'))] ?? 'us';
@endphp
<div class="relative"
    x-data="{
        langOpen: false,
        activeFlag: '{{ $defaultFlag }}',
        activeLabel: '{{ $defaultFlag === 'gb' ? 'English (UK)' : 'English (US)' }}',
        init() {
            const saved = localStorage.getItem('lex_portal_flag');
            if (saved && ['us','gb','es','fr','pt','de'].includes(saved)) {
                this.activeFlag = saved;
            }
        },
        selectLang(flag, gtranslateCode, label) {
            this.activeFlag = flag;
            this.activeLabel = label;
            this.langOpen = false;
            localStorage.setItem('lex_portal_flag', flag);
            if (typeof window.doGTranslate === 'function') {
                window.doGTranslate('en|' + gtranslateCode);
            } else {
                const combo = document.querySelector('.goog-te-combo');
                if (combo) {
                    combo.value = gtranslateCode;
                    combo.dispatchEvent(new Event('change'));
                }
            }
        }
    }"
    @keydown.escape.window="langOpen = false">
    <button type="button"
        @click="langOpen = !langOpen; notificationsOpen = false; userDropdownOpen = false"
        :aria-expanded="langOpen.toString()"
        aria-label="Select language or region"
        class="inline-flex items-center gap-1.5 rounded-xl border-[1.5px] border-[#016646] bg-white px-3 py-1.5 text-xs font-medium text-[#141f1b] shadow-[0_1px_2px_rgba(0,0,0,0.04)] hover:bg-[#eef7f4] focus:outline-none focus:ring-2 focus:ring-[#016646]/30 transition-colors min-h-[34px]">
        <!-- US Flag -->
        <svg x-show="activeFlag === 'us'" class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 28 20" aria-hidden="true">
            <rect width="28" height="20" fill="#fff"/>
            <path d="M0 1.5h28M0 4.5h28M0 7.5h28M0 10.5h28M0 13.5h28M0 16.5h28M0 19.5h28" stroke="#B22234" stroke-width="1.5"/>
            <rect width="12.5" height="10.8" fill="#3C3B6E"/>
            <g fill="#fff">
                <circle cx="2.5" cy="2.3" r="0.65"/><circle cx="6.2" cy="2.3" r="0.65"/><circle cx="10" cy="2.3" r="0.65"/>
                <circle cx="4.3" cy="4.4" r="0.65"/><circle cx="8.1" cy="4.4" r="0.65"/>
                <circle cx="2.5" cy="6.5" r="0.65"/><circle cx="6.2" cy="6.5" r="0.65"/><circle cx="10" cy="6.5" r="0.65"/>
                <circle cx="4.3" cy="8.6" r="0.65"/><circle cx="8.1" cy="8.6" r="0.65"/>
            </g>
        </svg>
        <!-- UK Flag -->
        <svg x-show="activeFlag === 'gb'" x-cloak class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 28 20" aria-hidden="true">
            <rect width="28" height="20" fill="#012169"/>
            <path d="M0 0l28 20M28 0L0 20" stroke="#fff" stroke-width="3.4"/>
            <path d="M0 0l28 20M28 0L0 20" stroke="#C8102E" stroke-width="1.8"/>
            <path d="M14 0v20M0 10h28" stroke="#fff" stroke-width="5.2"/>
            <path d="M14 0v20M0 10h28" stroke="#C8102E" stroke-width="3"/>
        </svg>
        <!-- EU Flag -->
        <svg x-show="activeFlag === 'eu'" x-cloak class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 28 20" aria-hidden="true">
            <rect width="28" height="20" fill="#003399"/>
            <circle cx="14" cy="10" r="5" fill="none" stroke="#FFCC00" stroke-width="1.3" stroke-dasharray="1.1 2.2"/>
        </svg>
        <!-- Spain Flag -->
        <svg x-show="activeFlag === 'es'" x-cloak class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 28 20" aria-hidden="true">
            <rect width="28" height="20" fill="#AA151B"/>
            <rect y="5" width="28" height="10" fill="#F1BF00"/>
        </svg>
        <!-- France Flag -->
        <svg x-show="activeFlag === 'fr'" x-cloak class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 28 20" aria-hidden="true">
            <rect width="9.33" height="20" fill="#002395"/>
            <rect x="9.33" width="9.34" height="20" fill="#fff"/>
            <rect x="18.67" width="9.33" height="20" fill="#ED2939"/>
        </svg>
        <!-- Portugal / Brazil Flag -->
        <svg x-show="activeFlag === 'pt'" x-cloak class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 28 20" aria-hidden="true">
            <rect width="11" height="20" fill="#006600"/>
            <rect x="11" width="17" height="20" fill="#FF0000"/>
            <circle cx="11" cy="10" r="3" fill="#FFCC00"/>
        </svg>
        <!-- Germany Flag -->
        <svg x-show="activeFlag === 'de'" x-cloak class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 28 20" aria-hidden="true">
            <rect width="28" height="6.67" fill="#000"/>
            <rect y="6.67" width="28" height="6.67" fill="#DD0000"/>
            <rect y="13.34" width="28" height="6.66" fill="#FFCE00"/>
        </svg>
        <!-- Canada Flag -->
        <svg x-show="activeFlag === 'ca'" x-cloak class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 28 20" aria-hidden="true">
            <rect width="7" height="20" fill="#FF0000"/>
            <rect x="7" width="14" height="20" fill="#fff"/>
            <rect x="21" width="7" height="20" fill="#FF0000"/>
            <circle cx="14" cy="10" r="3.2" fill="#FF0000"/>
        </svg>
        <!-- Nigeria Flag -->
        <svg x-show="activeFlag === 'ng'" x-cloak class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 28 20" aria-hidden="true">
            <rect width="9.33" height="20" fill="#008751"/>
            <rect x="9.33" width="9.34" height="20" fill="#fff"/>
            <rect x="18.67" width="9.33" height="20" fill="#008751"/>
        </svg>
        <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-[#5c6863]" aria-hidden="true"></i>
    </button>

    <div x-show="langOpen"
        x-cloak
        @click.away="langOpen = false"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute left-1/2 -translate-x-1/2 md:left-auto md:right-0 md:translate-x-0 mt-2 w-44 rounded-xl shadow-lg bg-white ring-1 ring-black/5 py-1.5 z-50">
        <button type="button" @click="selectLang('us', 'en', 'English (US)')"
            class="w-full px-3.5 py-2 text-left text-xs font-medium text-[#141f1b] hover:bg-[#eef7f4] flex items-center justify-between">
            <span>English (US)</span>
            <span x-show="activeFlag === 'us'" class="w-1.5 h-1.5 rounded-full bg-[#016646]"></span>
        </button>
        <button type="button" @click="selectLang('gb', 'en', 'English (UK)')"
            class="w-full px-3.5 py-2 text-left text-xs font-medium text-[#141f1b] hover:bg-[#eef7f4] flex items-center justify-between">
            <span>English (UK)</span>
            <span x-show="activeFlag === 'gb'" class="w-1.5 h-1.5 rounded-full bg-[#016646]"></span>
        </button>
        <button type="button" @click="selectLang('es', 'es', 'Español')"
            class="w-full px-3.5 py-2 text-left text-xs font-medium text-[#141f1b] hover:bg-[#eef7f4] flex items-center justify-between">
            <span>Español</span>
            <span x-show="activeFlag === 'es'" class="w-1.5 h-1.5 rounded-full bg-[#016646]"></span>
        </button>
        <button type="button" @click="selectLang('fr', 'fr', 'Français')"
            class="w-full px-3.5 py-2 text-left text-xs font-medium text-[#141f1b] hover:bg-[#eef7f4] flex items-center justify-between">
            <span>Français</span>
            <span x-show="activeFlag === 'fr'" class="w-1.5 h-1.5 rounded-full bg-[#016646]"></span>
        </button>
        <button type="button" @click="selectLang('pt', 'pt', 'Português')"
            class="w-full px-3.5 py-2 text-left text-xs font-medium text-[#141f1b] hover:bg-[#eef7f4] flex items-center justify-between">
            <span>Português</span>
            <span x-show="activeFlag === 'pt'" class="w-1.5 h-1.5 rounded-full bg-[#016646]"></span>
        </button>
        <button type="button" @click="selectLang('de', 'de', 'Deutsch')"
            class="w-full px-3.5 py-2 text-left text-xs font-medium text-[#141f1b] hover:bg-[#eef7f4] flex items-center justify-between">
            <span>Deutsch</span>
            <span x-show="activeFlag === 'de'" class="w-1.5 h-1.5 rounded-full bg-[#016646]"></span>
        </button>
    </div>
</div>
