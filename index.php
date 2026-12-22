<?php 
require_once 'includes/language.php'; 
include 'includes/header.php'; 

$wa_number = '521029384756';
$wa_link = 'https://wa.me/' . $wa_number . '?text=' . urlencode('Hola Textil Marno, me gustaría solicitar asesoría y cotización.');
?>

<!-- HERO -->
<section id="inicio" class="relative bg-dark-surface text-dark-on-surface overflow-hidden">
  <img src="assets/img/hero_textil.jpg" alt="Textiles y fibras de Textil Marno" class="absolute inset-0 h-full w-full object-cover">
  <div class="absolute inset-0 bg-gradient-to-r from-dark-surface/95 via-dark-surface/80 to-dark-surface/45"></div>

  <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12">
    <div class="py-16 lg:py-24 max-w-2xl flex flex-col gap-6">
      <div class="flex items-center gap-3 hero-animate">
        <span class="inline-flex h-2.5 w-2.5 rounded-full bg-accent"></span>
        <span class="font-body text-body-md text-dark-on-surface-variant"><?php echo $lang['hero_badge']; ?></span>
      </div>

      <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-dark-on-surface text-balance hero-animate hero-animate-delay-1">
        <?php echo $lang['hero_title']; ?>
      </h1>

      <p class="font-body text-body-lg text-dark-on-surface-variant max-w-xl text-pretty hero-animate hero-animate-delay-2">
        <?php echo $lang['hero_subtitle']; ?>
      </p>

      <div class="flex flex-wrap items-center gap-4 pt-2 hero-animate hero-animate-delay-3">
        <a href="<?php echo $wa_link; ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-3 rounded-full bg-light-primary-container text-light-on-primary-container pl-6 pr-2 py-2 transition-colors duration-150 hover:bg-light-primary">
          <span class="font-body text-label-lg"><?php echo $lang['hero_cta_primary']; ?></span>
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-accent text-on-accent">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_outward</span>
          </span>
        </a>
      </div>
    </div>

    <!-- Trust Strip -->
    <div class="py-5 border-t border-dark-outline-variant/50 grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="flex items-center gap-2.5">
        <span class="material-symbols-outlined text-accent text-title-md" aria-hidden="true">check_circle</span>
        <span class="font-body text-body-md text-dark-on-surface"><?php echo $lang['trust_1']; ?></span>
      </div>
      <div class="flex items-center gap-2.5">
        <span class="material-symbols-outlined text-accent text-title-md" aria-hidden="true">check_circle</span>
        <span class="font-body text-body-md text-dark-on-surface"><?php echo $lang['trust_2']; ?></span>
      </div>
      <div class="flex items-center gap-2.5">
        <span class="material-symbols-outlined text-accent text-title-md" aria-hidden="true">check_circle</span>
        <span class="font-body text-body-md text-dark-on-surface"><?php echo $lang['trust_3']; ?></span>
      </div>
      <div class="flex items-center gap-2.5">
        <span class="material-symbols-outlined text-accent text-title-md" aria-hidden="true">check_circle</span>
        <span class="font-body text-body-md text-dark-on-surface"><?php echo $lang['trust_4']; ?></span>
      </div>
    </div>
  </div>
</section>

<!-- SOBRE NOSOTROS / INDUSTRIA -->
<section id="nosotros" class="bg-light-surface py-section lg:py-section-lg">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col items-center gap-12">
    <div class="flex flex-col items-center text-center gap-4 max-w-3xl reveal">
      <span class="inline-flex items-center gap-1.5 rounded-full bg-light-secondary-container text-light-on-secondary-container px-4 py-1.5">
        <span class="font-label text-label-sm"><?php echo $lang['about_badge']; ?></span>
      </span>
      <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
        <?php echo $lang['about_heading']; ?>
      </h2>
    </div>

    <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
      <article class="lg:col-span-4 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-6 flex flex-col justify-between gap-8 reveal card-lift">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-accent/20 text-light-primary">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">verified</span>
        </span>
        <div class="flex flex-col gap-3">
          <h3 class="font-headline text-title-lg text-light-on-surface"><?php echo $lang['about_card_title']; ?></h3>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty"><?php echo $lang['about_card_text']; ?></p>
          <a href="about.php" class="inline-flex items-center gap-2 font-body text-label-lg text-light-primary underline underline-offset-4 mt-2">
            <?php echo $lang['about_cta']; ?>
          </a>
        </div>
      </article>

      <div class="lg:col-span-8 relative rounded-lg overflow-hidden border border-light-outline-variant min-h-[280px] reveal reveal-delay-1 img-zoom">
        <img src="https://images.unsplash.com/photo-1620799139507-2a76f79a2f4d?auto=format&fit=crop&w=1200&q=80" alt="Textiles y materiales industriales" class="h-full w-full object-cover">
      </div>
    </div>
  </div>
