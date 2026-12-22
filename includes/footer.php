    </main>

    <!-- FOOTER -->
    <footer class="bg-dark-surface text-dark-on-surface border-t border-dark-outline-variant">
      <div class="max-w-7xl mx-auto px-6 lg:px-12 py-16 flex flex-col gap-12">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-10 border-b border-dark-outline-variant">
          <div class="flex flex-col gap-2 max-w-md">
            <span class="font-headline text-headline-md text-dark-on-surface"><?php echo $lang['footer_cta_heading']; ?></span>
            <p class="font-body text-body-md text-dark-on-surface-variant"><?php echo $lang['footer_cta_text']; ?></p>
          </div>
          <a href="https://wa.me/521029384756" target="_blank" rel="noopener" class="inline-flex w-fit items-center gap-3 rounded-full bg-light-primary-container text-light-on-primary-container pl-6 pr-2 py-2 transition-colors duration-150 hover:bg-light-primary">
            <span class="font-body text-label-lg"><?php echo $lang['footer_cta_button']; ?></span>
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-accent text-on-accent">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_outward</span>
            </span>
          </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
          <div class="flex flex-col gap-3">
            <div class="flex items-center gap-3">
              <img src="assets/img/TextilMarno.png" alt="Logo Textil Marno" class="h-14 w-14 rounded-full object-cover border border-dark-outline-variant">
              <span class="font-body text-title-md text-dark-on-surface"><?php echo htmlspecialchars($lang['brand_name']); ?>.</span>
            </div>
            <p class="font-body text-body-md text-dark-on-surface-variant"><?php echo $lang['footer_about_text']; ?></p>
          </div>
          <div class="flex flex-col gap-2">
            <span class="font-body text-label-lg text-dark-on-surface"><?php echo $lang['footer_col_company']; ?></span>
            <a href="index.php" class="font-body text-body-md text-dark-on-surface-variant hover:text-dark-on-surface">Inicio</a>
            <a href="about.php" class="font-body text-body-md text-dark-on-surface-variant hover:text-dark-on-surface">Nosotros</a>
            <a href="index.php#proceso" class="font-body text-body-md text-dark-on-surface-variant hover:text-dark-on-surface">Proceso</a>
          </div>
          <div class="flex flex-col gap-2">
            <span class="font-body text-label-lg text-dark-on-surface"><?php echo $lang['footer_col_catalog']; ?></span>
            <a href="category.php?cat=telas-industriales" class="font-body text-body-md text-dark-on-surface-variant hover:text-dark-on-surface">Telas Industriales</a>
            <a href="category.php?cat=sustentables" class="font-body text-body-md text-dark-on-surface-variant hover:text-dark-on-surface">Línea Sustentable</a>
            <a href="category.php?cat=textiles-hogar" class="font-body text-body-md text-dark-on-surface-variant hover:text-dark-on-surface">Textiles Hogar</a>
          </div>
          <div class="flex flex-col gap-2">
            <span class="font-body text-label-lg text-dark-on-surface"><?php echo $lang['footer_col_contact']; ?></span>
            <span class="font-body text-body-md text-dark-on-surface-variant"><?php echo $lang['contact_location_value']; ?></span>
            <a href="https://wa.me/521029384756" target="_blank" rel="noopener" class="font-body text-body-md text-dark-on-surface-variant hover:text-dark-on-surface">WhatsApp: +52 1 029 384 756</a>
          </div>
        </div>

        <div class="pt-6 border-t border-dark-outline-variant flex flex-col sm:flex-row items-center justify-between gap-4">
          <span class="font-body text-body-md text-dark-on-surface-variant">© <?php echo date('Y'); ?> <?php echo $lang['footer_rights']; ?></span>
        </div>
      </div>
    </footer>

  </div>

  <script>
    (function () {
      var btn = document.getElementById('mobile-menu-btn');
      var menu = document.getElementById('mobile-menu');
      if (btn && menu) {
        btn.addEventListener('click', function () {
          var isHidden = menu.classList.toggle('hidden');
          btn.setAttribute('aria-expanded', String(!isHidden));
          var icon = btn.querySelector('.material-symbols-outlined');
          if (icon) icon.textContent = isHidden ? 'menu' : 'close';
        });
      }

      var reveals = document.querySelectorAll('.reveal');
      if (!reveals.length) return;
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        reveals.forEach(function (el) { el.classList.add('is-visible'); });
        return;
      }
      if (!('IntersectionObserver' in window)) {
        reveals.forEach(function (el) { el.classList.add('is-visible'); });
        return;
      }
      var observer = new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
      reveals.forEach(function (el) { observer.observe(el); });
    })();
  </script>
</body>
</html>
