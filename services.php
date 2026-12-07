<?php
declare(strict_types=1);

$pageTitle = 'IT Services — NK Designs';
$activePage = 'services';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/page_helpers.php';
?>
<main class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-lg flex flex-col gap-section">
  <?php
  nk_render_phase_notice(
      'IT Services & Software Installation',
      'This route is scaffolded in Phase 3. Database-driven IT service cards (Windows 10/11, Office 2016–2024 & 365, Linux, Genuine Licence Activation) with WhatsApp requests will be wired in Phase 8.',
      'Phase 3 Scaffold • Live in Phase 8',
      [
          ['label' => 'View Sample Services on Home', 'href' => nk_url('index.php#it-services'), 'primary' => true],
          ['label' => 'Contact Us', 'href' => nk_url('contact.php'), 'primary' => false],
      ]
  );
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
