<?php
declare(strict_types=1);

$pageTitle = 'Contact NK Designs — Hardware & IT Support';
$activePage = 'contact';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/page_helpers.php';
?>
<main class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-lg flex flex-col gap-section">
  <?php
  nk_render_phase_notice(
      'Contact NK Designs',
      'Reach NK Designs in ' . nk_setting('business_location', BUSINESS_LOCATION) . ' for computer hardware sales, custom PCs, PDF quotations, and IT installation services via WhatsApp.',
      'Phase 3 Scaffold',
      [
          ['label' => 'Message on WhatsApp', 'href' => nk_whatsapp_url('Hello NK Designs, I would like to get in touch.'), 'primary' => true],
          ['label' => 'Back to Home', 'href' => nk_url('index.php'), 'primary' => false],
      ]
  );
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
