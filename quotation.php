<?php
declare(strict_types=1);

$pageTitle = 'Request a PDF Quotation — NK Designs';
$activePage = 'quotation';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/page_helpers.php';
?>
<main class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-lg flex flex-col gap-section">
  <?php
  nk_render_phase_notice(
      'Quotation Generator & PDF Export',
      'This route is scaffolded in Phase 3. Itemised hardware and custom PC quotation generation with Dompdf PDF download will be implemented in Phase 10.',
      'Phase 3 Scaffold • Live in Phase 10',
      [
          ['label' => 'Explore Products', 'href' => nk_url('shop.php'), 'primary' => true],
          ['label' => 'Custom PC Builder', 'href' => nk_url('pc-builder.php'), 'primary' => false],
      ]
  );
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
