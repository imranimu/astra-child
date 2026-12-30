<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================================
// Course Cards Shortcodes — A Auto Driving School
// Parent grid + individual course card, add as many as needed.
// ------------------------------------------------------------
// HOW TO INSTALL:
//   1. Upload this file into the Astra Child theme as:
//        inc/course-cards.php
//   2. Add this at the very END of the child theme functions.php:
//
//        $aauto_course_cards_file = get_stylesheet_directory() . '/inc/course-cards.php';
//        if ( file_exists( $aauto_course_cards_file ) ) {
//            require_once $aauto_course_cards_file;
//        }
//
// HOW TO USE (Elementor "Shortcode" widget or Gutenberg
// "Shortcode" block). Parent sets the columns, each
// [course_card] inside is one course. Add 1, 2, 3, 4 or more:
//
//   [course_cards columns="2"]
//     [course_card preset="adult_en"]
//     [course_card preset="adult_es"]
//     [course_card preset="teen_en"]
//     [course_card preset="teen_es"]
//   [/course_cards]
//
//   One card:    [course_cards columns="1"]
//                  [course_card preset="adult_en"]
//                [/course_cards]
//   Three cards: columns="3" with three [course_card] inside.
//   A single [course_card] also works on its own, without parent.
//
// PRESETS (ready-made content, override any field after it):
//   preset="adult_en"  Adult English $39
//   preset="adult_es"  Adult Spanish $39
//   preset="teen_en"   Teen English $59
//   preset="teen_es"   Teen Spanish $59
//   [course_card preset="adult_en" price="35" old_price="$89"]
//
// CUSTOM COURSE (no preset, fill the fields yourself):
//   [course_card title="My Course" title_url="https://..."
//     class_label="(6 hr class)" badge="TDLR LICENSED" age="Age 18+"
//     old_price="$89" currency="$" price="39" fee_note="One-time fee"
//     certificate_text="Certificate included"
//     enroll_text="Enroll" enroll_url="https://..."
//     login_text="Student Login" login_url="https://..."]
//     First feature point
//     Second feature point
//     Third feature point
//   [/course_card]
//
// FEATURES: either as lines between [course_card] and
// [/course_card] as above, or as one attribute separated by | :
//   features="First point|Second point|Third point"
//
// PARENT ATTRIBUTES:
//   columns="2"  (1 to 4; tablet max 2, phone always 1)
//   gap="24"     (space between cards, in px)
//   class=""     (extra CSS class on the grid, optional)
//
// CARD FIELDS: title, title_url, class_label, badge, age,
//   features, old_price, currency, price, fee_note,
//   certificate_text, enroll_text, enroll_url, login_text,
//   login_url, class (extra CSS class on the card)
//   Empty value hides that part, e.g. fee_note="" or badge="".
//
// CSS/font print only once per page. No JavaScript needed.
// ============================================================

if ( ! function_exists( 'aauto_course_card_presets' ) ) :