</section>

<!-- SERVICIOS -->
<section id="servicios" class="bg-dark-surface text-dark-on-surface py-section lg:py-section-lg">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col items-center gap-12">
    <div class="flex flex-col items-center text-center gap-4 max-w-2xl reveal">
      <span class="inline-flex items-center rounded-full bg-dark-surface-container-high border border-dark-outline-variant text-dark-primary px-4 py-1.5">
        <span class="font-label text-label-sm"><?php echo $lang['services_badge']; ?></span>
      </span>
      <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-dark-on-surface text-balance"><?php echo $lang['services_heading']; ?></h2>
    </div>

    <div class="w-full grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
      <article class="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant overflow-hidden flex flex-col h-full reveal card-lift img-zoom">
        <div class="overflow-hidden"><img src="assets/img/prod2.webp" alt="Telas industriales" class="w-full h-56 object-cover"></div>
        <div class="p-6 flex flex-col gap-2">
          <h3 class="font-headline text-title-lg text-dark-on-surface"><?php echo $lang['service_1_title']; ?></h3>
          <p class="font-body text-body-md text-dark-on-surface-variant"><?php echo $lang['service_1_text']; ?></p>
        </div>
      </article>

      <article class="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant overflow-hidden flex flex-col h-full reveal reveal-delay-1 card-lift img-zoom">
        <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1558171813-4c088753af8f?auto=format&fit=crop&w=1200&q=80" alt="Suministro industrial textil" class="w-full h-56 object-cover"></div>
        <div class="p-6 flex flex-col gap-2">
          <h3 class="font-headline text-title-lg text-dark-on-surface"><?php echo $lang['service_2_title']; ?></h3>
          <p class="font-body text-body-md text-dark-on-surface-variant"><?php echo $lang['service_2_text']; ?></p>
        </div>
      </article>

      <article class="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant overflow-hidden flex flex-col h-full reveal reveal-delay-2 card-lift img-zoom">
        <div class="overflow-hidden"><img src="assets/img/prod11.avif" alt="Fibras sustentables" class="w-full h-56 object-cover"></div>
        <div class="p-6 flex flex-col gap-2">
          <h3 class="font-headline text-title-lg text-dark-on-surface"><?php echo $lang['service_3_title']; ?></h3>
          <p class="font-body text-body-md text-dark-on-surface-variant"><?php echo $lang['service_3_text']; ?></p>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- CATEGORÍAS / CATÁLOGO (reales) -->
