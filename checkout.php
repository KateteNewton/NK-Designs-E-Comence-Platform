<?php
declare(strict_types=1);

$pageTitle = 'Guest Checkout — NK Designs';
$activePage = 'checkout';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/page_helpers.php';
?>
<main class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-lg flex flex-col gap-section">
  <?php
  nk_render_phase_notice(
      'Guest Checkout & Lenco Payments',
      'This route is scaffolded in Phase 3. Guest checkout order creation (Phase 6) and server-verified Lenco online payments in ZMW (Phase 9) will be implemented in their respective phases.',
      'Phase 3 Scaffold • Live in Phase 6 & 9',
      [
          ['label' => 'View Cart', 'href' => nk_url('cart.php'), 'primary' => true],
          ['label' => 'Back to Home', 'href' => nk_url('index.php'), 'primary' => false],
      ]
  );
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