function aauto_course_card_presets() {
	return array(
		'adult_en' => array(
			'title'            => '6-Hour Adult Driver Education Texas – TDLR License No. C3630 Online Course',
			'title_url'        => 'https://aautodrivingschool.com/adult-driver-ed/',
			'class_label'      => '(6 hr class)',
			'badge'            => 'TDLR LICENSED',
			'age'              => 'Age 18+',
			'features'         => 'Complete the online course from your smartphone or computer – study anytime, anywhere|Special Offer – just $39 one-time fee, no monthly charges|Certificate issued after you complete all course requirements|Course price shown before enrolment; Texas DPS fees are separate|TDLR License No. C3630 Texas adult driver education course|100% online – no classroom, no waiting room, no appointment needed|Self-paced lessons – start, pause and resume whenever you want|English course for adults 18 and older',
			'old_price'        => '',
			'currency'         => '$',
			'price'            => '39',
			'fee_note'         => 'One-time fee',
			'certificate_text' => 'Certificate included',
			'enroll_text'      => 'Enroll',
			'enroll_url'       => 'https://app.aautodrivingschool.com/courses/adult-driver-ed?ref=P9P9ZLRT',
			'login_text'       => 'Student Login',
			'login_url'        => 'https://app.aautodrivingschool.com/login',
		),
		'adult_es' => array(
			'title'            => 'Educación para Conductores Adultos de 6 Horas en Texas – Licencia TDLR N.º C3630',
			'title_url'        => 'https://aautodrivingschool.com/es/curso-de-educacion-para-conductores-adultos/',
			'class_label'      => '(clase de 6 horas)',
			'badge'            => 'CON LICENCIA TDLR',
			'age'              => 'Edad 18+',
			'features'         => 'Completa el curso en línea desde tu teléfono o computadora, en cualquier momento y lugar|Oferta especial: solo $39, pago único, sin cargos mensuales|Certificado emitido al completar todos los requisitos del curso|Precio del curso mostrado antes de inscribirte; las tarifas del DPS de Texas son separadas|Curso de educación para conductores adultos de Texas con licencia TDLR N.º C3630|100% en línea: sin aula, sin sala de espera y sin cita|Lecciones a tu ritmo: empieza, pausa y continúa cuando quieras|Curso en español para adultos de 18 años o más',
			'old_price'        => '',
			'currency'         => '$',
			'price'            => '39',
			'fee_note'         => 'Pago único',
			'certificate_text' => 'Certificado incluido',
			'enroll_text'      => 'Inscríbete',
			'enroll_url'       => 'https://app.aautodrivingschool.com/courses/educacin-para-conductores-adultos?ref=YFSIH2IV',
			'login_text'       => 'Acceso del estudiante',
			'login_url'        => 'https://app.aautodrivingschool.com/login',
		),
		'teen_en' => array(
			'title'            => 'Texas Parent Taught Drivers Ed – Online Course for Teens',
			'title_url'        => 'https://aautodrivingschool.com/parent-taught-driver-ed-texas/',
			'class_label'      => '(Teen Class · 24 hours online only)',
			'badge'            => 'TDLR LICENSED',
			'age'              => 'Ages 14-17',
			'features'         => 'Online coursework for Texas parent-taught driver education.|Empower your teen to drive smart.|Simple, safe, and parent-guided.|In-car instruction is provided by the parent/guardian, not by us.|TDLR-licensed online course for teens ages 14-17|Online coursework – study from any phone, tablet or computer|Self-paced lessons – start, pause and resume anytime|English course for Texas families',
			'old_price'        => '',
			'currency'         => '$',
			'price'            => '59',
			'fee_note'         => '',
			'certificate_text' => 'Certificate included',
			'enroll_text'      => 'Enroll',
			'enroll_url'       => 'https://app.aautodrivingschool.com/courses/teen-parent-taught-driving-course?ref=IUPO9COV',
			'login_text'       => 'Student Login',
			'login_url'        => 'https://app.aautodrivingschool.com/login',
		),
		'teen_es' => array(
			'title'            => 'Educación Vial para Adolescentes en Texas – Curso en Línea',
			'title_url'        => 'https://aautodrivingschool.com/es/educacion-de-conduccion-para-adolescentes/',
			'class_label'      => '(Clase para adolescentes · 24 horas, solo en línea)',
			'badge'            => 'CON LICENCIA TDLR',
			'age'              => 'Edades 14-17',
			'features'         => 'Curso en línea de educación vial para adolescentes en Texas, enseñado por los padres.|Ayuda a tu adolescente a conducir con seguridad.|Simple, seguro y guiado por los padres.|La instrucción en el automóvil la brinda el padre o tutor, no nosotros.|Curso en línea con licencia TDLR para adolescentes de 14 a 17 años|Curso en línea: estudia desde cualquier teléfono, tableta o computadora|Lecciones a tu ritmo: empieza, pausa y continúa en cualquier momento|Curso en español para familias de Texas',
			'old_price'        => '',
			'currency'         => '$',
			'price'            => '59',
			'fee_note'         => '',
			'certificate_text' => 'Certificado incluido',
			'enroll_text'      => 'Inscríbete',
			'enroll_url'       => 'https://app.aautodrivingschool.com/courses/curso-de-manejo-para-adolescentes-enseado-por-los-padres?ref=OPX90KFC',
			'login_text'       => 'Acceso del estudiante',
			'login_url'        => 'https://app.aautodrivingschool.com/login',
		),
	);
}

