{{-- Hidden container for Google Translate --}}
<div id="google_translate_element" style="display:none"></div>

<style>
    /* 1. Hide the main banner and all possible popup frames */
    .goog-te-banner-frame, 
    .goog-te-banner-frame.skiptranslate,
    .goog-te-balloon-frame,
    .goog-te-menu-frame,
    .goog-te-menu2,
    .goog-te-spinner-pos,
    #goog-gt-tt { 
        display: none !important; 
        visibility: hidden !important;
        opacity: 0 !important;
    }

    /* 2. Hide Google branding and gadget parts */
    .goog-te-gadget-icon,
    .goog-te-gadget-simple,
    .goog-te-gadget span { display: none !important; }
    
    /* 3. Disable highlighting and original text popups on hover */
    .goog-text-highlight { 
        background-color: transparent !important; 
        box-shadow: none !important; 
    }
    
    /* 4. Force body position to top (Google likes to push it down) */
    body { 
        top: 0px !important; 
        position: static !important; 
    }
    
    /* 5. Disable pointer events ONLY on font tags inside Google highlight popups */
    .goog-text-highlight font,
    #goog-gt-tt font {
        pointer-events: none !important; 
        background-color: transparent !important; 
        box-shadow: none !important; 
    }

    /* 5b. Preserve pointer events on notranslate elements and their children */
    .notranslate,
    .notranslate * {
        pointer-events: auto !important;
    }
    
    /* 6. Hide the default combo box */
    .goog-te-combo { display: none !important; }

    /* 7. Hide the 'skiptranslate' wrapper divs Google injects */
    .skiptranslate { display: none !important; }
    .skiptranslate > iframe { display: none !important; }
</style>

<script>
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'en,yo,ha,ig',
            autoDisplay: false,
        }, 'google_translate_element');
    }

    function switchLanguage(langCode) {
        if (langCode === 'en') {
            restoreOriginal();
            saveLanguageToSession('en');
            return;
        }

        var attempt = 0;
        var interval = setInterval(function () {
            var select = document.querySelector('.goog-te-combo');
            if (select) {
                clearInterval(interval);
                select.value = langCode;
                select.dispatchEvent(new Event('change'));
                saveLanguageToSession(langCode);
            }
            if (++attempt > 30) clearInterval(interval);
        }, 100);
    }

    function restoreOriginal() {
        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=' + location.hostname;
        saveLanguageToSession('en');
        location.reload();
    }

    function saveLanguageToSession(langCode) {
        fetch('/language', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ language: langCode })
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        var saved = '{{ session("language", "en") }}';
        if (saved && saved !== 'en') {
            setTimeout(function () {
                switchLanguage(saved);
            }, 1000);
        }

        // MutationObserver to catch Google injecting elements into the DOM
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                const tooltip = document.getElementById('goog-gt-tt');
                if (tooltip) tooltip.remove();
                
                const banner = document.querySelector('.goog-te-banner-frame');
                if (banner) banner.remove();

                const skiptranslate = document.querySelectorAll('.skiptranslate');
                skiptranslate.forEach(el => {
                    if (el.tagName === 'DIV') el.style.display = 'none';
                });
            });
        });

        observer.observe(document.body, { childList: true, subtree: true });
        
        // Final fallback interval
        setInterval(() => {
            document.body.style.top = '0px';
        }, 500);
    });
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