<section id="catalogo" class="bg-light-surface py-section lg:py-section-lg border-b border-light-outline-variant">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col items-center gap-12">
    <div class="flex flex-col items-center text-center gap-4 max-w-2xl reveal">
      <span class="inline-flex items-center rounded-full bg-light-secondary-container text-light-on-secondary-container px-4 py-1.5">
        <span class="font-label text-label-sm"><?php echo $lang['catalog_badge']; ?></span>
      </span>
      <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance"><?php echo $lang['catalog_heading']; ?></h2>
    </div>

    <div class="w-full grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
      <article class="rounded-lg overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant flex flex-col h-full reveal card-lift img-zoom">
        <div class="overflow-hidden"><img src="assets/img/prod2.webp" alt="Telas Industriales" class="w-full h-60 object-cover"></div>
        <div class="p-6 flex flex-col gap-3 flex-1">
          <span class="font-label text-label-sm text-light-on-surface-variant"><?php echo $lang['catalog_ref']; ?> 01</span>
          <h3 class="font-headline text-title-lg text-light-on-surface"><?php echo $lang['card_pc_title']; ?></h3>
          <p class="font-body text-body-md text-light-on-surface-variant flex-1"><?php echo $lang['card_pc_text']; ?></p>
          <a href="category.php?cat=telas-industriales" class="inline-flex items-center justify-between w-full rounded-full bg-light-primary text-light-on-primary pl-5 pr-1.5 py-1.5 transition-colors duration-150 hover:bg-light-primary-container mt-2">
            <span class="font-body text-label-lg"><?php echo $lang['card_pc_btn']; ?></span>
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-accent text-on-accent">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_outward</span>
            </span>
          </a>
        </div>
      </article>

      <article class="rounded-lg overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant flex flex-col h-full reveal reveal-delay-1 card-lift img-zoom">
        <div class="overflow-hidden"><img src="assets/img/prod12.jpeg" alt="Línea Sustentable" class="w-full h-60 object-cover"></div>
        <div class="p-6 flex flex-col gap-3 flex-1">
          <span class="font-label text-label-sm text-light-on-surface-variant"><?php echo $lang['catalog_ref']; ?> 02</span>
          <h3 class="font-headline text-title-lg text-light-on-surface"><?php echo $lang['card_comp_title']; ?></h3>
          <p class="font-body text-body-md text-light-on-surface-variant flex-1"><?php echo $lang['card_comp_text']; ?></p>
          <a href="category.php?cat=sustentables" class="inline-flex items-center justify-between w-full rounded-full bg-light-primary text-light-on-primary pl-5 pr-1.5 py-1.5 transition-colors duration-150 hover:bg-light-primary-container mt-2">
            <span class="font-body text-label-lg"><?php echo $lang['card_comp_btn']; ?></span>
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-accent text-on-accent">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_outward</span>
            </span>
          </a>
        </div>
      </article>

      <article class="rounded-lg overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant flex flex-col h-full reveal reveal-delay-2 card-lift img-zoom">
        <div class="overflow-hidden"><img src="assets/img/prod22.webp" alt="Textiles Hogar" class="w-full h-60 object-cover"></div>
        <div class="p-6 flex flex-col gap-3 flex-1">
          <span class="font-label text-label-sm text-light-on-surface-variant"><?php echo $lang['catalog_ref']; ?> 03</span>
          <h3 class="font-headline text-title-lg text-light-on-surface"><?php echo $lang['card_inf_title']; ?></h3>
          <p class="font-body text-body-md text-light-on-surface-variant flex-1"><?php echo $lang['card_inf_text']; ?></p>
          <a href="category.php?cat=textiles-hogar" class="inline-flex items-center justify-between w-full rounded-full bg-light-primary text-light-on-primary pl-5 pr-1.5 py-1.5 transition-colors duration-150 hover:bg-light-primary-container mt-2">
            <span class="font-body text-label-lg"><?php echo $lang['card_inf_btn']; ?></span>
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-accent text-on-accent">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_outward</span>
            </span>
          </a>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- SECTORES -->
<section class="bg-light-surface-container-low py-section lg:py-section-lg">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
    <div class="lg:col-span-5 flex flex-col items-start gap-5 reveal">
      <span class="inline-flex items-center rounded-full bg-light-secondary-container text-light-on-secondary-container px-4 py-1.5">
        <span class="font-label text-label-sm"><?php echo $lang['sectors_badge']; ?></span>
      </span>
      <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance"><?php echo $lang['sectors_heading']; ?></h2>
      <p class="font-body text-body-lg text-light-on-surface-variant text-pretty"><?php echo $lang['sectors_text']; ?></p>
      <a href="#catalogo" class="inline-flex items-center gap-3 rounded-full bg-light-primary text-light-on-primary pl-6 pr-2 py-2 transition-colors duration-150 hover:bg-light-primary-container">
        <span class="font-body text-label-lg"><?php echo $lang['sectors_cta']; ?></span>
        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-accent text-on-accent">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_outward</span>
        </span>
      </a>
    </div>

    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6">
      <div class="rounded-lg overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant reveal card-lift img-zoom">
        <div class="overflow-hidden"><img src="assets/img/prod3.jpg" alt="Indumentaria y uniformes" class="w-full h-56 object-cover"></div>
        <div class="p-5 flex flex-col gap-1">
          <h3 class="font-body text-title-md text-light-on-surface"><?php echo $lang['sector_1_title']; ?></h3>
          <p class="font-body text-body-md text-light-on-surface-variant"><?php echo $lang['sector_1_text']; ?></p>
        </div>
      </div>
      <div class="rounded-lg overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant reveal reveal-delay-1 card-lift img-zoom">
        <div class="overflow-hidden"><img src="assets/img/prod21.webp" alt="Hogar y decoración" class="w-full h-56 object-cover"></div>
        <div class="p-5 flex flex-col gap-1">
          <h3 class="font-body text-title-md text-light-on-surface"><?php echo $lang['sector_2_title']; ?></h3>
          <p class="font-body text-body-md text-light-on-surface-variant"><?php echo $lang['sector_2_text']; ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- POR QUÉ ELEGIRNOS -->
