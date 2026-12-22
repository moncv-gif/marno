<?php 
require_once 'includes/language.php'; 
include 'includes/header.php'; 

$wa_number = '521029384756';
$wa_msg = urlencode('Hola Textil Marno, deseo solicitar informes sobre sus productos.');
?>

<section class="bg-dark-surface text-dark-on-surface py-section lg:py-section-lg relative overflow-hidden">
  <div class="absolute inset-0 opacity-20">
    <img src="assets/img/hero_textil.jpg" alt="" class="w-full h-full object-cover">
  </div>
  <div class="relative max-w-7xl mx-auto px-6 lg:px-12">
    <span class="inline-flex items-center rounded-full bg-dark-surface-container-high border border-dark-outline-variant text-dark-primary px-4 py-1.5 mb-5 hero-animate">
      <span class="font-label text-label-sm"><?php echo $lang['menu_about']; ?></span>
    </span>
    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-dark-on-surface max-w-3xl text-balance hero-animate hero-animate-delay-1"><?php echo $lang['about_title']; ?></h1>
    <p class="mt-5 font-body text-body-lg text-dark-on-surface-variant max-w-2xl hero-animate hero-animate-delay-2"><?php echo $lang['about_lead']; ?></p>
  </div>
</section>

<section class="bg-light-surface py-section lg:py-section-lg">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
    <div class="lg:col-span-6 flex flex-col gap-6 reveal">
      <p class="font-body text-body-lg text-light-on-surface-variant text-pretty"><?php echo $lang['about_text']; ?></p>

      <div class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-6 flex flex-col gap-4 card-lift">
        <h2 class="font-headline text-title-lg text-light-on-surface"><?php echo $lang['contact_social_label']; ?></h2>
        <div class="flex items-start gap-3">
          <span class="material-symbols-outlined text-light-primary text-title-md mt-0.5" aria-hidden="true">location_on</span>
          <div>
            <p class="font-body text-label-lg text-light-on-surface"><?php echo $lang['contact_location_label']; ?></p>
            <p class="font-body text-body-md text-light-on-surface-variant"><?php echo $lang['contact_location_value']; ?></p>
          </div>
        </div>
        <div class="flex items-start gap-3">
          <span class="material-symbols-outlined text-light-primary text-title-md mt-0.5" aria-hidden="true">chat</span>
          <div>
            <p class="font-body text-label-lg text-light-on-surface">WhatsApp</p>
            <a href="https://wa.me/<?php echo $wa_number; ?>?text=<?php echo $wa_msg; ?>" target="_blank" rel="noopener" class="font-body text-body-md text-light-primary hover:underline">+52 1 029 384 756</a>
          </div>
        </div>
        <div class="pt-2">
          <a href="https://wa.me/<?php echo $wa_number; ?>?text=<?php echo $wa_msg; ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-3 rounded-full bg-light-primary text-light-on-primary pl-6 pr-2 py-2 transition-colors duration-150 hover:bg-light-primary-container">
            <span class="font-body text-label-lg"><?php echo $lang['feature_support_title']; ?></span>
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-accent text-on-accent">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_outward</span>
            </span>
          </a>
        </div>
      </div>
    </div>

    <div class="lg:col-span-6 reveal reveal-delay-1">
      <div class="relative img-zoom overflow-hidden rounded-xl">
        <img src="assets/img/TextilMarno.png" alt="Textil Marno" class="w-full max-h-[520px] object-contain rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-8">
        <div class="absolute bottom-4 left-4 bg-light-surface-container-lowest px-4 py-2 rounded-full shadow-sm border border-light-outline-variant hidden sm:flex items-center gap-2">
          <span class="material-symbols-outlined text-light-primary text-body-lg" aria-hidden="true">check_circle</span>
          <span class="font-body text-label-lg text-light-on-surface">Calidad garantizada</span>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
