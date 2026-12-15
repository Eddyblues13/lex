@once
@php
    $currencyToFlag = [
        'GBP' => 'gb',
        'USD' => 'us',
        'EUR' => 'eu',
        'CAD' => 'ca',
        'NGN' => 'ng',
        'BRL' => 'pt',
        'MXN' => 'es',
    ];
    $defaultFlag = $currencyToFlag[strtoupper((string) (Auth::user()->currency ?? 'USD'))] ?? 'us';
@endphp
<script>
    window.__lexDefaultFlag = '{{ $defaultFlag }}';
    window.__lexLanguages = [
        { flag: 'us', code: 'en', badge: 'EN', name: 'English (US)', native: 'English' },
        { flag: 'gb', code: 'en', badge: 'UK', name: 'English (UK)', native: 'English' },
        { flag: 'af', code: 'af', badge: 'AF', name: 'Afrikaans', native: 'Afrikaans' },
        { flag: 'sq', code: 'sq', badge: 'SQ', name: 'Albanian', native: 'Shqip' },
        { flag: 'am', code: 'am', badge: 'AM', name: 'Amharic', native: 'አማርኛ' },
        { flag: 'ar', code: 'ar', badge: 'AR', name: 'Arabic', native: 'العربية' },
        { flag: 'hy', code: 'hy', badge: 'HY', name: 'Armenian', native: 'Հայերեն' },
        { flag: 'as', code: 'as', badge: 'AS', name: 'Assamese', native: 'অসমীয়া' },
        { flag: 'ay', code: 'ay', badge: 'AY', name: 'Aymara', native: 'Aymar aru' },
        { flag: 'az', code: 'az', badge: 'AZ', name: 'Azerbaijani', native: 'Azərbaycan' },
        { flag: 'bm', code: 'bm', badge: 'BM', name: 'Bambara', native: 'Bamanankan' },
        { flag: 'eu', code: 'eu', badge: 'EU', name: 'Basque', native: 'Euskara' },
        { flag: 'be', code: 'be', badge: 'BE', name: 'Belarusian', native: 'Беларуская' },
        { flag: 'bn', code: 'bn', badge: 'BN', name: 'Bengali', native: 'বাংলা' },
        { flag: 'bho', code: 'bho', badge: 'BH', name: 'Bhojpuri', native: 'भोजपुरी' },
        { flag: 'bs', code: 'bs', badge: 'BS', name: 'Bosnian', native: 'Bosanski' },
        { flag: 'bg', code: 'bg', badge: 'BG', name: 'Bulgarian', native: 'Български' },
        { flag: 'ca', code: 'ca', badge: 'CA', name: 'Catalan', native: 'Català' },
        { flag: 'ceb', code: 'ceb', badge: 'CB', name: 'Cebuano', native: 'Binisaya' },
        { flag: 'ny', code: 'ny', badge: 'NY', name: 'Chichewa', native: 'ChiCheŵa' },
        { flag: 'zh-CN', code: 'zh-CN', badge: 'ZH', name: 'Chinese (Simplified)', native: '简体中文' },
        { flag: 'zh-TW', code: 'zh-TW', badge: 'TW', name: 'Chinese (Traditional)', native: '繁體中文' },
        { flag: 'co', code: 'co', badge: 'CO', name: 'Corsican', native: 'Corsu' },
        { flag: 'hr', code: 'hr', badge: 'HR', name: 'Croatian', native: 'Hrvatski' },
        { flag: 'cs', code: 'cs', badge: 'CS', name: 'Czech', native: 'Čeština' },
        { flag: 'da', code: 'da', badge: 'DA', name: 'Danish', native: 'Dansk' },
        { flag: 'dv', code: 'dv', badge: 'DV', name: 'Dhivehi', native: 'ދިވެހި' },
        { flag: 'doi', code: 'doi', badge: 'DO', name: 'Dogri', native: 'डोगरी' },
        { flag: 'nl', code: 'nl', badge: 'NL', name: 'Dutch', native: 'Nederlands' },
        { flag: 'eo', code: 'eo', badge: 'EO', name: 'Esperanto', native: 'Esperanto' },
        { flag: 'et', code: 'et', badge: 'ET', name: 'Estonian', native: 'Eesti' },
        { flag: 'ee', code: 'ee', badge: 'EE', name: 'Ewe', native: 'Eʋegbe' },
        { flag: 'tl', code: 'tl', badge: 'TL', name: 'Filipino', native: 'Tagalog' },
        { flag: 'fi', code: 'fi', badge: 'FI', name: 'Finnish', native: 'Suomi' },
        { flag: 'fr', code: 'fr', badge: 'FR', name: 'French', native: 'Français' },
        { flag: 'fy', code: 'fy', badge: 'FY', name: 'Frisian', native: 'Frysk' },
        { flag: 'gl', code: 'gl', badge: 'GL', name: 'Galician', native: 'Galego' },
        { flag: 'ka', code: 'ka', badge: 'KA', name: 'Georgian', native: 'ქართული' },
        { flag: 'de', code: 'de', badge: 'DE', name: 'German', native: 'Deutsch' },
        { flag: 'el', code: 'el', badge: 'EL', name: 'Greek', native: 'Ελληνικά' },
        { flag: 'gn', code: 'gn', badge: 'GN', name: 'Guarani', native: 'Avañeʼẽ' },
        { flag: 'gu', code: 'gu', badge: 'GU', name: 'Gujarati', native: 'ગુજરાતી' },
        { flag: 'ht', code: 'ht', badge: 'HT', name: 'Haitian Creole', native: 'Kreyòl ayisyen' },
        { flag: 'ha', code: 'ha', badge: 'HA', name: 'Hausa', native: 'Hausa' },
        { flag: 'haw', code: 'haw', badge: 'HW', name: 'Hawaiian', native: 'ʻŌlelo Hawaiʻi' },
        { flag: 'iw', code: 'iw', badge: 'HE', name: 'Hebrew', native: 'עברית' },
        { flag: 'hi', code: 'hi', badge: 'HI', name: 'Hindi', native: 'हिन्दी' },
        { flag: 'hmn', code: 'hmn', badge: 'HM', name: 'Hmong', native: 'Hmoob' },
        { flag: 'hu', code: 'hu', badge: 'HU', name: 'Hungarian', native: 'Magyar' },
        { flag: 'is', code: 'is', badge: 'IS', name: 'Icelandic', native: 'Íslenska' },
        { flag: 'ig', code: 'ig', badge: 'IG', name: 'Igbo', native: 'Asụsụ Igbo' },
        { flag: 'ilo', code: 'ilo', badge: 'IL', name: 'Ilocano', native: 'Ilokano' },
        { flag: 'id', code: 'id', badge: 'ID', name: 'Indonesian', native: 'Bahasa Indonesia' },
        { flag: 'ga', code: 'ga', badge: 'GA', name: 'Irish', native: 'Gaeilge' },
        { flag: 'it', code: 'it', badge: 'IT', name: 'Italian', native: 'Italiano' },
        { flag: 'ja', code: 'ja', badge: 'JA', name: 'Japanese', native: '日本語' },
        { flag: 'jw', code: 'jw', badge: 'JW', name: 'Javanese', native: 'Basa Jawa' },
        { flag: 'kn', code: 'kn', badge: 'KN', name: 'Kannada', native: 'ಕನ್ನಡ' },
        { flag: 'kk', code: 'kk', badge: 'KK', name: 'Kazakh', native: 'Қазақша' },
        { flag: 'km', code: 'km', badge: 'KM', name: 'Khmer', native: 'ភាសាខ្មែរ' },
        { flag: 'rw', code: 'rw', badge: 'RW', name: 'Kinyarwanda', native: 'Ikinyarwanda' },
        { flag: 'gom', code: 'gom', badge: 'KO', name: 'Konkani', native: 'कोंकणी' },
        { flag: 'ko', code: 'ko', badge: 'KO', name: 'Korean', native: '한국어' },
        { flag: 'kri', code: 'kri', badge: 'KR', name: 'Krio', native: 'Krio' },
        { flag: 'ku', code: 'ku', badge: 'KU', name: 'Kurdish (Kurmanji)', native: 'Kurmancî' },
        { flag: 'ckb', code: 'ckb', badge: 'CK', name: 'Kurdish (Sorani)', native: 'سۆرانی' },
        { flag: 'ky', code: 'ky', badge: 'KY', name: 'Kyrgyz', native: 'Кыргызча' },
        { flag: 'lo', code: 'lo', badge: 'LO', name: 'Lao', native: 'ລາວ' },
        { flag: 'la', code: 'la', badge: 'LA', name: 'Latin', native: 'Latina' },
        { flag: 'lv', code: 'lv', badge: 'LV', name: 'Latvian', native: 'Latviešu' },
        { flag: 'ln', code: 'ln', badge: 'LN', name: 'Lingala', native: 'Lingála' },
        { flag: 'lt', code: 'lt', badge: 'LT', name: 'Lithuanian', native: 'Lietuvių' },
        { flag: 'lg', code: 'lg', badge: 'LG', name: 'Luganda', native: 'Oluganda' },
        { flag: 'lb', code: 'lb', badge: 'LB', name: 'Luxembourgish', native: 'Lëtzebuergesch' },
        { flag: 'mk', code: 'mk', badge: 'MK', name: 'Macedonian', native: 'Македонски' },
        { flag: 'mai', code: 'mai', badge: 'MA', name: 'Maithili', native: 'मैथिली' },
        { flag: 'mg', code: 'mg', badge: 'MG', name: 'Malagasy', native: 'Malagasy' },
        { flag: 'ms', code: 'ms', badge: 'MS', name: 'Malay', native: 'Bahasa Melayu' },
        { flag: 'ml', code: 'ml', badge: 'ML', name: 'Malayalam', native: 'മലയാളം' },
        { flag: 'mt', code: 'mt', badge: 'MT', name: 'Maltese', native: 'Malti' },
        { flag: 'mi', code: 'mi', badge: 'MI', name: 'Maori', native: 'Māori' },
        { flag: 'mr', code: 'mr', badge: 'MR', name: 'Marathi', native: 'मराठी' },
        { flag: 'mni-Mtei', code: 'mni-Mtei', badge: 'MN', name: 'Meiteilon (Manipuri)', native: 'ꯃꯩꯇꯩꯂꯣꯟ' },
        { flag: 'lus', code: 'lus', badge: 'LU', name: 'Mizo', native: 'Mizo ṭawng' },
        { flag: 'mn', code: 'mn', badge: 'MN', name: 'Mongolian', native: 'Монгол' },
        { flag: 'my', code: 'my', badge: 'MY', name: 'Myanmar (Burmese)', native: 'မြန်မာ' },
        { flag: 'ne', code: 'ne', badge: 'NE', name: 'Nepali', native: 'नेपाली' },
        { flag: 'no', code: 'no', badge: 'NO', name: 'Norwegian', native: 'Norsk' },
        { flag: 'or', code: 'or', badge: 'OR', name: 'Odia (Oriya)', native: 'ଓଡ଼ିଆ' },
        { flag: 'om', code: 'om', badge: 'OM', name: 'Oromo', native: 'Afaan Oromoo' },
        { flag: 'ps', code: 'ps', badge: 'PS', name: 'Pashto', native: 'پښتو' },
        { flag: 'fa', code: 'fa', badge: 'FA', name: 'Persian', native: 'فارسی' },
        { flag: 'pl', code: 'pl', badge: 'PL', name: 'Polish', native: 'Polski' },
        { flag: 'pt', code: 'pt', badge: 'PT', name: 'Portuguese', native: 'Português' },
        { flag: 'pa', code: 'pa', badge: 'PA', name: 'Punjabi', native: 'ਪੰਜਾਬੀ' },
        { flag: 'qu', code: 'qu', badge: 'QU', name: 'Quechua', native: 'Runasimi' },
        { flag: 'ro', code: 'ro', badge: 'RO', name: 'Romanian', native: 'Română' },
        { flag: 'ru', code: 'ru', badge: 'RU', name: 'Russian', native: 'Русский' },
        { flag: 'sm', code: 'sm', badge: 'SM', name: 'Samoan', native: 'Gagana Sāmoa' },
        { flag: 'sa', code: 'sa', badge: 'SA', name: 'Sanskrit', native: 'संस्कृतम्' },
        { flag: 'gd', code: 'gd', badge: 'GD', name: 'Scots Gaelic', native: 'Gàidhlig' },
        { flag: 'nso', code: 'nso', badge: 'NS', name: 'Sepedi', native: 'Sepedi' },
        { flag: 'sr', code: 'sr', badge: 'SR', name: 'Serbian', native: 'Српски' },
        { flag: 'st', code: 'st', badge: 'ST', name: 'Sesotho', native: 'Sesotho' },
        { flag: 'sn', code: 'sn', badge: 'SN', name: 'Shona', native: 'ChiShona' },
        { flag: 'sd', code: 'sd', badge: 'SD', name: 'Sindhi', native: 'سنڌي' },
        { flag: 'si', code: 'si', badge: 'SI', name: 'Sinhala', native: 'සිංහල' },
        { flag: 'sk', code: 'sk', badge: 'SK', name: 'Slovak', native: 'Slovenčina' },
        { flag: 'sl', code: 'sl', badge: 'SL', name: 'Slovenian', native: 'Slovenščina' },
        { flag: 'so', code: 'so', badge: 'SO', name: 'Somali', native: 'Soomaali' },
        { flag: 'es', code: 'es', badge: 'ES', name: 'Spanish', native: 'Español' },
        { flag: 'su', code: 'su', badge: 'SU', name: 'Sundanese', native: 'Basa Sunda' },
        { flag: 'sw', code: 'sw', badge: 'SW', name: 'Swahili', native: 'Kiswahili' },
        { flag: 'sv', code: 'sv', badge: 'SV', name: 'Swedish', native: 'Svenska' },
        { flag: 'tg', code: 'tg', badge: 'TG', name: 'Tajik', native: 'Тоҷикӣ' },
        { flag: 'ta', code: 'ta', badge: 'TA', name: 'Tamil', native: 'தமிழ்' },
        { flag: 'tt', code: 'tt', badge: 'TT', name: 'Tatar', native: 'Татар' },
        { flag: 'te', code: 'te', badge: 'TE', name: 'Telugu', native: 'తెలుగు' },
        { flag: 'th', code: 'th', badge: 'TH', name: 'Thai', native: 'ไทย' },
        { flag: 'ti', code: 'ti', badge: 'TI', name: 'Tigrinya', native: 'ትግርኛ' },
        { flag: 'ts', code: 'ts', badge: 'TS', name: 'Tsonga', native: 'Xitsonga' },
        { flag: 'tr', code: 'tr', badge: 'TR', name: 'Turkish', native: 'Türkçe' },
        { flag: 'tk', code: 'tk', badge: 'TK', name: 'Turkmen', native: 'Türkmençe' },
        { flag: 'ak', code: 'ak', badge: 'AK', name: 'Twi (Akan)', native: 'Twi' },
        { flag: 'uk', code: 'uk', badge: 'UK', name: 'Ukrainian', native: 'Українська' },
        { flag: 'ur', code: 'ur', badge: 'UR', name: 'Urdu', native: 'اردو' },
        { flag: 'ug', code: 'ug', badge: 'UG', name: 'Uyghur', native: 'ئۇيغۇرچە' },
        { flag: 'uz', code: 'uz', badge: 'UZ', name: 'Uzbek', native: 'Oʻzbekcha' },
        { flag: 'vi', code: 'vi', badge: 'VI', name: 'Vietnamese', native: 'Tiếng Việt' },
        { flag: 'cy', code: 'cy', badge: 'CY', name: 'Welsh', native: 'Cymraeg' },
        { flag: 'xh', code: 'xh', badge: 'XH', name: 'Xhosa', native: 'isiXhosa' },
        { flag: 'yi', code: 'yi', badge: 'YI', name: 'Yiddish', native: 'ייִדיש' },
        { flag: 'yo', code: 'yo', badge: 'YO', name: 'Yoruba', native: 'Èdè Yorùbá' },
        { flag: 'zu', code: 'zu', badge: 'ZU', name: 'Zulu', native: 'isiZulu' }
    ];

    window.__lexApplyTranslation = function (code, attempt) {
        attempt = attempt || 0;
        var target = code || 'en';
        var cookieVal = target === 'en' ? '/en/en' : ('/en/' + target);
        document.cookie = 'googtrans=' + cookieVal + ';path=/;SameSite=Lax';
        if (window.location.hostname && window.location.hostname.indexOf('.') !== -1) {
            document.cookie = 'googtrans=' + cookieVal + ';domain=.' + window.location.hostname + ';path=/;SameSite=Lax';
        }

        if (typeof window.doGTranslate === 'function') {
            window.doGTranslate('en|' + target);
            return true;
        }

        var combo = document.querySelector('.goog-te-combo');
        if (combo) {
            if (!Array.from(combo.options).some(function (o) { return o.value === target; })) {
                var opt = document.createElement('option');
                opt.value = target;
                opt.text = target;
                combo.appendChild(opt);
            }
            combo.value = target;
            combo.dispatchEvent(new Event('change'));
            return true;
        }

        if (attempt === 10 && typeof window.loadNativeGoogleTranslateFallback === 'function') {
            window.loadNativeGoogleTranslateFallback();
        }

        if (attempt < 45) {
            setTimeout(function () {
                window.__lexApplyTranslation(target, attempt + 1);
            }, 150);
        }
        return false;
    };
