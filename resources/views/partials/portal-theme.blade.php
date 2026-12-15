@php
    $resolvedTheme = \App\Helpers\ThemeHelper::resolve($appearanceSettings ?? null);
    $primaryScale = $resolvedTheme['primary_scale'];
    $secondaryScale = $resolvedTheme['secondary_scale'];
    $includeAccent = $includeAccent ?? false;
    $fontFamily = $fontFamily ?? null;
    $includeFloatKeyframe = $includeFloatKeyframe ?? false;
@endphp

<!-- Initial theme colors setup (before anything else loads) -->
<script>
    document.documentElement.style.setProperty('--primary-color', '{{ $resolvedTheme["primary_color"] }}');
    document.documentElement.style.setProperty('--primary-color-dark', '{{ $resolvedTheme["primary_color_dark"] }}');
    document.documentElement.style.setProperty('--primary-color-light', '{{ $resolvedTheme["primary_color_light"] }}');
    document.documentElement.style.setProperty('--primary-color-lightest', '{{ $resolvedTheme["primary_lightest"] }}');
    document.documentElement.style.setProperty('--secondary-color', '{{ $resolvedTheme["secondary_color"] }}');
    document.documentElement.style.setProperty('--secondary-color-dark', '{{ $resolvedTheme["secondary_color_dark"] }}');
    document.documentElement.style.setProperty('--secondary-color-light', '{{ $resolvedTheme["secondary_color_light"] }}');
    document.documentElement.style.setProperty('--accent-color', '#eab308');
    document.documentElement.style.setProperty('--text-color', '{{ $resolvedTheme["text_color"] }}');
    document.documentElement.style.setProperty('--bg-color', '{{ $resolvedTheme["bg_color"] }}');
    document.documentElement.style.setProperty('--sidebar-bg-color', '{{ $resolvedTheme["sidebar_bg_color"] }}');
    document.documentElement.style.setProperty('--sidebar-text-color', '{{ $resolvedTheme["sidebar_text_color"] }}');
    document.documentElement.style.setProperty('--card-bg-color', '{{ $resolvedTheme["card_bg_color"] }}');
</script>

<!-- Tailwind CSS with resolved theme variables -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    primary: {
                        50: '{{ $primaryScale[50] }}',
                        100: '{{ $primaryScale[100] }}',
                        200: '{{ $primaryScale[200] }}',
                        300: '{{ $primaryScale[300] }}',
                        400: '{{ $primaryScale[400] }}',
                        500: '{{ $primaryScale[500] }}',
                        600: '{{ $primaryScale[600] }}',
                        700: '{{ $primaryScale[700] }}',
                        800: '{{ $primaryScale[800] }}',
                        900: '{{ $primaryScale[900] }}',
                    },
                    secondary: {
                        50: '{{ $secondaryScale[50] }}',
                        100: '{{ $secondaryScale[100] }}',
                        200: '{{ $secondaryScale[200] }}',
                        300: '{{ $secondaryScale[300] }}',
                        400: '{{ $secondaryScale[400] }}',
                        500: '{{ $secondaryScale[500] }}',
                        600: '{{ $secondaryScale[600] }}',
                        700: '{{ $secondaryScale[700] }}',
                        800: '{{ $secondaryScale[800] }}',
                        900: '{{ $secondaryScale[900] }}',
                    },
                    @if($includeAccent)
                    accent: {
                        50: '#fdf2f8',
                        100: '#fce7f3',
                        200: '#fbcfe8',
                        300: '#f9a8d4',
                        400: '#f472b6',
                        500: '#ec4899',
                        600: '#db2777',
                        700: '#be185d',
                        800: '#9d174d',
                        900: '#831843',
                    },
                    @endif
                },
                @if($fontFamily)
                fontFamily: {
                    'sans': ['{{ $fontFamily }}', 'sans-serif'],
                },
                @endif
                boxShadow: {
                    'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                },
                animation: {
                    'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    @if($includeFloatKeyframe)
                    'float': 'float 6s ease-in-out infinite',
                    @endif
                },
                @if($includeFloatKeyframe)
                keyframes: {
                    float: {
                        '0%, 100%': { transform: 'translateY(0)' },
                        '50%': { transform: 'translateY(-10px)' },
                    }
                },
                @endif
            }
        }
    }
</script>
