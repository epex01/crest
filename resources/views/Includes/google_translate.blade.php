<div class="google-translate-wrapper">
    <div id="google_translate_element"></div>
</div>

<style>
    /* Hide raw Google Translate widget wrapper so only custom .lang-switch button shows */
    .google-translate-wrapper {
        display: none !important;
    }

    /* Hide Google Translate top banner frame and body top offset */
    .goog-te-banner-frame.skiptranslate, 
    .goog-te-banner-frame,
    iframe.goog-te-banner-frame,
    .goog-te-banner-frame-skiptranslate,
    #goog-gt-tt,
    .goog-te-balloon-frame {
        display: none !important;
    }

    body {
        top: 0px !important;
        position: static !important;
    }

    /* Ensure Google Translate modal iframe floats above all mobile headers & navbars */
    .goog-te-menu-frame {
        max-width: 100vw !important;
        z-index: 2147483647 !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5) !important;
    }

    /* Style for .lang-switch dropdown container & list */
    .lang-switch {
        position: relative !important;
        display: inline-block !important;
        cursor: pointer !important;
        z-index: 99999 !important;
        margin-right: 15px !important;
    }

    .lang-switch__current {
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
        padding: 5px 10px 5px 36px !important;
        background: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        border-radius: 6px !important;
        color: #ffffff !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        user-select: none !important;
        position: relative !important;
    }

    .lang-switch__current-flag {
        width: 24px !important;
        height: 24px !important;
        border-radius: 50% !important;
        position: absolute !important;
        left: 6px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background-repeat: no-repeat !important;
        background-position: center !important;
        background-size: cover !important;
    }

    .lang-switch__list {
        display: none !important;
        position: absolute !important;
        top: 100% !important;
        right: 0 !important;
        left: auto !important;
        margin-top: 5px !important;
        background: #17181d !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;
        border-radius: 8px !important;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5) !important;
        min-width: 140px !important;
        max-height: 260px !important;
        overflow-y: auto !important;
        padding: 6px 0 !important;
        z-index: 999999 !important;
        opacity: 1 !important;
        pointer-events: auto !important;
    }

    .lang-switch.active .lang-switch__list,
    .lang-switch:hover .lang-switch__list {
        display: block !important;
    }

    .lang-switch__list-item {
        display: flex !important;
        align-items: center !important;
        padding: 8px 14px !important;
        color: #e0e0e0 !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        text-decoration: none !important;
        transition: background 0.2s, color 0.2s !important;
        white-space: nowrap !important;
    }

    .lang-switch__list-item:hover {
        background: rgba(255, 255, 255, 0.15) !important;
        color: #ffffff !important;
    }

    /* Mobile Responsive Layout Adjustments (< 768px) to prevent pushing out Sign Up button */
    @media (max-width: 767.98px) {
        .lang-switch {
            margin-right: 5px !important;
        }

        .lang-switch:after {
            display: none !important;
        }

        .lang-switch__current {
            padding: 3px 6px 3px 26px !important;
            font-size: 11px !important;
            gap: 2px !important;
            border-radius: 4px !important;
        }

        .lang-switch__current-flag {
            width: 18px !important;
            height: 18px !important;
            left: 4px !important;
        }

        .login-link {
            margin: 0 3px !important;
            font-size: 12px !important;
            padding: 4px 2px !important;
        }

        .sign-up-btn {
            min-width: 75px !important;
            padding: 6px 8px !important;
            font-size: 12px !important;
            line-height: 14px !important;
            border-radius: 5px !important;
        }
    }
</style>