<section class="bg-light-surface py-section lg:py-section-lg">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
    <div class="lg:col-span-5 reveal">
      <img src="assets/img/tela_02.jpg" alt="Control de calidad textil" class="w-full h-[480px] object-cover rounded-xl border border-light-outline-variant">
    </div>

    <div class="lg:col-span-7 flex flex-col items-start gap-6 reveal reveal-delay-1">
      <span class="inline-flex items-center rounded-full bg-light-secondary-container text-light-on-secondary-container px-4 py-1.5">
        <span class="font-label text-label-sm"><?php echo $lang['why_badge']; ?></span>
      </span>
      <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance"><?php echo $lang['why_heading']; ?></h2>

      <div class="w-full flex flex-col gap-4 pt-2">
        <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-start gap-4 reveal card-lift">
          <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-light-primary text-light-on-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified</span>
          </span>
          <div class="flex flex-col gap-1">
            <h3 class="font-body text-title-md text-light-on-surface"><?php echo $lang['why_1_title']; ?></h3>
            <p class="font-body text-body-md text-light-on-surface-variant"><?php echo $lang['why_1_text']; ?></p>
          </div>
        </div>

        <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-start gap-4 reveal reveal-delay-1 card-lift">
          <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-light-primary text-light-on-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">eco</span>
          </span>
          <div class="flex flex-col gap-1">
            <h3 class="font-body text-title-md text-light-on-surface"><?php echo $lang['why_2_title']; ?></h3>
            <p class="font-body text-body-md text-light-on-surface-variant"><?php echo $lang['why_2_text']; ?></p>
          </div>
        </div>

        <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-start gap-4 reveal reveal-delay-2 card-lift">
          <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-light-primary text-light-on-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">local_shipping</span>
          </span>
          <div class="flex flex-col gap-1">
            <h3 class="font-body text-title-md text-light-on-surface"><?php echo $lang['why_3_title']; ?></h3>
            <p class="font-body text-body-md text-light-on-surface-variant"><?php echo $lang['why_3_text']; ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PROCESO -->
<section id="proceso" class="bg-dark-surface text-dark-on-surface py-section lg:py-section-lg">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col items-center gap-12">
    <div class="flex flex-col items-center text-center gap-4 max-w-2xl reveal">
      <span class="inline-flex items-center rounded-full bg-dark-surface-container-high border border-dark-outline-variant text-dark-primary px-4 py-1.5">
        <span class="font-label text-label-sm"><?php echo $lang['process_badge']; ?></span>
      </span>
      <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-dark-on-surface text-balance"><?php echo $lang['process_heading']; ?></h2>
    </div>

    <div class="w-full grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
      <article class="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant p-8 flex flex-col items-center text-center gap-5 h-full reveal card-lift">
        <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-accent text-on-accent">
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">support_agent</span>
        </span>
        <h3 class="font-headline text-title-lg text-dark-on-surface"><?php echo $lang['process_1_title']; ?></h3>
        <p class="font-body text-body-md text-dark-on-surface-variant"><?php echo $lang['process_1_text']; ?></p>
      </article>

      <article class="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant p-8 flex flex-col items-center text-center gap-5 h-full reveal reveal-delay-1 card-lift">
        <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-accent text-on-accent">
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">fact_check</span>
        </span>
        <h3 class="font-headline text-title-lg text-dark-on-surface"><?php echo $lang['process_2_title']; ?></h3>
        <p class="font-body text-body-md text-dark-on-surface-variant"><?php echo $lang['process_2_text']; ?></p>
      </article>

      <article class="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant p-8 flex flex-col items-center text-center gap-5 h-full reveal reveal-delay-2 card-lift">
        <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-accent text-on-accent">
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">local_shipping</span>
        </span>
        <h3 class="font-headline text-title-lg text-dark-on-surface"><?php echo $lang['process_3_title']; ?></h3>
        <p class="font-body text-body-md text-dark-on-surface-variant"><?php echo $lang['process_3_text']; ?></p>
      </article>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="bg-light-surface-container-low py-section lg:py-section-lg">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
    <div class="lg:col-span-5 flex flex-col items-start gap-4 reveal">
      <span class="inline-flex items-center rounded-full bg-light-secondary-container text-light-on-secondary-container px-4 py-1.5">
        <span class="font-label text-label-sm"><?php echo $lang['faq_badge']; ?></span>
      </span>
      <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance"><?php echo $lang['faq_heading']; ?></h2>
      <p class="font-body text-body-md text-light-on-surface-variant text-pretty"><?php echo $lang['faq_text']; ?></p>
    </div>

    <div class="lg:col-span-7 reveal reveal-delay-1">
      <div class="flex flex-col gap-3">
        <details name="faq-marno" class="group rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-5" open>
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
            <span class="font-body text-title-md text-light-on-surface"><?php echo $lang['faq_1_q']; ?></span>
            <span class="material-symbols-outlined text-light-on-surface-variant transition-transform duration-150 group-open:rotate-180" aria-hidden="true">expand_more</span>
          </summary>
          <div class="pt-3"><p class="font-body text-body-md text-light-on-surface-variant"><?php echo $lang['faq_1_a']; ?></p></div>
        </details>
        <details name="faq-marno" class="group rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-5">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
            <span class="font-body text-title-md text-light-on-surface"><?php echo $lang['faq_2_q']; ?></span>
            <span class="material-symbols-outlined text-light-on-surface-variant transition-transform duration-150 group-open:rotate-180" aria-hidden="true">expand_more</span>
          </summary>
          <div class="pt-3"><p class="font-body text-body-md text-light-on-surface-variant"><?php echo $lang['faq_2_a']; ?></p></div>
        </details>
        <details name="faq-marno" class="group rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-5">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
            <span class="font-body text-title-md text-light-on-surface"><?php echo $lang['faq_3_q']; ?></span>
            <span class="material-symbols-outlined text-light-on-surface-variant transition-transform duration-150 group-open:rotate-180" aria-hidden="true">expand_more</span>
          </summary>
          <div class="pt-3"><p class="font-body text-body-md text-light-on-surface-variant"><?php echo $lang['faq_3_a']; ?></p></div>
        </details>
        <details name="faq-marno" class="group rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-5">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
            <span class="font-body text-title-md text-light-on-surface"><?php echo $lang['faq_4_q']; ?></span>
            <span class="material-symbols-outlined text-light-on-surface-variant transition-transform duration-150 group-open:rotate-180" aria-hidden="true">expand_more</span>
          </summary>
          <div class="pt-3"><p class="font-body text-body-md text-light-on-surface-variant"><?php echo $lang['faq_4_a']; ?></p></div>
        </details>
      </div>
    </div>
  </div>
