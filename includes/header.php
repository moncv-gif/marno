<?php
$current_page = basename($_SERVER['PHP_SELF']);
$cat = isset($_GET['cat']) ? $_GET['cat'] : '';
function nav_active($cond) { return $cond ? 'text-dark-on-surface' : 'text-dark-on-surface-variant hover:text-dark-on-surface'; }
?>
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($lang['title']); ?></title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  theme: {
    extend: {
      colors: {
        'accent': '#C2A661',
        'on-accent': '#1B1C1A',
        'success': '#2E6F40',
        'on-success': '#FFFFFF',
        'warning': '#B87D14',
        'on-warning': '#222222',
        'light-primary': '#1A2C15',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#2F4229',
        'light-on-primary-container': '#D2E9C6',
        'light-secondary': '#586154',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#DAE2D2',
        'light-on-secondary-container': '#2B3327',
        'light-tertiary': '#41493D',
        'light-on-tertiary': '#FFFFFF',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-background': '#FBF9F5',
        'light-on-background': '#1B1C1A',
        'light-surface': '#FBF9F5',
        'light-surface-dim': '#DBDAD6',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F5F3EF',
        'light-surface-container': '#EFEEE9',
        'light-surface-container-high': '#E9E8E4',
        'light-surface-container-highest': '#E4E2DE',
        'light-on-surface': '#1B1C1A',
        'light-surface-variant': '#E0E4D9',
        'light-on-surface-variant': '#444840',
        'light-outline': '#747870',
        'light-outline-variant': '#C4C8BE',
        'dark-primary': '#B6CDAB',
        'dark-on-primary': '#23351D',
        'dark-primary-container': '#2F4229',
        'dark-on-primary-container': '#D2E9C6',
        'dark-secondary': '#C1C9B9',
        'dark-on-secondary': '#2B3327',
        'dark-secondary-container': '#434B3F',
        'dark-on-secondary-container': '#DDE5D4',
        'dark-tertiary': '#9BB291',
        'dark-on-tertiary': '#161E13',
        'dark-error': '#FFB4AB',
        'dark-on-error': '#690005',
        'dark-background': '#131411',
        'dark-on-background': '#E4E2DE',
        'dark-surface': '#131411',
        'dark-surface-dim': '#0D0F0C',
        'dark-surface-container-lowest': '#0D0F0C',
        'dark-surface-container-low': '#1B1C1A',
        'dark-surface-container': '#1F201D',
        'dark-surface-container-high': '#292A28',
        'dark-surface-container-highest': '#343532',
        'dark-on-surface': '#E4E2DE',
        'dark-surface-variant': '#444840',
        'dark-on-surface-variant': '#C4C8BE',
        'dark-outline': '#8E9289',
        'dark-outline-variant': '#444840',
      },
      borderRadius: { 'sm': '6px', 'DEFAULT': '12px', 'md': '16px', 'lg': '20px', 'xl': '24px', 'full': '9999px' },
      spacing: { 'gutter-xs': '4px', 'gutter-sm': '8px', 'gutter-md': '16px', 'gutter-lg': '24px', 'gutter-xl': '32px', 'section': '64px', 'section-lg': '88px', 'page-margin': '24px' },
      fontFamily: {
        'display': ['"Red Hat Text"', 'sans-serif'],
        'headline': ['"Red Hat Text"', 'sans-serif'],
        'title': ['"Instrument Sans"', 'sans-serif'],
        'body': ['"Instrument Sans"', 'sans-serif'],
        'label': ['"Instrument Sans"', 'sans-serif'],
      },
      fontSize: {
        'display-lg': ['56px', { lineHeight: '64px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg': ['40px', { lineHeight: '48px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '0px', fontWeight: '600' }],
        'headline-md': ['28px', { lineHeight: '36px', letterSpacing: '0px', fontWeight: '600' }],
        'title-lg': ['22px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['18px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '21px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .material-symbols-outlined { display:inline-block;width:1em;height:1em;line-height:1 !important;box-sizing:content-box;overflow:hidden;white-space:nowrap;direction:ltr;vertical-align:middle; }
    [hidden]{ display:none !important; }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <header class="bg-dark-surface text-dark-on-surface border-b border-dark-outline-variant/40 sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="flex items-center justify-between py-4">
          <a href="index.php" class="flex items-center gap-3">
            <img src="assets/img/TextilMarno.png" alt="Logo Textil Marno" class="h-14 w-14 rounded-full object-cover border border-dark-outline-variant bg-light-primary-container">
            <span class="font-headline text-title-lg text-dark-on-surface"><?php echo htmlspecialchars($lang['brand_name']); ?>.</span>
          </a>

          <nav aria-label="Navegación principal" class="hidden lg:flex items-center gap-8">
            <a href="index.php" class="font-body text-label-lg transition-colors duration-150 <?php echo nav_active($current_page === 'index.php'); ?>"><?php echo $lang['menu_home']; ?></a>
            <a href="about.php" class="font-body text-label-lg transition-colors duration-150 <?php echo nav_active($current_page === 'about.php'); ?>"><?php echo $lang['menu_about']; ?></a>
            <a href="category.php?cat=telas-industriales" class="font-body text-label-lg transition-colors duration-150 <?php echo nav_active($cat === 'telas-industriales'); ?>">Industriales</a>
            <a href="category.php?cat=sustentables" class="font-body text-label-lg transition-colors duration-150 <?php echo nav_active($cat === 'sustentables'); ?>">Sustentables</a>
            <a href="category.php?cat=textiles-hogar" class="font-body text-label-lg transition-colors duration-150 <?php echo nav_active($cat === 'textiles-hogar'); ?>">Hogar</a>
          </nav>

          <div class="flex items-center gap-3">
            <a href="category.php?cat=telas-industriales" class="hidden sm:inline-flex items-center gap-2.5 rounded-full bg-light-primary-container text-light-on-primary-container pl-5 pr-1.5 py-1.5 transition-colors duration-150 hover:bg-light-primary">
              <span class="font-body text-label-lg">Ver Catálogo</span>
              <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-accent text-on-accent">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_outward</span>
              </span>
            </a>
            <button id="mobile-menu-btn" class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-full border border-dark-outline-variant text-dark-on-surface" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobile-menu">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
            </button>
          </div>
        </div>

        <div id="mobile-menu" class="hidden lg:hidden pb-5 border-t border-dark-outline-variant/40">
          <nav class="flex flex-col gap-3 pt-4" aria-label="Navegación móvil">
            <a href="index.php" class="font-body text-label-lg <?php echo nav_active($current_page === 'index.php'); ?>"><?php echo $lang['menu_home']; ?></a>
            <a href="about.php" class="font-body text-label-lg <?php echo nav_active($current_page === 'about.php'); ?>"><?php echo $lang['menu_about']; ?></a>
            <a href="category.php?cat=telas-industriales" class="font-body text-label-lg <?php echo nav_active($cat === 'telas-industriales'); ?>">Telas Industriales</a>
            <a href="category.php?cat=sustentables" class="font-body text-label-lg <?php echo nav_active($cat === 'sustentables'); ?>">Línea Sustentable</a>
            <a href="category.php?cat=textiles-hogar" class="font-body text-label-lg <?php echo nav_active($cat === 'textiles-hogar'); ?>">Textiles Hogar</a>
          </nav>
        </div>
      </div>
    </header>

    <main class="flex-1">