function aauto_course_cards_style() {
	static $printed = false;
	if ( $printed ) {
		return '';
	}
	$printed = true;
	ob_start();
	?>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800;900&display=swap" rel="stylesheet">
<style>
  .dc-grid {
    display: grid !important;
    gap: 24px 24px !important;
    width: 100% !important;
    max-width: 1280px !important;
    margin: 0 auto !important;
    padding: 18px !important;
    box-sizing: border-box !important;
    align-items: stretch !important;
    border: 3px solid #0b2545 !important;
    border-radius: 22px !important;
    background: #ffffff !important;
  }
  @media (max-width: 900px) {
    .dc-grid { gap: 16px !important; padding: 14px !important; }
  }
  @media (max-width: 640px) {
    .dc-grid {
      grid-template-columns: minmax(0, 1fr) !important;
      gap: 18px !important;
      padding: 10px !important;
      border-radius: 18px !important;
    }
  }
  .dc-cards .unified-pricing-card-wrapper {
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    background: #ffffff !important;
    border: 2.5px solid #ea580c !important;
    border-radius: 18px !important;
    padding: 12px !important;
    box-shadow: 0 6px 16px rgba(234, 88, 12, 0.12) !important;
    box-sizing: border-box !important;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    display: flex !important;
    flex-direction: column !important;
  }
  .dc-cards .unified-pricing-card-wrapper.dc-transparent,
  .dc-cards .unified-pricing-card-wrapper.dc-transparent .course-card-section,
  .dc-cards .unified-pricing-card-wrapper.dc-transparent .course-info-card,
  .dc-cards .unified-pricing-card-wrapper.dc-transparent .course-features-list,
  .dc-cards .unified-pricing-card-wrapper.dc-transparent .pricing-card-footer.unified-tray-layout {
    background: transparent !important;
  }
  .dc-cards .course-card-section {
    width: 100% !important;
    margin: 0 auto 8px auto !important;
    box-sizing: border-box !important;
  }
  .dc-cards .course-main-title,
  .dc-cards .course-main-title-styled {
    font-size: 22px !important;
    font-weight: 900 !important;
    color: #ea580c !important;
    margin: 2px 0 6px 0 !important;
    letter-spacing: -0.5px !important;
    line-height: 1.25 !important;
  }
  .dc-cards .course-main-title a {
    color: inherit !important;
    text-decoration: none !important;
  }
  .dc-cards .course-info-card {
    background: #ffffff !important;
    border: none !important;
    border-radius: 0px !important;
    padding: 6px 0px !important;
    box-shadow: none !important;
    margin-bottom: 8px !important;
  }
  .dc-cards .card-top-row {
    display: flex !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 8px !important;
  }
  .dc-cards .class-label {
    font-size: 14px !important;
    font-weight: 700 !important;
    color: #64748b !important;
  }
  .dc-cards .certificate-badge,
  .dc-cards .age-badge {
    background: #fff7ed !important;
    color: #ea580c !important;
    font-size: 11px !important;
    font-weight: 800 !important;
    padding: 3px 10px !important;
    border-radius: 6px !important;
    border: 1px solid #fed7aa !important;
    letter-spacing: 0.5px !important;
  }
  .dc-cards .age-badge {
    background: #f0fdf4 !important;
    color: #16a34a !important;
    border-color: #bbf7d0 !important;
  }
  .dc-cards .course-features-list {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 9px !important;
  }
  .dc-cards .course-features-list li {
    display: flex !important;
    align-items: flex-start !important;
    gap: 10px !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    line-height: 1.4 !important;
    color: #0b2545 !important;
  }
  .dc-cards .check-icon {
    color: #38bdf8 !important;
    flex-shrink: 0 !important;
    margin-top: 1px !important;
  }
  @media (min-width: 1000px) {
    .dc-cards .course-main-title,
    .dc-cards .course-main-title-styled { font-size: 26px !important; }
    .dc-cards .class-label { font-size: 15px !important; }
    .dc-cards .course-features-list li { font-size: 16px !important; }
    .dc-cards .unified-pricing-card-wrapper { padding: 18px 20px !important; }
    .dc-cards .pricing-card-footer.unified-tray-layout {
      flex-direction: row !important;
      gap: 18px !important;
      padding-top: 10px !important;
    }
    .dc-cards .pricing-card-footer.unified-tray-layout .price-stack {
      width: 150px !important;
      flex-shrink: 0 !important;
    }
    .dc-cards .buttons-tray-wrap { flex: 1 1 auto !important; width: auto !important; }
  }
  .dc-cards .pricing-card-footer.unified-tray-layout {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    box-sizing: border-box !important;
    gap: 6px !important;
    padding-top: 6px !important;
    border-top: none !important;
    margin-top: auto !important;
  }
  .dc-cards .pricing-card-footer.unified-tray-layout .price-stack {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
    width: 100% !important;
    margin: 0 !important;
  }
  .dc-cards .old-price {
    font-size: 16px !important;
    font-weight: 700 !important;
    color: #1e293b !important;
    text-decoration: line-through !important;
    text-decoration-thickness: 2px !important;
    line-height: 1 !important;
  }
  .dc-cards .current-price {
    font-size: 40px !important;
    font-weight: 800 !important;
    color: #047857 !important;
    line-height: 1 !important;
    letter-spacing: -1.2px !important;
    margin: 2px 0 !important;
  }
  .dc-cards .current-price .currency {
    font-size: 22px !important;
    font-weight: 700 !important;
    vertical-align: top !important;
  }
  .dc-cards .fee-note {
    font-size: 12px !important;
    font-weight: 600 !important;
    color: #64748b !important;
  }
  .dc-cards .fee-note.fee-orange { color: #ea580c !important; }
  .dc-cards .buttons-tray-wrap {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    padding: 8px !important;
    width: 100% !important;
    box-sizing: border-box !important;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.85) 0%, rgba(215, 235, 255, 0.45) 100%) !important;
    backdrop-filter: blur(20px) !important;
    -webkit-backdrop-filter: blur(20px) !important;
    border-radius: 28px !important;
    border: none !important;
    box-shadow: 0 10px 20px rgba(20, 70, 120, 0.1) !important;
  }
  .dc-cards .buttons-tray-wrap .gel-interactive-btn {
    position: relative !important;
    display: block !important;
    width: 100% !important;
    text-decoration: none !important;
    background: transparent !important;
    border: none !important;
    padding: 0 !important;
    margin: 0 !important;
    cursor: pointer !important;
    user-select: none !important;
    -webkit-tap-highlight-color: transparent !important;
    box-sizing: border-box !important;
  }
  .dc-cards .buttons-tray-wrap .gel-pill-body {
    position: relative !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    height: 44px !important;
    border-radius: 50px !important;
    background: #ffffff !important;
    border-top: 1.8px solid #ffffff !important;
    border-bottom: 2px solid #8ec1ea !important;
    border-left: 1.5px solid #d0e7fa !important;
    border-right: 1.5px solid #d0e7fa !important;
    box-shadow: 0 4px 10px rgba(40, 85, 130, 0.08), inset 0 1.5px 2px #ffffff !important;
    overflow: hidden !important;
    box-sizing: border-box !important;
    transition: transform 0.2s ease, box-shadow 0.2s ease !important;
  }
  .dc-cards .glass-rim {
    position: absolute !important;
    inset: 2px !important;
    border-radius: 46px !important;
    border: 1.2px solid rgba(255, 255, 255, 0.6) !important;
    pointer-events: none !important;
    z-index: 3 !important;
  }
  .dc-cards .gloss-top {
    position: absolute !important;
    top: 1px !important;
    left: 14px !important;
    right: 14px !important;
    height: 28% !important;
    border-radius: 40px 40px 60% 60% !important;
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0) 100%) !important;
    z-index: 5 !important;
    pointer-events: none !important;
  }
  .dc-cards .liquid-layer {
    position: absolute !important;
    inset: 0 !important;
    opacity: 0 !important;
    z-index: 1 !important;
    transition: opacity 0.3s ease !important;
  }
  .dc-cards .btn-save .liquid-layer {
    background: radial-gradient(circle at 45% 45%, #60a5fa 0%, #2563eb 55%, #1e3a8a 100%) !important;
  }
  .dc-cards .btn-enroll .liquid-layer {
    background: radial-gradient(circle at 48% 38%, #ff1a2b 0%, #d90429 45%, #990000 80%, #590004 100%) !important;
  }
  .dc-cards .btn-start .liquid-layer {
    background: radial-gradient(circle at 45% 45%, #ff7b00 0%, #e04b00 55%, #691f00 100%) !important;
  }
  .dc-cards .gel-interactive-btn:hover .gel-pill-body {
    transform: translateY(-2px) scale(1.01) !important;
  }
  .dc-cards .gel-interactive-btn:hover .liquid-layer { opacity: 1 !important; }
  .dc-cards .btn-save:hover .gel-pill-body { box-shadow: 0 8px 18px rgba(37, 99, 235, 0.4) !important; }
  .dc-cards .btn-enroll:hover .gel-pill-body { box-shadow: 0 8px 18px rgba(217, 4, 41, 0.5) !important; }
  .dc-cards .btn-start:hover .gel-pill-body { box-shadow: 0 8px 18px rgba(224, 75, 0, 0.4) !important; }
  .dc-cards .pricing-card-footer .btn-inner {
    position: relative !important;
    z-index: 10 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: auto !important;
    gap: 8px !important;
    color: #0b2545 !important;
    fill: #0b2545 !important;
    transition: color 0.2s ease, fill 0.2s ease !important;
  }
  .dc-cards .btn-inner svg {
    color: #0b2545 !important;
    stroke: #0b2545 !important;
    flex-shrink: 0 !important;
    transition: color 0.2s ease, stroke 0.2s ease !important;
  }
  .dc-cards .btn-start .btn-inner svg {
    fill: #0b2545 !important;
    stroke: none !important;
  }
  .dc-cards .pricing-card-footer .btn-text {
    font-size: 14px !important;
    font-weight: 800 !important;
    letter-spacing: -0.2px !important;
    color: #0b2545 !important;
    white-space: nowrap !important;
    transition: color 0.2s ease !important;
  }
  .dc-cards .gel-interactive-btn:hover .btn-inner,
  .dc-cards .gel-interactive-btn:hover .btn-text,
  .dc-cards .gel-interactive-btn:active .btn-inner,
  .dc-cards .gel-interactive-btn:active .btn-text {
    color: #ffffff !important;
    fill: #ffffff !important;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.5)) !important;
  }
  .dc-cards .gel-interactive-btn:hover .btn-inner svg,
  .dc-cards .gel-interactive-btn:active .btn-inner svg {
    color: #ffffff !important;
    stroke: #ffffff !important;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.5)) !important;
  }
  .dc-cards .btn-start:hover .btn-inner svg,
  .dc-cards .btn-start:active .btn-inner svg {
    fill: #ffffff !important;
    stroke: none !important;
  }
  @media (max-width: 480px) {
    .dc-cards .unified-pricing-card-wrapper {
      padding: 10px 8px !important;
      margin: 0 auto !important;
    }
    .dc-cards .course-main-title,
    .dc-cards .course-main-title-styled { font-size: 19px !important; }
  }

  .dc-grid.dc-cols-1 { grid-template-columns: minmax(0, 1fr) !important; }
  .dc-grid.dc-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
  .dc-grid.dc-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; }
  .dc-grid.dc-cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)) !important; }
  .dc-single {
    width: 100% !important;
    max-width: 640px !important;
    margin: 0 auto !important;
    box-sizing: border-box !important;
  }
  @media (max-width: 1024px) {
    .dc-grid.dc-cols-3,
    .dc-grid.dc-cols-4 { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
  }
  @media (max-width: 640px) {
    .dc-grid.dc-cols-1,
    .dc-grid.dc-cols-2,
    .dc-grid.dc-cols-3,
    .dc-grid.dc-cols-4 { grid-template-columns: minmax(0, 1fr) !important; }
  }
</style>
	<?php
	return ob_get_clean();
}

