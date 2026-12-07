<?php
/**
 * Reusable Primary Sticky Navigation Bar, Mobile Drawer & Category Chip Strip
 */

declare(strict_types=1);

$activePage = $activePage ?? 'home';
$searchQuery = nk_clean_string($_GET['q'] ?? '', 100);
$cartCount = nk_cart_count();

$navItems = [
    ['id' => 'home', 'label' => 'Home', 'href' => nk_url('index.php')],
    ['id' => 'shop', 'label' => 'Shop', 'href' => nk_url('shop.php')],
    ['id' => 'pc-builder', 'label' => 'Custom PC Builder', 'href' => nk_url('pc-builder.php')],
    ['id' => 'services', 'label' => 'IT Services', 'href' => nk_url('services.php')],
    ['id' => 'quotation', 'label' => 'Request a Quote', 'href' => nk_url('quotation.php')],
    ['id' => 'contact', 'label' => 'Contact', 'href' => nk_url('contact.php')],
];

$whatsappHeaderUrl = nk_whatsapp_url('Hello NK Designs, I would like assistance with a product or IT service.');
?>
    <!-- 1. Main Navigation Bar -->
    <header class="sticky top-0 z-40 bg-surface border-b border-outline-variant">
      <div
        class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-md flex items-center justify-between gap-gutter-md"
      >
        <!-- Left: Logo + Mobile Menu Trigger -->
        <div class="flex items-center gap-gutter-sm shrink-0">
          <button
            type="button"
            id="mobile-menu-toggle"
            aria-label="Toggle navigation menu"
            aria-expanded="false"
            aria-controls="mobile-nav-drawer"
            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-surface-container-low text-on-surface border border-outline-variant hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
          >
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
          </button>

          <a
            href="<?= e(nk_url('index.php')) ?>"
            class="flex items-center gap-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded"
          >
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true" class="shrink-0">
              <rect width="36" height="36" rx="8" fill="#071A3D"></rect>
              <path d="M9 25V11H13L19.5 20.5V11H23V25H19L12.5 15.5V25H9Z" fill="#FFFFFF"></path>
              <path d="M24.5 11H28L25 18L28.5 25H24.5L21.5 18L24.5 11Z" fill="#35D6FF"></path>
            </svg>
            <div class="flex flex-col">
              <span class="font-display text-title-lg text-deep-navy leading-none"><?= e(APP_NAME) ?></span>
              <span class="font-body text-body-sm text-on-surface-variant hidden sm:inline"><?= e(APP_TAGLINE) ?></span>
            </div>
          </a>
        </div>

        <!-- Center: Primary Navigation Links -->
        <nav aria-label="Primary Navigation" class="hidden xl:flex items-center gap-gutter-lg">
          <?php foreach ($navItems as $item): ?>
            <?php $isActive = ($activePage === $item['id']); ?>
            <a
              href="<?= e($item['href']) ?>"
              class="font-label text-label-lg pb-gutter-xs transition-colors duration-state-change <?= $isActive ? 'text-primary border-b-2 border-primary' : 'text-on-surface hover:text-primary' ?>"
              <?= $isActive ? 'aria-current="page"' : '' ?>
            >
              <?= e($item['label']) ?>
            </a>
          <?php endforeach; ?>
        </nav>

        <!-- Right: Search Bar + WhatsApp + Cart -->
        <div class="flex items-center gap-gutter-sm flex-1 xl:flex-initial justify-end max-w-xl">
          <form
            action="<?= e(nk_url('shop.php')) ?>"
            method="get"
            role="search"
            class="hidden md:flex items-center flex-1 min-w-[240px] max-w-sm bg-surface-container-low border border-outline-variant rounded px-gutter-sm py-gutter-xs focus-within:border-primary focus-within:ring-1 focus-within:ring-primary"
          >
            <input
              id="header-search-input"
              name="q"
              type="search"
              value="<?= e($searchQuery) ?>"
              aria-label="Search products, PCs, or accessories"
              placeholder="Search PCs, RAM, earphones, skins..."
              class="w-full bg-transparent border-0 p-gutter-xs font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:ring-0"
            />
            <button
              type="submit"
              aria-label="Submit search"
              class="inline-flex items-center justify-center p-gutter-xs text-primary hover:text-deep-navy rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">search</span>
            </button>
          </form>

          <a
            href="<?= e($whatsappHeaderUrl) ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-sm bg-success-container text-on-success-container rounded font-label text-label-md hover:bg-success hover:text-on-success transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-success shrink-0"
            aria-label="Chat with NK Designs on WhatsApp"
          >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
            <span class="hidden sm:inline">WhatsApp</span>
          </a>

          <a
            href="<?= e(nk_url('cart.php')) ?>"
            id="cart-button"
            aria-label="Open shopping cart with <?= e((string) $cartCount) ?> items"
            class="relative inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-sm bg-surface-container-low border border-outline-variant rounded text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary shrink-0"
          >
            <span class="material-symbols-outlined text-title-lg text-primary" aria-hidden="true">shopping_cart</span>
            <span class="font-label text-label-md hidden sm:inline">Cart</span>
            <span
              id="cart-count"
              class="inline-flex items-center justify-center min-w-[20px] h-5 px-gutter-xs rounded-full bg-primary text-on-primary font-label text-label-sm tabular-nums"
            ><?= e((string) $cartCount) ?></span>
          </a>
        </div>
      </div>

      <!-- Mobile Navigation Drawer -->
      <div
        id="mobile-nav-drawer"
        class="hidden lg:hidden border-t border-outline-variant bg-surface px-gutter-md py-gutter-md"
      >
        <form
          action="<?= e(nk_url('shop.php')) ?>"
          method="get"
          role="search"
          class="flex items-center bg-surface-container-low border border-outline-variant rounded px-gutter-sm py-gutter-xs mb-gutter-md md:hidden"
        >
          <input
            name="q"
            type="search"
            value="<?= e($searchQuery) ?>"
            aria-label="Search products"
            placeholder="Search PCs, RAM, earphones..."
            class="w-full bg-transparent border-0 p-gutter-xs font-body text-body-md text-on-surface focus:ring-0"
          />
          <button type="submit" aria-label="Search" class="p-gutter-xs text-primary">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">search</span>
          </button>
        </form>
        <nav aria-label="Mobile Navigation" class="grid grid-cols-2 gap-gutter-sm">
          <?php foreach ($navItems as $item): ?>
            <?php $isActive = ($activePage === $item['id']); ?>
            <a
              href="<?= e($item['href']) ?>"
              class="px-gutter-sm py-gutter-xs rounded font-label text-label-md <?= $isActive ? 'bg-primary-container text-primary' : 'text-on-surface hover:bg-surface-container-low' ?>"
            >
              <?= e($item['label']) ?>
            </a>
          <?php endforeach; ?>
        </nav>
      </div>

      <!-- 2. Secondary Product Category Navigation -->
      <div class="border-t border-outline-variant bg-surface">
        <div
          class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-sm flex items-center gap-gutter-sm overflow-x-auto"
        >
          <a
            href="<?= e(nk_url('shop.php')) ?>"
            class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs bg-primary text-on-primary rounded-full font-label text-label-md shrink-0 transition-colors duration-state-change hover:bg-deep-navy focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
          >
            <span>All Categories</span>
          </a>

          <a
            href="<?= e(nk_url('shop.php?category=desktop-pcs')) ?>"
            class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs bg-surface-container-low text-on-surface rounded-full font-label text-label-md border border-outline-variant shrink-0 transition-colors duration-state-change hover:border-primary hover:text-primary"
          >
            <span>Desktop PCs</span>
            <span class="material-symbols-outlined text-title-sm text-primary" aria-hidden="true">expand_more</span>
          </a>

          <a
            href="<?= e(nk_url('shop.php?category=ram-memory')) ?>"
            class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs bg-surface-container-low text-on-surface rounded-full font-label text-label-md border border-outline-variant shrink-0 transition-colors duration-state-change hover:border-primary hover:text-primary"
          >
            <span>RAM &amp; Memory</span>
            <span class="material-symbols-outlined text-title-sm text-primary" aria-hidden="true">expand_more</span>
          </a>

          <a
            href="<?= e(nk_url('shop.php?category=accessories')) ?>"
            class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs bg-surface-container-low text-on-surface rounded-full font-label text-label-md border border-outline-variant shrink-0 transition-colors duration-state-change hover:border-primary hover:text-primary"
          >
            <span>Computer Accessories</span>
            <span class="material-symbols-outlined text-title-sm text-primary" aria-hidden="true">expand_more</span>
          </a>

          <a
            href="<?= e(nk_url('shop.php?category=audio')) ?>"
            class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs bg-surface-container-low text-on-surface rounded-full font-label text-label-md border border-outline-variant shrink-0 transition-colors duration-state-change hover:border-primary hover:text-primary"
          >
            <span>Audio &amp; Earphones</span>
            <span class="material-symbols-outlined text-title-sm text-primary" aria-hidden="true">expand_more</span>
          </a>

          <a
            href="<?= e(nk_url('pc-builder.php')) ?>"
            class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs bg-surface-container-low text-on-surface rounded-full font-label text-label-md border border-outline-variant shrink-0 transition-colors duration-state-change hover:border-primary hover:text-primary"
          >
            <span>PC Skins &amp; Customisation</span>
            <span class="material-symbols-outlined text-title-sm text-primary" aria-hidden="true">expand_more</span>
          </a>

          <a
            href="<?= e(nk_url('services.php')) ?>"
            class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs bg-surface-container-low text-on-surface rounded-full font-label text-label-md border border-outline-variant shrink-0 transition-colors duration-state-change hover:border-primary hover:text-primary"
          >
            <span>Software &amp; IT Services</span>
            <span class="material-symbols-outlined text-title-sm text-primary" aria-hidden="true">expand_more</span>
          </a>
        </div>
      </div>
    </header>
