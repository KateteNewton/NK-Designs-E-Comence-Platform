<?php
declare(strict_types=1);

$pageTitle = 'Product Details — NK Designs';
$activePage = 'shop';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/page_helpers.php';

$slug = nk_clean_string($_GET['slug'] ?? '', 120);
$detailNote = $slug !== '' ? 'Requested product: ' . $slug . '. ' : '';
?>
<main class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-lg flex flex-col gap-section">
  <?php
  nk_render_phase_notice(
      'Product Details',
      $detailNote . 'This route is scaffolded in Phase 3. Product gallery, specifications, quantity selector, Add to Cart, and Buy Now will be connected in Phase 5 & Phase 6.',
      'Phase 3 Scaffold • Live in Phase 5',
      [
          ['label' => 'Browse Shop', 'href' => nk_url('shop.php'), 'primary' => true],
          ['label' => 'Home', 'href' => nk_url('index.php'), 'primary' => false],
      ]
  );
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