function aauto_course_card_render( $card, $extra_class = '' ) {
	$check_icon = '<svg class="check-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>';
	$tag_icon   = '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>';
	$book_icon  = '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>';
	$play_icon  = '<svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true" focusable="false"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>';

	ob_start();
	?>
  <div class="unified-pricing-card-wrapper<?php echo '' !== $extra_class ? ' ' . esc_attr( $extra_class ) : ''; ?>">
    <div class="course-card-section">
		<?php if ( '' !== $card['title'] ) : ?>
      <h2 class="course-main-title">
			<?php if ( '' !== $card['title_url'] ) : ?>
        <a href="<?php echo esc_url( $card['title_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $card['title'] ); ?></a>
			<?php else : ?>
        <?php echo esc_html( $card['title'] ); ?>
			<?php endif; ?>
      </h2>
		<?php endif; ?>
      <div class="course-info-card">
        <div class="card-top-row">
			<?php if ( '' !== $card['class_label'] ) : ?>
          <span class="class-label"><?php echo esc_html( $card['class_label'] ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== $card['badge'] ) : ?>
          <span class="certificate-badge"><?php echo esc_html( $card['badge'] ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== $card['age'] ) : ?>
          <span class="age-badge"><?php echo esc_html( $card['age'] ); ?></span>
			<?php endif; ?>
        </div>
      </div>
		<?php if ( ! empty( $card['features'] ) ) : ?>
      <ul class="course-features-list">
			<?php foreach ( $card['features'] as $feature ) : ?>
        <li><?php echo $check_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static inline SVG. ?><span><?php echo esc_html( $feature ); ?></span></li>
			<?php endforeach; ?>
      </ul>
		<?php endif; ?>
    </div>
    <div class="pricing-card-footer unified-tray-layout">
      <div class="price-stack">
        <div class="old-price"><?php echo esc_html( $card['old_price'] ); ?></div>
		<?php if ( '' !== $card['price'] ) : ?>
        <div class="current-price"><span class="currency"><?php echo esc_html( $card['currency'] ); ?></span><?php echo esc_html( $card['price'] ); ?></div>
		<?php endif; ?>
		<?php if ( '' !== $card['fee_note'] ) : ?>
        <div class="fee-note"><?php echo esc_html( $card['fee_note'] ); ?></div>
		<?php endif; ?>
      </div>
      <div class="buttons-tray-wrap">
		<?php if ( '' !== $card['certificate_text'] ) : ?>
        <div class="gel-interactive-btn btn-save" tabindex="0" role="button" aria-label="<?php echo esc_attr( $card['certificate_text'] ); ?>">
          <div class="gel-pill-body"><div class="liquid-layer"></div><div class="glass-rim"></div><div class="gloss-top"></div>
            <div class="btn-inner"><?php echo $tag_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static inline SVG. ?><span class="btn-text"><?php echo esc_html( $card['certificate_text'] ); ?></span></div>
          </div>
        </div>
		<?php endif; ?>
		<?php if ( '' !== $card['enroll_text'] && '' !== $card['enroll_url'] ) : ?>
        <a href="<?php echo esc_url( $card['enroll_url'] ); ?>" target="_blank" rel="noopener" class="gel-interactive-btn btn-enroll">
          <div class="gel-pill-body"><div class="liquid-layer"></div><div class="glass-rim"></div><div class="gloss-top"></div>
            <div class="btn-inner"><?php echo $book_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static inline SVG. ?><span class="btn-text"><?php echo esc_html( $card['enroll_text'] ); ?></span></div>
          </div>
        </a>
		<?php endif; ?>
		<?php if ( '' !== $card['login_text'] && '' !== $card['login_url'] ) : ?>
        <a href="<?php echo esc_url( $card['login_url'] ); ?>" target="_blank" rel="noopener" class="gel-interactive-btn btn-start">
          <div class="gel-pill-body"><div class="liquid-layer"></div><div class="glass-rim"></div><div class="gloss-top"></div>
            <div class="btn-inner"><?php echo $play_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static inline SVG. ?><span class="btn-text"><?php echo esc_html( $card['login_text'] ); ?></span></div>
          </div>
        </a>
		<?php endif; ?>
      </div>
    </div>
  </div>
	<?php
	return ob_get_clean();
}

