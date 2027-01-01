<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================================
// Promo Top Bar Shortcode — A Auto Driving School
// ------------------------------------------------------------
// HOW TO INSTALL:
//   1. Upload this file into the Astra Child theme as:
//        inc/promo-top-bar.php
//   2. Add this at the very END of the child theme functions.php:
//
//        $aauto_promo_top_bar_file = get_stylesheet_directory() . '/inc/promo-top-bar.php';
//        if ( file_exists( $aauto_promo_top_bar_file ) ) {
//            require_once $aauto_promo_top_bar_file;
//        }
//
// HOW TO USE (Elementor "Shortcode" widget or Gutenberg
// "Shortcode" block). Put it once in the header template to
// show it on every page, or on any single page:
//
//   [promo_top_bar]
//
// CHANGE CONTENT WITHOUT TOUCHING CODE (examples):
//
//   [promo_top_bar adult_price="$35" teen_price="$49"]
//   [promo_top_bar timer_label="OFFER ENDS TONIGHT:"]
//   [promo_top_bar show_defensive="no" show_badge="no"]
//   [promo_top_bar defensive_url="https://example.com/course"]
//       -> "Upcoming" pill is replaced by an Enroll button.
//
// COUNTDOWN:
//   By default it counts down to midnight (America/Chicago),
//   same as the original section. For a fixed offer end date:
//
//   [promo_top_bar end_date="01-01-2027"]
//   Date format is M-D-Y. Date only = ends 11:59:59 PM that
//   day. With time: end_date="01-01-2027 11:59 PM"
//
// ALL ATTRIBUTES (defaults shown):
//   badge="TDLR LICENSED # C3630"   show_badge="yes"
//   adult_label="Adult Ed:"     adult_old_price="$89"
//   adult_price="$39"           adult_button="Enroll"
//   adult_url="https://app.aautodrivingschool.com/courses/adult-driver-ed?ref=P9P9ZLRT"
//   teen_label="Teen PTDE:"     teen_old_price="$115"
//   teen_price="$59"            teen_button="Enroll"
//   teen_url="https://app.aautodrivingschool.com/courses/teen-parent-taught-driving-course?ref=IUPO9COV"
//   defensive_label="Defensive:" defensive_old_price="$50"
//   defensive_price="$25"        defensive_status="Upcoming"
//   defensive_button="Enroll"    defensive_url=""
//   show_adult="yes"  show_teen="yes"  show_defensive="yes"
//   show_timer="yes"  timer_label="SEASONAL OFFER ENDS 1 JAN:"
//   end_date=""       timezone="America/Chicago"
//   class=""          (extra CSS class on the bar, optional)
//
// Empty old price (adult_old_price="") hides the struck price.
// CSS/JS/font print only once, even if the shortcode is used
// more than once on the same page.
// ============================================================

if ( ! function_exists( 'aauto_promo_top_bar_shortcode' ) ) :

