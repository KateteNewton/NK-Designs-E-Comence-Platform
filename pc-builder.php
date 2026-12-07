<?php
declare(strict_types=1);

$pageTitle = 'Custom PC Builder — NK Designs';
$activePage = 'pc-builder';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/page_helpers.php';
?>
<main class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-lg flex flex-col gap-section">
  <?php
  nk_render_phase_notice(
      'Custom PC Builder',
      'This route is scaffolded in Phase 3. Full PC model selection, image-based skin previews, combined ZMW price calculation, Cart integration, and Quotation export will be built in Phase 7.',
      'Phase 3 Scaffold • Live in Phase 7',
      [
          ['label' => 'Try Quick Skin Preview on Home', 'href' => nk_url('index.php#custom-pc-builder'), 'primary' => true],
          ['label' => 'Request a Quote', 'href' => nk_url('quotation.php'), 'primary' => false],
      ]
  );
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