function aauto_course_card_shortcode( $atts, $content = null ) {
	$raw_atts = is_array( $atts ) ? $atts : array();
	$preset   = isset( $raw_atts['preset'] ) ? trim( (string) $raw_atts['preset'] ) : '';
	$presets  = aauto_course_card_presets();

	if ( isset( $presets[ $preset ] ) ) {
		$defaults = $presets[ $preset ];
	} else {
		$defaults = array(
			'title'            => '',
			'title_url'        => '',
			'class_label'      => '',
			'badge'            => '',
			'age'              => '',
			'features'         => '',
			'old_price'        => '',
			'currency'         => '$',
			'price'            => '',
			'fee_note'         => '',
			'certificate_text' => 'Certificate included',
			'enroll_text'      => 'Enroll',
			'enroll_url'       => '',
			'login_text'       => 'Student Login',
			'login_url'        => 'https://app.aautodrivingschool.com/login',
		);
	}
	$defaults['preset'] = '';
	$defaults['class']  = '';

	$atts = shortcode_atts( $defaults, $atts, 'course_card' );

	$card = array();
	foreach ( array_keys( $defaults ) as $field ) {
		if ( 'preset' === $field || 'class' === $field ) {
			continue;
		}
		$card[ $field ] = trim( (string) $atts[ $field ] );
	}

	// Features: lines written inside the shortcode win over the attribute.
	$content_features = array();
	if ( null !== $content && '' !== trim( (string) $content ) ) {
		$text = preg_replace( '/<br\s*\/?>/i', "\n", (string) $content );
		$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, 'UTF-8' );
		$content_features = array_values(
			array_filter(
				array_map( 'trim', preg_split( '/\r\n|\r|\n/', $text ) ),
				static function ( $item ) {
					return '' !== $item;
				}
			)
		);
	}
	if ( ! empty( $content_features ) ) {
		$card['features'] = $content_features;
	} else {
		$card['features'] = array_values(
			array_filter(
				array_map( 'trim', explode( '|', $card['features'] ) ),
				static function ( $item ) {
					return '' !== $item;
				}
			)
		);
	}

	$html = aauto_course_card_render( $card, trim( (string) $atts['class'] ) );

	// Standalone card (not inside [course_cards]) gets its own wrapper.
	if ( empty( $GLOBALS['aauto_inside_course_cards'] ) ) {
		return aauto_course_cards_style() . '<div class="dc-cards dc-single">' . $html . '</div>';
	}

	return $html;
}

function aauto_course_cards_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'columns' => '2',
			'gap'     => '24',
			'class'   => '',
		),
		$atts,
		'course_cards'
	);

	$columns = max( 1, min( 4, (int) $atts['columns'] ) );
	$gap     = max( 0, min( 60, (int) $atts['gap'] ) );
	$class   = trim( (string) $atts['class'] );

	$GLOBALS['aauto_inside_course_cards'] = isset( $GLOBALS['aauto_inside_course_cards'] )
		? $GLOBALS['aauto_inside_course_cards'] + 1
		: 1;
	$inner = null !== $content ? do_shortcode( $content ) : '';
	$GLOBALS['aauto_inside_course_cards']--;

	if ( '' === trim( $inner ) ) {
		return '';
	}

	return aauto_course_cards_style()
		. '<div class="dc-grid dc-cards dc-cols-' . $columns . ( '' !== $class ? ' ' . esc_attr( $class ) : '' ) . '" style="gap:' . $gap . 'px !important;">'
		. $inner
		. '</div>';
}

endif;

add_shortcode( 'course_cards', 'aauto_course_cards_shortcode' );
add_shortcode( 'course_card', 'aauto_course_card_shortcode' );
