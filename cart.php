<?php
declare(strict_types=1);

$pageTitle = 'Shopping Cart — NK Designs';
$activePage = 'cart';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/page_helpers.php';
?>
<main class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-lg flex flex-col gap-section">
  <?php
  nk_render_phase_notice(
      'Shopping Cart',
      'This route is scaffolded in Phase 3 with secure PHP session support ready. Session-based cart items, quantity updates, and ZMW totals will be implemented in Phase 6.',
      'Phase 3 Scaffold • Live in Phase 6',
      [
          ['label' => 'Continue Shopping', 'href' => nk_url('shop.php'), 'primary' => true],
          ['label' => 'Guest Checkout', 'href' => nk_url('checkout.php'), 'primary' => false],
      ]
  );
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
