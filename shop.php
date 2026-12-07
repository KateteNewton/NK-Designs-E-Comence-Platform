<?php
declare(strict_types=1);

$pageTitle = 'Shop Hardware & Accessories — NK Designs';
$activePage = 'shop';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/page_helpers.php';

$category = nk_clean_string($_GET['category'] ?? '', 80);
$query = nk_clean_string($_GET['q'] ?? '', 100);
$filterNote = '';
if ($category !== '' || $query !== '') {
    $parts = [];
    if ($category !== '') {
        $parts[] = 'Category: ' . $category;
    }
    if ($query !== '') {
        $parts[] = 'Search: "' . $query . '"';
    }
    $filterNote = 'Active filter — ' . implode(' • ', $parts) . '. ';
}
?>
<main class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-lg flex flex-col gap-section">
  <?php
  nk_render_phase_notice(
      'Hardware Catalogue',
      $filterNote . 'This route is scaffolded in Phase 3. Dynamic MySQLi product listing, category filtering, sorting, and price filters will be connected in Phase 4 & Phase 5.',
      'Phase 3 Scaffold • Live in Phase 5',
      [
          ['label' => 'Back to Storefront', 'href' => nk_url('index.php'), 'primary' => true],
          ['label' => 'Launch Custom PC Builder', 'href' => nk_url('pc-builder.php'), 'primary' => false],
      ]
  );
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
