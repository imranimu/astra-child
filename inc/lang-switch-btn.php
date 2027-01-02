<?php
/**
 * Dynamic language switch button for the Astra header menu.
 *
 * Usage:
 *   [lang_switch_btn label="🇺🇸 English" url="/"]
 *   [lang_switch_btn label="🇪🇸 Español" url="/es/"]
 *
 * Optional attributes:
 *   desktop_menu="#ast-hf-menu-1"       Desktop menu selector
 *   mobile_menu="#ast-hf-mobile-menu"   Mobile menu selector
 *   login_texts="log in,login,iniciar sesión,iniciar"
 *
 * The shortcode prints nothing where it is placed. It injects the
 * button into the header menu, right after the Log in item.
 * Place it once per language page (header/footer HTML element).
 */

if (!defined('ABSPATH')) {
    exit;
}

$GLOBALS['aads_lang_switch_btn_configs'] = array();

function aads_lang_switch_btn_shortcode($atts) {
    $atts = shortcode_atts(array(
        'label'        => '🇺🇸 English',
        'url'          => '/',
        'desktop_menu' => '#ast-hf-menu-1',
        'mobile_menu'  => '#ast-hf-mobile-menu',
        'login_texts'  => 'log in,login,iniciar sesión,iniciar',
    ), $atts, 'lang_switch_btn');

    $url = trim($atts['url']);
    // Relative path ("/es/") becomes a full site URL; full URLs stay as-is.
    if ($url === '' || $url[0] === '/') {
        $url = home_url($url === '' ? '/' : $url);
    }

    $GLOBALS['aads_lang_switch_btn_configs'][] = array(
        'label'       => $atts['label'],
        'url'         => esc_url_raw($url),
        'menus'       => array($atts['desktop_menu'], $atts['mobile_menu']),
        'login_texts' => array_map('trim', explode(',', strtolower($atts['login_texts']))),
    );

    return '';
}
add_shortcode('lang_switch_btn', 'aads_lang_switch_btn_shortcode');

function aads_lang_switch_btn_print() {
    if (empty($GLOBALS['aads_lang_switch_btn_configs'])) {
        return;
    }
    ?>
    <style>
        .custom-lang-li { display: inline-flex !important; align-items: center !important; margin-left: 8px !important; padding: 0 !important; list-style: none !important; white-space: nowrap !important; }
        .custom-nav-lang-btn { display: inline-flex !important; align-items: center !important; gap: 5px !important; padding: 4px 11px !important; background: #ffffff !important; color: #431407 !important; border: 1.5px solid #fed7aa !important; border-radius: 50px !important; font-size: 12.5px !important; font-weight: 700 !important; text-decoration: none !important; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.08) !important; transition: all 0.25s ease !important; line-height: 1.2 !important; white-space: nowrap !important; width: 100%; }
        .custom-nav-lang-btn:hover { background: #fff7ed !important; border-color: #ea580c !important; color: #ea580c !important; transform: translateY(-1px) !important; }
    </style>
    <script>
    (function () {
        var configs = <?php echo wp_json_encode($GLOBALS['aads_lang_switch_btn_configs']); ?>;

        function injectLangButton(menuSelector, config) {
            var menu = document.querySelector(menuSelector);
            if (!menu) return;

            // Guard: don't inject twice into the same <ul>
            if (menu.querySelector(".custom-lang-li")) return;

            var langBtn = document.createElement("a");
            langBtn.href = config.url;
            langBtn.className = "custom-nav-lang-btn";
            langBtn.textContent = config.label;

            var allLinks = menu.querySelectorAll("a");
            var loginAnchor = null;

            for (var i = 0; i < allLinks.length; i++) {
                var text = allLinks[i].textContent.trim().toLowerCase();
                if (config.login_texts.indexOf(text) !== -1) {
                    loginAnchor = allLinks[i];
                    break;
                }
            }

            if (!loginAnchor) return;

            var loginLi = loginAnchor.closest("li");

            if (loginLi) {
                if (loginLi.parentElement) {
                    loginLi.parentElement.style.display = "flex";
                    loginLi.parentElement.style.alignItems = "center";
                    loginLi.parentElement.style.flexWrap = "nowrap";
                }

                var newLi = document.createElement("li");
                newLi.className = "menu-item custom-lang-li test-menu";
                newLi.appendChild(langBtn);
                loginLi.after(newLi);
            } else {
                loginAnchor.after(langBtn);
            }
        }

        function runAll() {
            configs.forEach(function (config) {
                config.menus.forEach(function (selector) {
                    if (selector) injectLangButton(selector, config);
                });
            });
        }

        // First run after page load
        window.addEventListener("load", runAll);

        // Re-run when the mobile hamburger opens the drawer
        // (Astra clones the mobile <ul>, so re-inject after toggle)
        document.addEventListener("click", function (e) {
            var toggle = e.target.closest(".main-header-menu-toggle, .menu-toggle, .ast-menu-toggle");
            if (toggle) {
                setTimeout(runAll, 120);
            }
        });
    })();
    </script>
    <?php
}
add_action('wp_footer', 'aads_lang_switch_btn_print', 20);