function aauto_promo_top_bar_shortcode( $atts ) {
	static $style_printed  = false;
	static $script_printed = false;

	$atts = shortcode_atts(
		array(
			'badge'               => 'TDLR LICENSED # C3630',
			'show_badge'          => 'yes',

			'adult_label'         => 'Adult Ed:',
			'adult_old_price'     => '$89',
			'adult_price'         => '$39',
			'adult_button'        => 'Enroll',
			'adult_url'           => 'https://app.aautodrivingschool.com/courses/adult-driver-ed?ref=P9P9ZLRT',
			'show_adult'          => 'yes',

			'teen_label'          => 'Teen PTDE:',
			'teen_old_price'      => '$115',
			'teen_price'          => '$59',
			'teen_button'         => 'Enroll',
			'teen_url'            => 'https://app.aautodrivingschool.com/courses/teen-parent-taught-driving-course?ref=IUPO9COV',
			'show_teen'           => 'yes',

			'defensive_label'     => 'Defensive:',
			'defensive_old_price' => '$50',
			'defensive_price'     => '$25',
			'defensive_status'    => 'Upcoming',
			'defensive_button'    => 'Enroll',
			'defensive_url'       => '',
			'show_defensive'      => 'yes',

			'show_timer'          => 'yes',
			'timer_label'         => 'SEASONAL OFFER ENDS 1 JAN:',
			'end_date'            => '',
			'timezone'            => 'America/Chicago',

			'class'               => '',
		),
		$atts,
		'promo_top_bar'
	);

	$is_yes = static function ( $value ) {
		return in_array( strtolower( trim( (string) $value ) ), array( '1', 'yes', 'true', 'on' ), true );
	};

	$courses = array();

	if ( $is_yes( $atts['show_adult'] ) ) {
		$courses[] = array(
			'label'     => trim( (string) $atts['adult_label'] ),
			'old_price' => trim( (string) $atts['adult_old_price'] ),
			'price'     => trim( (string) $atts['adult_price'] ),
			'button'    => trim( (string) $atts['adult_button'] ),
			'url'       => trim( (string) $atts['adult_url'] ),
			'status'    => '',
		);
	}

	if ( $is_yes( $atts['show_teen'] ) ) {
		$courses[] = array(
			'label'     => trim( (string) $atts['teen_label'] ),
			'old_price' => trim( (string) $atts['teen_old_price'] ),
			'price'     => trim( (string) $atts['teen_price'] ),
			'button'    => trim( (string) $atts['teen_button'] ),
			'url'       => trim( (string) $atts['teen_url'] ),
			'status'    => '',
		);
	}

	if ( $is_yes( $atts['show_defensive'] ) ) {
		$courses[] = array(
			'label'     => trim( (string) $atts['defensive_label'] ),
			'old_price' => trim( (string) $atts['defensive_old_price'] ),
			'price'     => trim( (string) $atts['defensive_price'] ),
			'button'    => trim( (string) $atts['defensive_button'] ),
			'url'       => trim( (string) $atts['defensive_url'] ),
			'status'    => trim( (string) $atts['defensive_status'] ),
		);
	}

	$show_badge  = $is_yes( $atts['show_badge'] ) && '' !== trim( (string) $atts['badge'] );
	$show_timer  = $is_yes( $atts['show_timer'] );
	$extra_class = trim( (string) $atts['class'] );

	$timezone = trim( (string) $atts['timezone'] );
	if ( ! in_array( $timezone, timezone_identifiers_list(), true ) ) {
		$timezone = 'America/Chicago';
	}

	// Optional fixed end date, interpreted in the bar's timezone.
	// Accepted format is M-D-Y (e.g. 01-01-2027), optionally with
	// a time (01-01-2027 11:59 PM). Date only ends at 11:59:59 PM
	// that day. Y-m-d is also accepted as a fallback.
	$end_ts   = 0;
	$end_date = trim( (string) $atts['end_date'] );
	if ( '' !== $end_date ) {
		$formats = array(
			'm-d-Y H:i:s', 'm-d-Y H:i', 'm-d-Y g:i:s A', 'm-d-Y g:i A', 'm-d-Y',
			'n-j-Y H:i:s', 'n-j-Y H:i', 'n-j-Y g:i:s A', 'n-j-Y g:i A', 'n-j-Y',
			'm/d/Y H:i:s', 'm/d/Y H:i', 'm/d/Y g:i:s A', 'm/d/Y g:i A', 'm/d/Y',
			'Y-m-d H:i:s', 'Y-m-d H:i', 'Y-m-d',
		);
		foreach ( $formats as $format ) {
			try {
				$parsed = DateTimeImmutable::createFromFormat( $format, $end_date, new DateTimeZone( $timezone ) );
			} catch ( Exception $e ) {
				continue;
			}
			$errors = DateTimeImmutable::getLastErrors();
			if ( false === $parsed || ( is_array( $errors ) && ( $errors['warning_count'] > 0 || $errors['error_count'] > 0 ) ) ) {
				continue;
			}
			if ( false === strpos( $format, ':' ) ) {
				$parsed = $parsed->setTime( 23, 59, 59 );
			}
			$end_ts = $parsed->getTimestamp();
			break;
		}
		// Invalid date: $end_ts stays 0, timer falls back to daily midnight.
	}

	ob_start();

	if ( ! $style_printed ) :
		$style_printed = true;
		?>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800;900&display=swap" rel="stylesheet">
<style>
  .crystal-full-bar {
    position: relative !important;
    display: block !important;
    width: 100% !important;
    min-height: 52px !important;
    box-sizing: border-box !important;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
    overflow: hidden !important;
    margin: 0 0 15px 0 !important;
    padding: 0 !important;
    background: radial-gradient(circle at 50% 10%, #334155 0%, #1e293b 50%, #0f172a 100%) !important;
    border-top: 1.5px solid rgba(251, 146, 60, 0.5) !important;
    border-bottom: 2px solid #0f172a !important;
    border-radius: 14px !important;
    box-shadow:
      0 8px 20px rgba(0, 0, 0, 0.25),
      0 0 15px rgba(249, 115, 22, 0.25),
      inset 0 1px 2px rgba(255, 255, 255, 0.2) !important;
    user-select: none !important;
  }
  .crystal-full-bar .bar-specular {
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    height: 40% !important;
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0.02) 85%, transparent 100%) !important;
    pointer-events: none !important;
    z-index: 2 !important;
  }
  .crystal-full-bar .bar-ambient-glow {
    position: absolute !important;
    top: -20px !important;
    left: 25% !important;
    width: 50% !important;
    height: 40px !important;
    background: radial-gradient(ellipse, rgba(249, 115, 22, 0.3) 0%, transparent 70%) !important;
    pointer-events: none !important;
    z-index: 2 !important;
  }
  .crystal-full-bar .bar-liquid-hover {
    position: absolute !important;
    inset: 0 !important;
    opacity: 0 !important;
    z-index: 1 !important;
    background: radial-gradient(circle at 50% 15%, #fb923c 0%, #ea580c 50%, #1e293b 100%) !important;
    transition: opacity 0.4s ease, filter 0.4s ease !important;
  }
  .crystal-full-bar:hover .bar-liquid-hover {
    opacity: 0.25 !important;
  }
  .crystal-full-bar .bar-content-row {
    position: relative !important;
    z-index: 5 !important;
    width: 100% !important;
    min-height: 52px !important;
    padding: 6px 18px !important;
    box-sizing: border-box !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 10px !important;
  }
  .crystal-full-bar .bar-col {
    display: inline-flex !important;
    align-items: center !important;
    min-width: 0 !important;
  }
  .crystal-full-bar .bar-col-left { flex: 0 0 auto !important; }
  .crystal-full-bar .bar-col-center {
    flex: 1 1 auto !important;
    justify-content: center !important;
    min-width: 0 !important;
  }
  .crystal-full-bar .bar-col-right { flex: 0 0 auto !important; }
  .crystal-full-bar .crystal-gel-pill {
    position: relative !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-radius: 50px !important;
    overflow: hidden !important;
    box-sizing: border-box !important;
    user-select: none !important;
    flex-shrink: 0 !important;
  }
  .crystal-full-bar .pill-gloss {
    position: absolute !important;
    top: 1px !important;
    left: 6px !important;
    right: 6px !important;
    height: 38% !important;
    border-radius: 40px 40px 60% 60% !important;
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.4) 0%, rgba(255, 255, 255, 0.05) 100%) !important;
    pointer-events: none !important;
    z-index: 3 !important;
  }
  .crystal-full-bar .badge-pill {
    padding: 4px 11px !important;
    gap: 5px !important;
    background: rgba(15, 23, 42, 0.6) !important;
    border: 1px solid rgba(251, 146, 60, 0.5) !important;
    color: #ffffff !important;
    font-size: 10.5px !important;
    font-weight: 800 !important;
    letter-spacing: 0.5px !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2) !important;
    white-space: nowrap !important;
  }
  .crystal-full-bar .badge-pill svg { fill: #fb923c !important; }
  .crystal-full-bar .course-pills-row {
    display: inline-flex !important;
    align-items: center !important;
    gap: 10px !important;
  }
  .crystal-full-bar .course-item-pill {
    padding: 4px 11px !important;
    background: rgba(15, 23, 42, 0.6) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2) !important;
    white-space: nowrap !important;
  }
  .crystal-full-bar .course-pill-inner {
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    position: relative !important;
    z-index: 4 !important;
  }
  .crystal-full-bar .course-label {
    color: #ffffff !important;
    font-size: 12px !important;
    font-weight: 700 !important;
  }
  .crystal-full-bar .course-old-price {
    color: #94a3b8 !important;
    font-size: 11.5px !important;
    font-weight: 600 !important;
    text-decoration: line-through !important;
  }
  .crystal-full-bar .course-new-price {
    color: #fb923c !important;
    font-size: 13px !important;
    font-weight: 900 !important;
  }
  .crystal-full-bar .mini-enroll-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    background: linear-gradient(135deg, #f97316 0%, #c2410c 100%) !important;
    color: #ffffff !important;
    font-size: 11px !important;
    font-weight: 800 !important;
    padding: 2px 8px !important;
    border-radius: 20px !important;
    text-decoration: none !important;
    box-shadow: 0 2px 5px rgba(234, 88, 12, 0.3) !important;
    transition: transform 0.2s ease, opacity 0.2s ease !important;
    margin-left: 2px !important;
  }
  .crystal-full-bar .mini-enroll-btn:hover {
    transform: scale(1.05) !important;
    opacity: 0.9 !important;
  }
  .crystal-full-bar .upcoming-badge-text {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    background: rgba(255, 255, 255, 0.15) !important;
    color: #fed7aa !important;
    font-size: 10.5px !important;
    font-weight: 700 !important;
    padding: 2px 7px !important;
    border-radius: 20px !important;
    margin-left: 2px !important;
  }
  .crystal-full-bar .bar-separator {
    color: rgba(255, 255, 255, 0.25) !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    flex-shrink: 0 !important;
  }
  .crystal-full-bar .timer-pill {
    padding: 4px 12px !important;
    gap: 6px !important;
    background: rgba(15, 23, 42, 0.7) !important;
    border: 1px solid rgba(251, 146, 60, 0.6) !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3), 0 0 10px rgba(249, 115, 22, 0.25) !important;
    white-space: nowrap !important;
  }
  .crystal-full-bar .bar-live-dot {
    width: 6px !important;
    height: 6px !important;
    border-radius: 50% !important;
    background: #fb923c !important;
    animation: aautoBarPulse 1.6s infinite cubic-bezier(0.66, 0, 0, 1) !important;
    flex-shrink: 0 !important;
  }
  @keyframes aautoBarPulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(251, 146, 60, 0.9); }
    70% { transform: scale(1); box-shadow: 0 0 0 5px rgba(251, 146, 60, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(251, 146, 60, 0); }
  }
  .crystal-full-bar .bar-timer-label {
    font-size: 11px !important;
    font-weight: 800 !important;
    color: #fb923c !important;
    letter-spacing: 0.5px !important;
  }
  .crystal-full-bar .bar-timer-digits {
    font-size: 13px !important;
    font-weight: 800 !important;
    color: #f97316 !important;
    font-variant-numeric: tabular-nums !important;
  }
  @media (max-width: 1050px) {
    .crystal-full-bar .bar-separator,
    .crystal-full-bar .course-old-price { display: none !important; }
    .crystal-full-bar .course-pills-row { gap: 6px !important; }
  }
  @media (max-width: 820px) {
    .crystal-full-bar .bar-content-row {
      flex-wrap: wrap !important;
      justify-content: center !important;
      padding: 8px 12px !important;
      gap: 6px !important;
    }    
    .crystal-full-bar .bar-col-center,
    .crystal-full-bar .bar-col-right {
      flex: 1 1 auto !important;
      justify-content: center !important;
    }
  }
  @media (max-width: 580px) {
    .crystal-full-bar .bar-content-row { padding: 6px 8px !important; }
    .crystal-full-bar .bar-col-center.course-pills-row {
      width: 100% !important;
      justify-content: center !important;
      flex-wrap: wrap !important;
      overflow: visible !important;
      gap: 6px !important;
      padding-bottom: 0 !important;
    }
    .crystal-full-bar .bar-col-right {
      width: 100% !important;
      justify-content: center !important;
    }
    .crystal-full-bar .course-item-pill { padding: 3px 9px !important; }
    .crystal-full-bar .course-label { font-size: 11px !important; }
    .crystal-full-bar .course-new-price { font-size: 12px !important; }
    .crystal-full-bar .mini-enroll-btn {
      font-size: 10.5px !important;
      padding: 2px 7px !important;
    }
    .crystal-full-bar .timer-pill { padding: 3px 10px !important; }
    .crystal-full-bar .bar-timer-label { font-size: 10.5px !important; }
    .crystal-full-bar .bar-timer-digits { font-size: 12px !important; }
  }