</section>

<!-- CONTACTO -->
<section id="contacto" class="bg-light-surface py-section lg:py-section-lg border-b border-light-outline-variant">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
    <div class="lg:col-span-5 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-8 flex flex-col justify-between gap-6 reveal card-lift">
      <div class="flex flex-col gap-3">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-light-primary text-light-on-primary">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">support_agent</span>
        </span>
        <h2 class="font-headline text-headline-md text-light-on-surface"><?php echo $lang['contact_heading']; ?></h2>
        <p class="font-body text-body-md text-light-on-surface-variant"><?php echo $lang['contact_text']; ?></p>
      </div>
      <div class="flex flex-col gap-3 pt-4 border-t border-light-outline-variant">
        <div class="flex items-center gap-3">
          <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">call</span>
          <a href="https://wa.me/521029384756" target="_blank" rel="noopener" class="font-body text-body-md text-light-on-surface hover:underline"><?php echo $lang['contact_phone_value']; ?> (WhatsApp)</a>
        </div>
        <div class="flex items-center gap-3">
          <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">location_on</span>
          <span class="font-body text-body-md text-light-on-surface"><?php echo $lang['contact_location_value']; ?></span>
        </div>
      </div>
    </div>

    <div class="lg:col-span-7 rounded-lg bg-light-primary-container text-light-on-primary-container p-8 flex flex-col justify-between gap-8 reveal reveal-delay-1 card-lift">
      <div class="flex flex-col gap-3">
        <span class="inline-flex items-center gap-2 text-accent">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">public</span>
          <span class="font-label text-label-sm uppercase"><?php echo $lang['contact_coverage_badge']; ?></span>
        </span>
        <h3 class="font-headline text-headline-md text-light-on-primary"><?php echo $lang['contact_coverage_heading']; ?></h3>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-md bg-light-primary p-5 flex flex-col gap-1">
          <span class="font-headline text-headline-md text-accent tabular-nums"><?php echo $lang['contact_stat_1_value']; ?></span>
          <span class="font-body text-body-md text-light-on-primary"><?php echo $lang['contact_stat_1_label']; ?></span>
        </div>
        <div class="rounded-md bg-light-primary p-5 flex flex-col gap-1">
          <span class="font-headline text-headline-md text-accent tabular-nums"><?php echo $lang['contact_stat_2_value']; ?></span>
          <span class="font-body text-body-md text-light-on-primary"><?php echo $lang['contact_stat_2_label']; ?></span>
        </div>
        <div class="rounded-md bg-light-primary p-5 flex flex-col gap-1">
          <span class="font-headline text-headline-md text-accent tabular-nums"><?php echo $lang['contact_stat_3_value']; ?></span>
          <span class="font-body text-body-md text-light-on-primary"><?php echo $lang['contact_stat_3_label']; ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