</script>
@endonce

<div class="relative notranslate" translate="no"
    x-data="{
        langOpen: false,
        search: '',
        activeFlag: window.__lexDefaultFlag || 'us',
        activeCode: 'en',
        activeBadge: 'EN',
        activeLabel: (window.__lexDefaultFlag === 'gb') ? 'English (UK)' : 'English (US)',
        languages: window.__lexLanguages || [],
        get filteredLanguages() {
            const q = this.search.trim().toLowerCase();
            if (!q) return this.languages;
            return this.languages.filter((l) =>
                l.name.toLowerCase().includes(q) ||
                l.native.toLowerCase().includes(q) ||
                l.code.toLowerCase().includes(q)
            );
        },
        init() {
            const savedFlag = localStorage.getItem('lex_portal_flag');
            const savedCode = localStorage.getItem('lex_portal_lang_code');
            if (savedCode) {
                const match = this.languages.find((l) => l.code === savedCode && (!savedFlag || l.flag === savedFlag))
                    || this.languages.find((l) => l.code === savedCode);
                if (match) {
                    this.activeFlag = match.flag;
                    this.activeCode = match.code;
                    this.activeBadge = match.badge;
                    this.activeLabel = match.name;
                    if (match.code !== 'en') {
                        window.__lexApplyTranslation(match.code);
                    }
                }
            } else if (savedFlag) {
                const match = this.languages.find((l) => l.flag === savedFlag);
                if (match) {
                    this.activeFlag = match.flag;
                    this.activeCode = match.code;
                    this.activeBadge = match.badge;
                    this.activeLabel = match.name;
                }
            }

            window.addEventListener('lex-language-changed', (e) => {
                if (e.detail) {
                    this.activeFlag = e.detail.flag;
                    this.activeCode = e.detail.code;
                    this.activeBadge = e.detail.badge;
                    this.activeLabel = e.detail.name;
                }
            });

            setTimeout(() => this.syncLiveGoogleLanguages(), 1800);
        },
        syncLiveGoogleLanguages() {
            const combo = document.querySelector('.goog-te-combo');
            if (!combo || !combo.options) return;
            const known = new Set(this.languages.map((l) => l.code));
            let added = false;
            Array.from(combo.options).forEach((opt) => {
                if (opt.value && !known.has(opt.value)) {
                    known.add(opt.value);
                    this.languages.push({
                        flag: opt.value,
                        code: opt.value,
                        badge: opt.value.slice(0, 2).toUpperCase(),
                        name: opt.text || opt.value,
                        native: opt.text || opt.value
                    });
                    added = true;
                }
            });
            if (added) {
                this.languages = [...this.languages];
            }
        },
        openMenu() {
            this.langOpen = !this.langOpen;
            if (typeof notificationsOpen !== 'undefined') notificationsOpen = false;
            if (typeof userDropdownOpen !== 'undefined') userDropdownOpen = false;
            if (this.langOpen) {
                this.syncLiveGoogleLanguages();
                this.$nextTick(() => {
                    if (this.$refs.langSearch) this.$refs.langSearch.focus();
                });
            }
        },
        selectLang(lang) {
            this.activeFlag = lang.flag;
            this.activeCode = lang.code;
            this.activeBadge = lang.badge;
            this.activeLabel = lang.name;
            this.langOpen = false;
            this.search = '';
            localStorage.setItem('lex_portal_flag', lang.flag);
            localStorage.setItem('lex_portal_lang_code', lang.code);
            window.dispatchEvent(new CustomEvent('lex-language-changed', { detail: lang }));
            window.__lexApplyTranslation(lang.code);
        }
    }"
    @keydown.escape.window="langOpen = false">
    <button type="button"
        @click="openMenu()"
        :aria-expanded="langOpen.toString()"
        :title="activeLabel"
        aria-label="Select language"
        class="inline-flex items-center gap-1 sm:gap-1.5 rounded-xl border-[1.5px] border-[#016646] dark:border-[#34d399] bg-white px-2 sm:px-2.5 py-1.5 text-xs font-medium text-[#141f1b] shadow-[0_1px_2px_rgba(0,0,0,0.04)] hover:bg-[#eef7f4] focus:outline-none focus:ring-2 focus:ring-[#016646]/30 transition-colors min-h-[34px]">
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
        <!-- Globe + ISO badge for all other languages -->
        <span x-show="!['us','gb','eu','es','fr','pt','de','ca','ng'].includes(activeFlag)" x-cloak
            class="inline-flex items-center gap-1 text-[11px] font-bold tracking-wide text-[#016646]">
            <i data-lucide="globe" class="h-3.5 w-3.5 text-[#016646]" aria-hidden="true"></i>
            <span x-text="activeBadge"></span>
        </span>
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
        class="absolute left-1/2 -translate-x-1/2 md:left-auto md:right-0 md:translate-x-0 mt-2 w-[calc(100vw-24px)] max-w-[300px] sm:w-80 rounded-2xl shadow-xl bg-white border border-[#dce5e1] overflow-hidden z-50">
        <!-- Search & Count Header -->
        <div class="p-2.5 border-b border-[#edf2ef] bg-[#f8faf9]">
            <div class="relative">
                <i data-lucide="search" class="h-3.5 w-3.5 text-[#6c7873] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
                <input x-ref="langSearch"
                    x-model="search"
                    type="text"
                    placeholder="Search all languages..."
                    aria-label="Search languages"
                    class="w-full rounded-xl border border-[#d6e0dc] bg-white pl-8 pr-7 py-1.5 text-xs text-[#141f1b] placeholder-[#788580] focus:outline-none focus:border-[#016646] focus:ring-2 focus:ring-[#016646]/15">
                <button x-show="search.length > 0"
                    type="button"
                    @click="search = ''; $refs.langSearch.focus()"
                    aria-label="Clear language search"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[#788580] hover:text-[#141f1b]">
                    <i data-lucide="x" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </button>
            </div>
            <div class="mt-1.5 px-1 flex items-center justify-between text-[11px] text-[#6c7873]">
                <span x-text="filteredLanguages.length + (filteredLanguages.length === 1 ? ' language' : ' languages')"></span>
                <button x-show="activeCode !== 'en'"
                    type="button"
                    @click="selectLang(languages[0])"
                    class="font-semibold text-[#016646] hover:underline">
                    Reset to English
                </button>
            </div>
        </div>

        <!-- Scrollable Language List -->
        <div class="max-h-72 overflow-y-auto py-1 divide-y divide-[#f3f6f5]">
            <template x-for="lang in filteredLanguages" :key="lang.flag + '_' + lang.code">
                <button type="button"
                    @click="selectLang(lang)"
                    class="w-full px-3.5 py-2 text-left hover:bg-[#eef7f4] transition-colors flex items-center justify-between gap-2.5"
                    :class="{ 'bg-[#f4faf7]': activeFlag === lang.flag && activeCode === lang.code }">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="inline-flex items-center justify-center w-7 h-5 rounded-md text-[10px] font-bold shrink-0"
                            :class="(activeFlag === lang.flag && activeCode === lang.code) ? 'bg-[#016646] text-white' : 'bg-[#edf3f0] text-[#45544e]'"
                            x-text="lang.badge"></span>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-[#141f1b] truncate" x-text="lang.name"></div>
                            <div class="text-[11px] text-[#6c7873] truncate" x-text="lang.native"></div>
                        </div>
                    </div>
                    <span x-show="activeFlag === lang.flag && activeCode === lang.code"
                        class="w-2 h-2 rounded-full bg-[#016646] shrink-0"></span>
                </button>
            </template>
            <div x-show="filteredLanguages.length === 0" class="px-4 py-6 text-center text-xs text-[#6c7873]">
                No matching language found.
            </div>
        </div>
    </div>
</div>