<script type="text/javascript">
    function googleTranslateElementInit() {
        if (!window.google || !window.google.translate) return;
        new window.google.translate.TranslateElement({
            pageLanguage: 'en',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        }, 'google_translate_element');
    }

    function setGoogleTranslateCookie(lang) {
        var domain = window.location.hostname;
        document.cookie = "googtrans=/en/" + lang + ";path=/;domain=" + domain;
        document.cookie = "googtrans=/en/" + lang + ";path=/;";
        document.cookie = "googtrans=/auto/" + lang + ";path=/;domain=" + domain;
        document.cookie = "googtrans=/auto/" + lang + ";path=/;";
    }

    function translateLanguage(lang) {
        setGoogleTranslateCookie(lang);

        var select = document.querySelector("#google_translate_element select, select.goog-te-combo");
        if (select) {
            for (var i = 0; i < select.options.length; i++) {
                if (select.options[i].value === lang || select.options[i].value.indexOf(lang) > -1) {
                    select.selectedIndex = i;
                    select.dispatchEvent(new Event("change", { bubbles: true }));
                    select.dispatchEvent(new Event("input", { bubbles: true }));
                    if (select.onchange) select.onchange();
                    break;
                }
            }
        }

        var flagMap = {
            'en': 'images/en.png',
            'es': 'https://flagcdn.com/w40/es.png',
            'de': 'https://flagcdn.com/w40/de.png',
            'fr': 'https://flagcdn.com/w40/fr.png',
            'ar': 'https://flagcdn.com/w40/sa.png',
            'zh-CN': 'https://flagcdn.com/w40/cn.png',
            'ja': 'https://flagcdn.com/w40/jp.png',
            'ru': 'https://flagcdn.com/w40/ru.png',
            'pt': 'https://flagcdn.com/w40/pt.png',
            'it': 'https://flagcdn.com/w40/it.png',
            'nl': 'https://flagcdn.com/w40/nl.png',
            'tr': 'https://flagcdn.com/w40/tr.png'
        };

        document.querySelectorAll('.lang-switch__current-flag').forEach(function(flagEl) {
            if (flagMap[lang]) flagEl.style.backgroundImage = 'url("' + flagMap[lang] + '")';
        });

        document.querySelectorAll('.lang-switch__current').forEach(function(currentEl) {
            var nodes = currentEl.childNodes;
            for (var n = 0; n < nodes.length; n++) {
                if (nodes[n].nodeType === 3) {
                    nodes[n].nodeValue = ' ' + lang.substring(0, 2).toUpperCase() + ' ';
                    break;
                }
            }
        });

        document.querySelectorAll('.lang-switch.active').forEach(function(el) {
            el.classList.remove('active');
        });

        setTimeout(function() {
            if (!document.querySelector('html.translated-ltr, html.translated-rtl')) {
                window.location.reload();
            }
        }, 300);
    }

    document.addEventListener('click', function(e) {
        var toggleBtn = e.target.closest('.lang-switch__current');
        if (toggleBtn) {
            var parentSwitch = toggleBtn.closest('.lang-switch');
            if (parentSwitch) {
                parentSwitch.classList.toggle('active');
                e.stopPropagation();
            }
        } else {
            if (!e.target.closest('.lang-switch')) {
                document.querySelectorAll('.lang-switch.active').forEach(function(el) {
                    el.classList.remove('active');
                });
            }
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        var match = document.cookie.match(/(?:^|;)\s*googtrans=([^;]+)/);
        if (match) {
            var parts = match[1].split('/');
            var lang = parts[parts.length - 1];
            if (lang && lang !== 'en') {
                var flagMap = {
                    'es': 'https://flagcdn.com/w40/es.png',
                    'de': 'https://flagcdn.com/w40/de.png',
                    'fr': 'https://flagcdn.com/w40/fr.png',
                    'ar': 'https://flagcdn.com/w40/sa.png',
                    'zh-CN': 'https://flagcdn.com/w40/cn.png',
                    'ja': 'https://flagcdn.com/w40/jp.png',
                    'ru': 'https://flagcdn.com/w40/ru.png',
                    'pt': 'https://flagcdn.com/w40/pt.png',
                    'it': 'https://flagcdn.com/w40/it.png',
                    'nl': 'https://flagcdn.com/w40/nl.png',
                    'tr': 'https://flagcdn.com/w40/tr.png'
                };
                document.querySelectorAll('.lang-switch__current-flag').forEach(function(flagEl) {
                    if (flagMap[lang]) flagEl.style.backgroundImage = 'url("' + flagMap[lang] + '")';
                });
                document.querySelectorAll('.lang-switch__current').forEach(function(currentEl) {
                    var nodes = currentEl.childNodes;
                    for (var n = 0; n < nodes.length; n++) {
                        if (nodes[n].nodeType === 3) {
                            nodes[n].nodeValue = ' ' + lang.substring(0, 2).toUpperCase() + ' ';
                            break;
                        }
                    }
                });
            }
        }
    });
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