</style>
		<?php
	endif;
	?>
<div class="crystal-full-bar<?php echo '' !== $extra_class ? ' ' . esc_attr( $extra_class ) : ''; ?>">
  <div class="bar-specular"></div>
  <div class="bar-ambient-glow"></div>
  <div class="bar-liquid-hover"></div>

  <div class="bar-content-row">

	<?php if ( $show_badge ) : ?>
    <div class="bar-col bar-col-left">
      <div class="crystal-gel-pill badge-pill">
        <div class="pill-gloss"></div>
        <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor" aria-hidden="true" focusable="false">
          <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
        </svg>
        <span><?php echo esc_html( trim( (string) $atts['badge'] ) ); ?></span>
      </div>
    </div>
	<?php endif; ?>

	<?php if ( ! empty( $courses ) ) : ?>
    <div class="bar-col bar-col-center course-pills-row">
		<?php foreach ( $courses as $index => $course ) : ?>
			<?php if ( $index > 0 ) : ?>
      <span class="bar-separator">|</span>
			<?php endif; ?>
      <div class="crystal-gel-pill course-item-pill<?php echo '' !== $course['status'] && '' === $course['url'] ? ' upcoming-pill' : ''; ?>">
        <div class="pill-gloss"></div>
        <div class="course-pill-inner">
			<?php if ( '' !== $course['label'] ) : ?>
          <span class="course-label"><?php echo esc_html( $course['label'] ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== $course['old_price'] ) : ?>
          <span class="course-old-price"><?php echo esc_html( $course['old_price'] ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== $course['price'] ) : ?>
          <span class="course-new-price"><?php echo esc_html( $course['price'] ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== $course['url'] && '' !== $course['button'] ) : ?>
          <a href="<?php echo esc_url( $course['url'] ); ?>" target="_blank" rel="noopener" class="mini-enroll-btn"><?php echo esc_html( $course['button'] ); ?></a>
			<?php elseif ( '' !== $course['status'] ) : ?>
          <span class="upcoming-badge-text"><?php echo esc_html( $course['status'] ); ?></span>
			<?php endif; ?>
        </div>
      </div>
		<?php endforeach; ?>
    </div>
	<?php endif; ?>

	<?php if ( $show_timer ) : ?>
    <div class="bar-col bar-col-right">
      <div class="crystal-gel-pill timer-pill">
        <div class="pill-gloss"></div>
        <span class="bar-live-dot"></span>
		<?php if ( '' !== trim( (string) $atts['timer_label'] ) ) : ?>
        <span class="bar-timer-label"><?php echo esc_html( trim( (string) $atts['timer_label'] ) ); ?></span>
		<?php endif; ?>
        <span class="bar-timer-digits" data-aauto-timer="1" data-timezone="<?php echo esc_attr( $timezone ); ?>"<?php echo $end_ts > 0 ? ' data-end-ts="' . esc_attr( (string) ( $end_ts * 1000 ) ) . '"' : ''; ?>>--h --m --s</span>
      </div>
    </div>
	<?php endif; ?>

  </div>
