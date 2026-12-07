<?php
/**
 * Admin Portal Dashboard (Phase 3 System Readiness Stub)
 * Full authentication & business management are built in Phase 4 and Phase 11.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$dbStatus = nk_db_status();
$pageTitle = 'Admin Dashboard — NK Designs';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($pageTitle) ?></title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Manrope:wght@600;700;800&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
  </head>
  <body class="bg-[#F4F7FC] text-[#17243A] font-['Inter',sans-serif] min-h-screen antialiased">
    <header class="bg-[#071A3D] text-white border-b border-[#124AE8]/40">
      <div class="max-w-[1280px] mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <span class="px-2.5 py-1 rounded bg-[#124AE8] text-xs font-semibold">ADMIN</span>
          <span class="font-['Manrope',sans-serif] font-bold text-lg"><?= e(APP_NAME) ?> Management Console</span>
        </div>
        <div class="flex items-center gap-4 text-sm">
          <a href="<?= e(nk_url('api/health.php')) ?>" class="text-[#35D6FF] hover:underline">Health JSON</a>
          <a href="<?= e(nk_url('index.php')) ?>" class="px-3 py-1.5 rounded bg-white text-[#071A3D] font-semibold hover:bg-[#35D6FF]">View Storefront</a>
        </div>
      </div>
    </header>

    <main class="max-w-[1280px] mx-auto px-6 py-8 flex flex-col gap-6">
      <section class="bg-white border border-[#DCE3F0] rounded-xl p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#DCE3F0] pb-4 mb-6">
          <div>
            <h1 class="font-['Manrope',sans-serif] font-bold text-2xl text-[#17243A]">Phase 3 Environment &amp; Database Diagnostics</h1>
            <p class="text-sm text-[#68758A] mt-1">Admin authentication and management tools will be implemented in Phase 4 &amp; Phase 11.</p>
          </div>
          <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $dbStatus['connected'] ? 'bg-[#E6F4ED] text-[#0E5A37]' : 'bg-[#FFDAD6] text-[#93000A]' ?>">
            <?= $dbStatus['connected'] ? 'MySQL Connected' : 'MySQL Not Connected' ?>
          </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="p-4 rounded-lg bg-[#F4F7FC] border border-[#DCE3F0]">
            <p class="text-xs font-semibold text-[#68758A] uppercase">PHP Version</p>
            <p class="text-lg font-bold mt-1"><?= e(PHP_VERSION) ?></p>
          </div>
          <div class="p-4 rounded-lg bg-[#F4F7FC] border border-[#DCE3F0]">
            <p class="text-xs font-semibold text-[#68758A] uppercase">MySQLi Extension</p>
            <p class="text-lg font-bold mt-1"><?= extension_loaded('mysqli') ? 'Enabled' : 'Missing' ?></p>
          </div>
          <div class="p-4 rounded-lg bg-[#F4F7FC] border border-[#DCE3F0]">
            <p class="text-xs font-semibold text-[#68758A] uppercase">Database Name</p>
            <p class="text-lg font-bold mt-1"><?= e($dbStatus['database']) ?></p>
          </div>
          <div class="p-4 rounded-lg bg-[#F4F7FC] border border-[#DCE3F0]">
            <p class="text-xs font-semibold text-[#68758A] uppercase">Session &amp; CSRF</p>
            <p class="text-lg font-bold mt-1"><?= session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive' ?></p>
          </div>
        </div>

        <?php if (!$dbStatus['connected']): ?>
          <div class="mt-4 p-4 rounded-lg bg-[#FFDAD6] text-[#93000A] text-sm">
            <strong>Database Connection Note:</strong> <?= e((string) $dbStatus['error']) ?>
            — Start MySQL in XAMPP Control Panel and import <code>database/nk_designs.sql</code> via phpMyAdmin.
          </div>
        <?php endif; ?>
      </section>

      <section class="bg-white border border-[#DCE3F0] rounded-xl p-6">
        <h2 class="font-['Manrope',sans-serif] font-bold text-lg mb-4">Admin Module Directories (Phase 11)</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
          <a href="<?= e(nk_url('admin/products/index.php')) ?>" class="p-4 rounded-lg bg-[#F4F7FC] border border-[#DCE3F0] hover:border-[#124AE8]">Products Management →</a>
          <a href="<?= e(nk_url('admin/categories/index.php')) ?>" class="p-4 rounded-lg bg-[#F4F7FC] border border-[#DCE3F0] hover:border-[#124AE8]">Categories Management →</a>
          <a href="<?= e(nk_url('admin/inventory/index.php')) ?>" class="p-4 rounded-lg bg-[#F4F7FC] border border-[#DCE3F0] hover:border-[#124AE8]">Inventory Management →</a>
          <a href="<?= e(nk_url('admin/orders/index.php')) ?>" class="p-4 rounded-lg bg-[#F4F7FC] border border-[#DCE3F0] hover:border-[#124AE8]">Orders &amp; Payments →</a>
          <a href="<?= e(nk_url('admin/quotations/index.php')) ?>" class="p-4 rounded-lg bg-[#F4F7FC] border border-[#DCE3F0] hover:border-[#124AE8]">Quotations Management →</a>
          <a href="<?= e(nk_url('admin/settings/index.php')) ?>" class="p-4 rounded-lg bg-[#F4F7FC] border border-[#DCE3F0] hover:border-[#124AE8]">Site &amp; Business Settings →</a>
        </div>
      </section>
    </main>
  </body>
</html>
