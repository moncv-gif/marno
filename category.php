<?php
require_once 'includes/language.php';
include 'data/products_es.php';
include 'includes/header.php';

$category_slug = isset($_GET['cat']) ? $_GET['cat'] : '';
$category_name = isset($categories[$category_slug]) ? $categories[$category_slug] : $lang['cat_not_found'];

$filtered_products = [];
if (isset($categories[$category_slug])) {
    foreach ($products as $product) {
        if ($product['category'] === $category_slug) {
            $filtered_products[] = $product;
        }
    }
}
?>

<section class="bg-dark-surface text-dark-on-surface py-section lg:py-section-lg relative overflow-hidden">
  <div class="absolute inset-0 opacity-20">
    <img src="assets/img/hero_textil.jpg" alt="" class="w-full h-full object-cover">
  </div>
  <div class="relative max-w-7xl mx-auto px-6 lg:px-12">
    <a href="index.php#catalogo" class="inline-flex items-center gap-2 font-body text-label-lg text-dark-on-surface-variant hover:text-dark-on-surface mb-5 hero-animate">
      <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_back</span>
      <?php echo $lang['back_home']; ?>
    </a>
    <span class="block">
      <span class="inline-flex items-center rounded-full bg-dark-surface-container-high border border-dark-outline-variant text-dark-primary px-4 py-1.5 mb-5 hero-animate hero-animate-delay-1">
        <span class="font-label text-label-sm">Catálogo</span>
      </span>
    </span>
    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-dark-on-surface max-w-3xl text-balance hero-animate hero-animate-delay-2"><?php echo htmlspecialchars($category_name); ?></h1>
    <p class="mt-5 font-body text-body-lg text-dark-on-surface-variant max-w-2xl hero-animate hero-animate-delay-3">Explora nuestra selección de materiales textiles para esta línea.</p>
  </div>
</section>

<section class="bg-light-surface py-section lg:py-section-lg">
  <div class="max-w-7xl mx-auto px-6 lg:px-12">
    <?php if (empty($filtered_products)): ?>
      <div class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-10 text-center max-w-xl mx-auto">
        <span class="material-symbols-outlined text-headline-lg text-light-outline mb-3" aria-hidden="true">inventory_2</span>
        <p class="font-body text-body-lg text-light-on-surface-variant mb-6"><?php echo $lang['no_products']; ?></p>
        <a href="index.php" class="inline-flex items-center gap-3 rounded-full bg-light-primary text-light-on-primary pl-6 pr-2 py-2 transition-colors duration-150 hover:bg-light-primary-container">
          <span class="font-body text-label-lg"><?php echo $lang['back_home']; ?></span>
          <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-accent text-on-accent">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_outward</span>
          </span>
        </a>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($filtered_products as $product): ?>
          <article class="rounded-lg overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant flex flex-col h-full reveal card-lift img-zoom">
            <div class="h-64 overflow-hidden bg-light-surface-container">
              <img src="<?php echo htmlspecialchars($product['image']); ?>" class="w-full h-full object-cover" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="p-6 flex flex-col gap-2 flex-1">
              <h2 class="font-headline text-title-lg text-light-on-surface"><?php echo htmlspecialchars($product['name']); ?></h2>
              <p class="font-body text-body-md text-light-primary font-semibold"><?php echo $lang['currency']; ?><?php echo number_format($product['price'], 2); ?> <span class="text-light-on-surface-variant font-normal">/ mt.</span></p>
              <p class="font-body text-body-md text-light-on-surface-variant flex-1"><?php echo htmlspecialchars($product['description']); ?></p>
              <a href="product.php?id=<?php echo $product['id']; ?>" class="inline-flex items-center justify-between w-full rounded-full bg-light-primary text-light-on-primary pl-5 pr-1.5 py-1.5 transition-colors duration-150 hover:bg-light-primary-container mt-3">
                <span class="font-body text-label-lg"><?php echo $lang['view_details']; ?></span>
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-accent text-on-accent">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_outward</span>
                </span>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