</div>
	<?php

	if ( $show_timer && ! $script_printed ) :
		$script_printed = true;
		?>
<script>
(function () {
  if (window.__aautoPromoTimerStarted) return;
  window.__aautoPromoTimerStarted = true;

  function pad(n) { return (n < 10 ? '0' : '') + n; }

  function secondsToMidnight(timeZone) {
    try {
      var parts = new Intl.DateTimeFormat('en-US', {
        timeZone: timeZone,
        hour: 'numeric',
        minute: 'numeric',
        second: 'numeric',
        hour12: false
      }).formatToParts(new Date());
      var h = 0, m = 0, s = 0;
      for (var i = 0; i < parts.length; i++) {
        if (parts[i].type === 'hour') h = parseInt(parts[i].value, 10);
        if (parts[i].type === 'minute') m = parseInt(parts[i].value, 10);
        if (parts[i].type === 'second') s = parseInt(parts[i].value, 10);
      }
      if (h === 24) h = 0;
      return (24 * 60 * 60) - ((h * 3600) + (m * 60) + s);
    } catch (e) {
      var now = new Date();
      return (24 * 60 * 60) - ((now.getHours() * 3600) + (now.getMinutes() * 60) + now.getSeconds());
    }
  }

  function updateTimers() {
    var timers = document.querySelectorAll('[data-aauto-timer]');
    for (var i = 0; i < timers.length; i++) {
      var el = timers[i];
      var endTs = parseInt(el.getAttribute('data-end-ts') || '0', 10);
      var remain = endTs > 0
        ? Math.max(0, Math.floor((endTs - Date.now()) / 1000))
        : Math.max(0, secondsToMidnight(el.getAttribute('data-timezone') || 'America/Chicago'));
      var d = Math.floor(remain / 86400);
      var h = Math.floor((remain % 86400) / 3600);
      var m = Math.floor((remain % 3600) / 60);
      var s = remain % 60;
      el.textContent = (d > 0 ? d + 'd ' : '') + pad(h) + 'h ' + pad(m) + 'm ' + pad(s) + 's';
    }
  }

  updateTimers();
  setInterval(updateTimers, 1000);
})();
</script>
		<?php
	endif;

	return ob_get_clean();
}

endif;

add_shortcode( 'promo_top_bar', 'aauto_promo_top_bar_shortcode' );
