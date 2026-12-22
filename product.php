<?php
require_once 'includes/language.php';
include 'data/products_es.php';
include 'includes/header.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = isset($products[$product_id]) ? $products[$product_id] : null;

$whatsapp_number = "521029384756";
?>

<section class="bg-light-surface py-section lg:py-section-lg">
  <div class="max-w-7xl mx-auto px-6 lg:px-12">
    <?php if (!$product): ?>
      <div class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-10 text-center max-w-xl mx-auto">
        <span class="material-symbols-outlined text-headline-lg text-light-outline mb-3" aria-hidden="true">search_off</span>
        <p class="font-body text-body-lg text-light-on-surface-variant mb-6"><?php echo $lang['product_not_found']; ?></p>
        <a href="index.php" class="inline-flex items-center gap-3 rounded-full bg-light-primary text-light-on-primary pl-6 pr-2 py-2 transition-colors duration-150 hover:bg-light-primary-container">
          <span class="font-body text-label-lg"><?php echo $lang['back_home']; ?></span>
          <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-accent text-on-accent">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_outward</span>
          </span>
        </a>
      </div>
    <?php else: ?>
      <nav aria-label="Breadcrumb" class="mb-8">
        <ol class="flex flex-wrap items-center gap-2 font-body text-body-md text-light-on-surface-variant">
          <li><a href="index.php" class="hover:text-light-primary"><?php echo $lang['menu_home']; ?></a></li>
          <li><span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span></li>
          <li><a href="category.php?cat=<?php echo urlencode($product['category']); ?>" class="hover:text-light-primary"><?php echo htmlspecialchars($categories[$product['category']]); ?></a></li>
          <li><span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span></li>
          <li class="text-light-on-surface font-medium"><?php echo htmlspecialchars($product['name']); ?></li>
        </ol>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-6 reveal">
          <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest img-zoom">
            <img src="<?php echo htmlspecialchars($product['image']); ?>" class="w-full h-[420px] lg:h-[560px] object-cover" alt="<?php echo htmlspecialchars($product['name']); ?>">
          </div>
        </div>

        <div class="lg:col-span-6 flex flex-col gap-5 reveal reveal-delay-1">
          <span class="inline-flex w-fit items-center rounded-full bg-light-secondary-container text-light-on-secondary-container px-4 py-1.5">
            <span class="font-label text-label-sm"><?php echo htmlspecialchars($categories[$product['category']]); ?></span>
          </span>
          <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance"><?php echo htmlspecialchars($product['name']); ?></h1>

          <p class="font-headline text-headline-md text-light-primary"><?php echo $lang['currency']; ?><?php echo number_format($product['price'], 2); ?> <span class="font-body text-body-md text-light-on-surface-variant font-normal">/ mt.</span></p>
          <p class="font-body text-body-lg text-light-on-surface-variant text-pretty"><?php echo htmlspecialchars($product['description']); ?></p>

          <div class="pt-2">
            <?php
            $message = $lang['whatsapp_message'] . $product['name'] . " (ID: " . $product['id'] . ")";
            $whatsapp_url = "https://wa.me/" . $whatsapp_number . "?text=" . urlencode($message);
            ?>
            <a href="<?php echo $whatsapp_url; ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-3 rounded-full bg-light-primary text-light-on-primary pl-6 pr-2 py-2 transition-colors duration-150 hover:bg-light-primary-container">
              <span class="font-body text-label-lg"><?php echo $lang['buy_button']; ?></span>
              <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-accent text-on-accent">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_outward</span>
              </span>
            </a>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
