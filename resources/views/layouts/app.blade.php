<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeShare — @yield('title', 'Secure Secret Sharing')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-3Zf3Y1V0k9t3Qq5Gg6Qd1b2l9Yq9V6X1z8yK2Zc6V9l3s0t1e2f" crossorigin="anonymous">

    <!-- Consolidated SafeShare styles -->
    <link href="{{ asset('css/safeshare.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>
<div class="page-wrap">
    <nav class="d-flex align-items-center justify-content-between mb-4">
        <a href="/" class="logo">Safe<span style="color:var(--accent)">Share</span></a>
        <div class="d-flex align-items-center gap-2">
            <div class="theme-toggle d-flex align-items-center">
                <!-- Hidden native checkbox to avoid browser rendering a visible checkbox -->
                <input type="checkbox" id="themeToggleCheckbox" style="display:none;" aria-label="Toggle dark mode">

                <!-- Label contains icons and the visual track/knob; use inline-flex so everything sits on one line -->
                <label for="themeToggleCheckbox" class="mb-0" style="cursor:pointer; display:inline-flex; align-items:center; gap:8px;">
                    <!-- Sun icon -->
                    <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--gold); display:inline-block; vertical-align:middle;"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>

                    <!-- toggle track + knob -->
                    <div id="toggleTrack" style="width:42px; height:22px; border-radius:999px; background:var(--surface2); border:1px solid var(--border); margin:0; position:relative; display:inline-flex; align-items:center;">
                        <span id="toggleKnob" style="position:absolute; top:2px; left:2px; width:18px; height:18px; border-radius:50%; background:var(--accent); transition:transform 180ms ease, background 180ms; transform:translateX(0);"></span>
                    </div>

                    <!-- Moon icon -->
                    <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--text-muted); display:inline-block; vertical-align:middle;"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </label>
            </div>
            <span class="nav-badge ms-2">End-to-end encrypted</span>
        </div>
    </nav>

    @yield('content')

    <footer>
        secrets are encrypted &nbsp;·&nbsp; zero knowledge &nbsp;·&nbsp; auto-destroy
    </footer>
</div>

<!-- Bootstrap JS bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-9ND8fWg6s3YV1qKqQ1bG6s9V1x2y3z4a5b6c7d8e9f0g1h2i3j4k" crossorigin="anonymous"></script>

<script>
// Theme handling: initialize from localStorage or prefers-color-scheme
(function(){
    const root = document.documentElement;
    const checkbox = document.getElementById('themeToggleCheckbox');
    const knob = document.getElementById('toggleKnob');

    function setKnobPosition(isDark) {
        if (!knob) return;
        // use transform translateX for smooth movement
        knob.style.transform = isDark ? 'translateX(22px)' : 'translateX(0)';
        knob.style.background = isDark ? 'var(--accent2)' : 'var(--accent)';
    }

    function applyTheme(t) {
        const isDark = (t === 'dark');
        if (isDark) root.classList.add('dark'); else root.classList.remove('dark');
        localStorage.setItem('theme', t);
        if (checkbox) checkbox.checked = isDark;
        setKnobPosition(isDark);
    }

    const stored = localStorage.getItem('theme');
    if (stored) applyTheme(stored);
    else {
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyTheme(prefersDark ? 'dark' : 'light');
    }

    if (checkbox) {
        checkbox.addEventListener('change', function(){
            applyTheme(this.checked ? 'dark' : 'light');
        });
        // Also allow clicking the label/track to toggle when checkbox is hidden
        const label = document.querySelector('label[for="themeToggleCheckbox"]');
        if (label) label.addEventListener('click', function(e){
            // Prevent double toggle if checkbox toggles automatically
            e.preventDefault();
            const newState = !(checkbox.checked);
            checkbox.checked = newState;
            applyTheme(newState ? 'dark' : 'light');
        });
    }
})();
</script>

@stack('scripts')
</body>
</html>