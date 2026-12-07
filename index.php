<?php
/**
 * NK Designs Storefront Homepage
 * Phase 3: Powered by reusable PHP header, navbar, footer, and configuration.
 */

declare(strict_types=1);

$pageTitle = 'NK Designs — Technology. Hardware. Solutions.';
$activePage = 'home';

require_once __DIR__ . '/includes/header.php';
?>
    <main
      id="top"
      class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-lg flex flex-col gap-section"
    >
      <!-- 3. Hero Promotional Carousel -->
      <section aria-label="Featured Promotions" class="relative">
        <div class="relative bg-deep-navy text-on-deep-navy rounded-lg overflow-hidden">
          <div
            class="grid grid-cols-1 lg:grid-cols-12 items-center gap-gutter-lg px-gutter-lg sm:px-14 py-gutter-xl min-h-[340px]"
          >
            <div class="lg:col-span-7 flex flex-col items-start gap-gutter-md z-10">
              <p id="hero-eyebrow" class="font-label text-label-lg text-cyan-accent">
                Desktop PCs • Hardware Upgrades • IT Services
              </p>
              <h1
                id="hero-headline"
                class="font-display text-display-lg-mobile lg:text-display-lg text-on-deep-navy text-balance"
              >
                POWER YOUR DIGITAL WORLD.
              </h1>
              <p
                id="hero-subtitle"
                class="font-body text-body-lg text-on-deep-navy max-w-prose text-pretty opacity-90"
              >
                Shop reliable desktop PCs, memory upgrades, and accessories in
                Zambian Kwacha, customise your PC with image-previewed skins, or
                book IT installations via WhatsApp.
              </p>
              <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <a
                  href="<?= e(nk_url('shop.php')) ?>"
                  class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-cyan-accent hover:text-on-cyan-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-accent"
                >
                  <span>Explore Products</span>
                </a>
                <a
                  href="<?= e(nk_url('pc-builder.php')) ?>"
                  class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm bg-surface text-deep-navy rounded font-label text-label-lg transition-colors duration-state-change hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-accent"
                >
                  <span>Build Custom PC</span>
                </a>
              </div>
              <!-- Carousel Dots -->
              <div class="flex items-center gap-gutter-xs pt-gutter-sm" role="tablist" aria-label="Hero slides">
                <button
                  type="button"
                  data-slide="0"
                  aria-label="Slide 1"
                  aria-selected="true"
                  class="hero-dot w-6 h-2 rounded-full bg-cyan-accent transition-colors duration-state-change"
                ></button>
                <button
                  type="button"
                  data-slide="1"
                  aria-label="Slide 2"
                  aria-selected="false"
                  class="hero-dot w-2 h-2 rounded-full bg-surface-container opacity-50 hover:opacity-100 transition-colors duration-state-change"
                ></button>
                <button
                  type="button"
                  data-slide="2"
                  aria-label="Slide 3"
                  aria-selected="false"
                  class="hero-dot w-2 h-2 rounded-full bg-surface-container opacity-50 hover:opacity-100 transition-colors duration-state-change"
                ></button>
              </div>
            </div>

            <div class="lg:col-span-5 flex items-center justify-center">
              <img
                id="hero-image"
                src="https://lh3.googleusercontent.com/aida/ALJJyrAk_hfR28dE0PqxUAzVMSzs83hN8rQ4OeUjeyFmd7Skth4TYk_jW7r8K8gBlhu4CT5QlGA3Tl4f2c4-8Upox68do-bTiEF7kmJVOiuhr5TTPv30DEuBv0-Y3T6rz8NCaRfsJXusUDIeh0-MxYcj8c3VPxbLq4HLmHiPHRn-tuV7gRal1Cp4JtFNhyRatT3hNJQfRfZJdXGBHiIJ-4WwVz4vtg1B18ZTmXS-BZrBj6e3VamExf68H-ryEg"
                alt="Modern custom desktop PC tower and display setup"
                class="w-full max-h-[280px] object-cover rounded-md"
              />
            </div>
          </div>

          <!-- Left / Right Carousel Arrows -->
          <button
            type="button"
            id="hero-prev"
            aria-label="Previous promotional slide"
            class="hidden sm:inline-flex items-center justify-center w-10 h-10 bg-surface text-on-surface border border-outline-variant rounded-full absolute left-gutter-sm top-1/2 -translate-y-1/2 hover:bg-primary-container hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-accent"
          >
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_left</span>
          </button>
          <button
            type="button"
            id="hero-next"
            aria-label="Next promotional slide"
            class="hidden sm:inline-flex items-center justify-center w-10 h-10 bg-surface text-on-surface border border-outline-variant rounded-full absolute right-gutter-sm top-1/2 -translate-y-1/2 hover:bg-primary-container hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-accent"
          >
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_right</span>
          </button>
        </div>
      </section>

      <!-- 4. Featured Products / Best Deals -->
      <section id="featured-products" class="bg-surface rounded-lg p-gutter-lg border border-outline-variant">
        <div
          class="flex items-center justify-between gap-gutter-md border-b border-outline-variant pb-gutter-sm mb-gutter-lg"
        >
          <h2 class="font-headline text-headline-sm text-on-surface border-b-2 border-primary pb-gutter-sm -mb-[9px]">
            Featured Products &amp; <span class="text-primary">Best Deals</span>
          </h2>
          <a
            href="<?= e(nk_url('shop.php')) ?>"
            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-on-surface hover:text-primary"
          >
            <span>View All</span>
            <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">chevron_right</span>
          </a>
        </div>

        <p class="font-body text-body-sm text-on-surface-variant mb-gutter-md">
          Sample catalogue items shown in Zambian Kwacha (<?= e(CURRENCY_SYMBOL) ?>). Final pricing and
          stock availability are confirmed at checkout or quotation.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-md items-stretch">
          <!-- Product 1 -->
          <article
            class="bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col h-full transition-colors duration-state-change hover:border-primary"
          >
            <div class="relative bg-surface-container-low p-gutter-md h-44 flex items-center justify-center">
              <span
                class="absolute top-0 right-0 bg-primary text-on-primary px-gutter-sm py-gutter-xs rounded-bl-md font-label text-label-md"
              >12% OFF</span>
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrAcsxlTZLXYbzzHkITjzhYxwAA-STl0YHEJa-0v0EFa2E9_AwA7FiLWPDKNjE1A9YNDbFz9B_btJ29uEucaJAvM2RazRnYoiYzxfzL-4Xf28HJYeykTuRY_z2_jA-Tm6806LiLbSwxDdfiMagUAiw4U6aApCxD6VYBu5PsZ9D6HC-K2ukAzkxGt_vLcF8iC9xWhqNPpWZunJq1Ej3q5Qd1iXhVEDlxeOS4b1ZMKte67PsclGfUjz2aBOg"
                alt="NK Core Workstation Desktop PC"
                class="max-h-36 object-contain"
              />
            </div>
            <div class="p-gutter-md flex flex-col justify-between gap-gutter-sm flex-1">
              <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-title text-title-sm text-on-surface">NK Core Desktop PC</h3>
                <p class="font-body text-body-sm text-on-surface-variant">Core i5 • 16GB RAM • 512GB NVMe</p>
                <div class="flex items-baseline gap-gutter-sm tabular-nums pt-gutter-xs">
                  <span class="font-title text-title-md text-on-surface"><?= e(nk_price(11400)) ?></span>
                  <span class="font-body text-body-sm text-on-surface-variant line-through"><?= e(nk_price(12950)) ?></span>
                </div>
                <p class="font-label text-label-md text-success tabular-nums">Save - <?= e(nk_price(1550)) ?></p>
              </div>
              <div class="flex items-center gap-gutter-xs pt-gutter-sm border-t border-outline-variant">
                <button
                  type="button"
                  class="add-to-cart-btn flex-1 inline-flex items-center justify-center gap-gutter-xs px-gutter-sm py-gutter-xs bg-primary text-on-primary rounded font-label text-label-md hover:bg-deep-navy transition-colors duration-state-change"
                >
                  <span class="material-symbols-outlined text-body-lg" aria-hidden="true">add_shopping_cart</span>
                  <span>Add</span>
                </button>
                <a
                  href="<?= e(nk_url('product.php?slug=nk-core-desktop-pc')) ?>"
                  class="px-gutter-sm py-gutter-xs border border-outline-variant rounded font-label text-label-md text-on-surface hover:border-primary hover:text-primary"
                >Details</a>
              </div>
            </div>
          </article>

          <!-- Product 2 (Highlighted active border like MegaMart reference) -->
          <article class="bg-surface border-2 border-primary rounded-md overflow-hidden flex flex-col h-full shadow-sm">
            <div class="relative bg-surface-container-low p-gutter-md h-44 flex items-center justify-center">
              <span
                class="absolute top-0 right-0 bg-primary text-on-primary px-gutter-sm py-gutter-xs rounded-bl-md font-label text-label-md"
              >15% OFF</span>
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrCithEejKw9lOTUeZjkA8xsFzxJ3kcYTw_3mlXbPcZr5yfnCIE6MRbyXfk1ea5XZ7ni4YiAoF1TaqShSOCvUS6Cyz3tOWCEmPSnLzpXV8W6XUF-843tIkJK8k7m8aMWkFhYGNFpzOQCI8z0J8fDasqHlE6CedJ2qHPVyZya7epEWu2cukFRzRbrh5smT_I-UdB5OAsykLbTgZYl0_aIZE_mf05JWc9OHdd3rDFsrTfgAtPM6Cg"
                alt="16GB DDR4 3200MHz Dual-Channel RAM Kit"
                class="max-h-36 object-contain"
              />
            </div>
            <div class="p-gutter-md flex flex-col justify-between gap-gutter-sm flex-1">
              <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-title text-title-sm text-on-surface">16GB DDR4 3200MHz Kit</h3>
                <p class="font-body text-body-sm text-on-surface-variant">2x8GB Desktop Memory Upgrade</p>
                <div class="flex items-baseline gap-gutter-sm tabular-nums pt-gutter-xs">
                  <span class="font-title text-title-md text-on-surface"><?= e(nk_price(1250)) ?></span>
                  <span class="font-body text-body-sm text-on-surface-variant line-through"><?= e(nk_price(1480)) ?></span>
                </div>
                <p class="font-label text-label-md text-success tabular-nums">Save - <?= e(nk_price(230)) ?></p>
              </div>
              <div class="flex items-center gap-gutter-xs pt-gutter-sm border-t border-outline-variant">
                <button
                  type="button"
                  class="add-to-cart-btn flex-1 inline-flex items-center justify-center gap-gutter-xs px-gutter-sm py-gutter-xs bg-primary text-on-primary rounded font-label text-label-md hover:bg-deep-navy transition-colors duration-state-change"
                >
                  <span class="material-symbols-outlined text-body-lg" aria-hidden="true">add_shopping_cart</span>
                  <span>Add</span>
                </button>
                <a
                  href="<?= e(nk_url('product.php?slug=16gb-ddr4-3200mhz-kit')) ?>"
                  class="px-gutter-sm py-gutter-xs border border-outline-variant rounded font-label text-label-md text-on-surface hover:border-primary hover:text-primary"
                >Details</a>
              </div>
            </div>
          </article>

          <!-- Product 3 -->
          <article
            class="bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col h-full transition-colors duration-state-change hover:border-primary"
          >
            <div class="relative bg-surface-container-low p-gutter-md h-44 flex items-center justify-center">
              <span
                class="absolute top-0 right-0 bg-primary text-on-primary px-gutter-sm py-gutter-xs rounded-bl-md font-label text-label-md"
              >20% OFF</span>
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrBz1KPVigj163n46ZKjqz8IXB_60uozXsKLzhW7khhszSblfWwumWKtW3om_BT1MJd_cEERzL-4GIh2kAh08EpiDbSz5cTWdqF4I3vq6rcq_2SSXDnHMZtMuzt1aBZuK5tVdSmV-qqHb9OKFTg-WHyPZxgFQbOe70O9g8prf80sZW6ktA4b9WhFElOLzkUGrF7EjBkf15a_3FplDJ2sNovcGBdeOF5T2XiGb3tRWAoL-IxLI59WKIV1"
                alt="True Wireless Stereo Earphones with Charging Case"
                class="max-h-36 object-contain"
              />
            </div>
            <div class="p-gutter-md flex flex-col justify-between gap-gutter-sm flex-1">
              <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-title text-title-sm text-on-surface">True Wireless Earphones</h3>
                <p class="font-body text-body-sm text-on-surface-variant">Bluetooth 5.3 • USB-C Case</p>
                <div class="flex items-baseline gap-gutter-sm tabular-nums pt-gutter-xs">
                  <span class="font-title text-title-md text-on-surface"><?= e(nk_price(680)) ?></span>
                  <span class="font-body text-body-sm text-on-surface-variant line-through"><?= e(nk_price(850)) ?></span>
                </div>
                <p class="font-label text-label-md text-success tabular-nums">Save - <?= e(nk_price(170)) ?></p>
              </div>
              <div class="flex items-center gap-gutter-xs pt-gutter-sm border-t border-outline-variant">
                <button
                  type="button"
                  class="add-to-cart-btn flex-1 inline-flex items-center justify-center gap-gutter-xs px-gutter-sm py-gutter-xs bg-primary text-on-primary rounded font-label text-label-md hover:bg-deep-navy transition-colors duration-state-change"
                >
                  <span class="material-symbols-outlined text-body-lg" aria-hidden="true">add_shopping_cart</span>
                  <span>Add</span>
                </button>
                <a
                  href="<?= e(nk_url('product.php?slug=true-wireless-earphones')) ?>"
                  class="px-gutter-sm py-gutter-xs border border-outline-variant rounded font-label text-label-md text-on-surface hover:border-primary hover:text-primary"
                >Details</a>
              </div>
            </div>
          </article>

          <!-- Product 4 -->
          <article
            class="bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col h-full transition-colors duration-state-change hover:border-primary"
          >
            <div class="relative bg-surface-container-low p-gutter-md h-44 flex items-center justify-center">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrBRlgtxSbdPnYRB7_yA1qaDu4Bhhbi5-YvWn1pnoHl8SaqoYBQYPWgDnNLWYCuSnUb5kEr0k7ae4Jjam0es7SRZZMJEr6A4RKvklPp8t7Gx-TRJpm97aHJUnVh3rHfjdFW0WZLO64CexqodsM7ba6fJ6HtAnnsrVqwfMMRHjNParAUHTAsL9JWVzqhkC_2p0wKQxayZyvz8xZzAyDfr0Bvsf6tNQJC_EI9qOYiBOCMMdlQ"
                alt="1TB NVMe M.2 Solid State Drive"
                class="max-h-36 object-contain"
              />
            </div>
            <div class="p-gutter-md flex flex-col justify-between gap-gutter-sm flex-1">
              <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-title text-title-sm text-on-surface">1TB NVMe M.2 SSD</h3>
                <p class="font-body text-body-sm text-on-surface-variant">PCIe Gen4 High-Speed Storage</p>
                <div class="flex items-baseline gap-gutter-sm tabular-nums pt-gutter-xs">
                  <span class="font-title text-title-md text-on-surface"><?= e(nk_price(1890)) ?></span>
                </div>
                <p class="font-label text-label-md text-on-surface-variant">In Stock (Sample)</p>
              </div>
              <div class="flex items-center gap-gutter-xs pt-gutter-sm border-t border-outline-variant">
                <button
                  type="button"
                  class="add-to-cart-btn flex-1 inline-flex items-center justify-center gap-gutter-xs px-gutter-sm py-gutter-xs bg-primary text-on-primary rounded font-label text-label-md hover:bg-deep-navy transition-colors duration-state-change"
                >
                  <span class="material-symbols-outlined text-body-lg" aria-hidden="true">add_shopping_cart</span>
                  <span>Add</span>
                </button>
                <a
                  href="<?= e(nk_url('product.php?slug=1tb-nvme-m2-ssd')) ?>"
                  class="px-gutter-sm py-gutter-xs border border-outline-variant rounded font-label text-label-md text-on-surface hover:border-primary hover:text-primary"
                >Details</a>
              </div>
            </div>
          </article>

          <!-- Product 5 -->
          <article
            class="bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col h-full transition-colors duration-state-change hover:border-primary"
          >
            <div class="relative bg-surface-container-low p-gutter-md h-44 flex items-center justify-center">
              <span
                class="absolute top-0 right-0 bg-primary text-on-primary px-gutter-sm py-gutter-xs rounded-bl-md font-label text-label-md"
              >10% OFF</span>
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrAX6tY5QOKadrzBy_7emaJo-NAtVMpjj7hk6lmEyI5pdMIz8T1_BdgCXKU6BLdzEohvkvWG3Qb8UlxrRI4rzy0kovYdOIVk4nXNbyf6O_6wZmdiNqYEm0cdgPkuQV2kA7AjSeixvCUNcMXrOqGhquKNe4tmJwycrMgnMXGQf7Xqv5BHTj4MhbBTDCDBEm5tAq3SP7m1-tO1ybofw3ToMwUgbH4BTOkaiy5jD-ZREFUnS-PyYrPa"
                alt="Geometric Cyan Desktop PC Skin Wrap"
                class="max-h-36 object-contain"
              />
            </div>
            <div class="p-gutter-md flex flex-col justify-between gap-gutter-sm flex-1">
              <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-title text-title-sm text-on-surface">Cyan Geometric PC Skin</h3>
                <p class="font-body text-body-sm text-on-surface-variant">Precision-Cut Matte Vinyl Wrap</p>
                <div class="flex items-baseline gap-gutter-sm tabular-nums pt-gutter-xs">
                  <span class="font-title text-title-md text-on-surface"><?= e(nk_price(450)) ?></span>
                  <span class="font-body text-body-sm text-on-surface-variant line-through"><?= e(nk_price(500)) ?></span>
                </div>
                <p class="font-label text-label-md text-success tabular-nums">Save - <?= e(nk_price(50)) ?></p>
              </div>
              <div class="flex items-center gap-gutter-xs pt-gutter-sm border-t border-outline-variant">
                <button
                  type="button"
                  class="add-to-cart-btn flex-1 inline-flex items-center justify-center gap-gutter-xs px-gutter-sm py-gutter-xs bg-primary text-on-primary rounded font-label text-label-md hover:bg-deep-navy transition-colors duration-state-change"
                >
                  <span class="material-symbols-outlined text-body-lg" aria-hidden="true">add_shopping_cart</span>
                  <span>Add</span>
                </button>
                <a
                  href="<?= e(nk_url('pc-builder.php')) ?>"
                  class="px-gutter-sm py-gutter-xs border border-outline-variant rounded font-label text-label-md text-on-surface hover:border-primary hover:text-primary"
                >Preview</a>
              </div>
            </div>
          </article>
        </div>
      </section>

      <!-- 5. Shop by Categories (Circular Presentation) -->
      <section id="categories" class="bg-surface rounded-lg p-gutter-lg border border-outline-variant">
        <div
          class="flex items-center justify-between gap-gutter-md border-b border-outline-variant pb-gutter-sm mb-gutter-lg"
        >
          <h2 class="font-headline text-headline-sm text-on-surface border-b-2 border-primary pb-gutter-sm -mb-[9px]">
            Shop by <span class="text-primary">Categories</span>
          </h2>
          <a
            href="<?= e(nk_url('shop.php')) ?>"
            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-on-surface hover:text-primary"
          >
            <span>View All</span>
            <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">chevron_right</span>
          </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-gutter-md">
          <a
            href="<?= e(nk_url('shop.php?category=desktop-pcs')) ?>"
            class="group flex flex-col items-center gap-gutter-sm text-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-md p-gutter-xs"
          >
            <div class="w-28 h-28 rounded-full bg-surface-container-low border-2 border-primary flex items-center justify-center p-gutter-md overflow-hidden">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrAcsxlTZLXYbzzHkITjzhYxwAA-STl0YHEJa-0v0EFa2E9_AwA7FiLWPDKNjE1A9YNDbFz9B_btJ29uEucaJAvM2RazRnYoiYzxfzL-4Xf28HJYeykTuRY_z2_jA-Tm6806LiLbSwxDdfiMagUAiw4U6aApCxD6VYBu5PsZ9D6HC-K2ukAzkxGt_vLcF8iC9xWhqNPpWZunJq1Ej3q5Qd1iXhVEDlxeOS4b1ZMKte67PsclGfUjz2aBOg"
                alt="Desktop PCs"
                class="w-20 h-20 object-contain"
              />
            </div>
            <span class="font-label text-label-lg text-on-surface group-hover:text-primary">Desktop PCs</span>
          </a>

          <a
            href="<?= e(nk_url('shop.php?category=ram-memory')) ?>"
            class="group flex flex-col items-center gap-gutter-sm text-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-md p-gutter-xs"
          >
            <div class="w-28 h-28 rounded-full bg-surface-container-low border border-outline-variant flex items-center justify-center p-gutter-md overflow-hidden transition-colors duration-state-change group-hover:border-primary">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrCithEejKw9lOTUeZjkA8xsFzxJ3kcYTw_3mlXbPcZr5yfnCIE6MRbyXfk1ea5XZ7ni4YiAoF1TaqShSOCvUS6Cyz3tOWCEmPSnLzpXV8W6XUF-843tIkJK8k7m8aMWkFhYGNFpzOQCI8z0J8fDasqHlE6CedJ2qHPVyZya7epEWu2cukFRzRbrh5smT_I-UdB5OAsykLbTgZYl0_aIZE_mf05JWc9OHdd3rDFsrTfgAtPM6Cg"
                alt="RAM and Memory"
                class="w-20 h-20 object-contain"
              />
            </div>
            <span class="font-label text-label-lg text-on-surface group-hover:text-primary">RAM and Memory</span>
          </a>

          <a
            href="<?= e(nk_url('shop.php?category=accessories')) ?>"
            class="group flex flex-col items-center gap-gutter-sm text-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-md p-gutter-xs"
          >
            <div class="w-28 h-28 rounded-full bg-surface-container-low border border-outline-variant flex items-center justify-center p-gutter-md overflow-hidden transition-colors duration-state-change group-hover:border-primary">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrCoxyeNAuj9hoMHG3U91PmbrUqq7Fo_FY7_sqp_PxdR7jpG_XoF87NxNm-2aSvqbiJ6WKBx1fBdH68MKXbedSuzmypYzdAUGWpiLS6I1IvCraKmGyUW8XcPuBfvYptyk1r0DQTqW3AUUGeLWyz2lDAL2gDjZ3azCWvqx1a_xHudxj4g4NAgxQNwuhbQegMj4KbXu1896tuzLSN8EuLZ1HuEnECM99koK6PJJ0yXp0Q2nrnyIcjSMnJ4fDHZVxk"
                alt="Computer Accessories"
                class="w-20 h-20 object-contain"
              />
            </div>
            <span class="font-label text-label-lg text-on-surface group-hover:text-primary">Computer Accessories</span>
          </a>

          <a
            href="<?= e(nk_url('shop.php?category=audio')) ?>"
            class="group flex flex-col items-center gap-gutter-sm text-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-md p-gutter-xs"
          >
            <div class="w-28 h-28 rounded-full bg-surface-container-low border border-outline-variant flex items-center justify-center p-gutter-md overflow-hidden transition-colors duration-state-change group-hover:border-primary">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrBz1KPVigj163n46ZKjqz8IXB_60uozXsKLzhW7khhszSblfWwumWKtW3om_BT1MJd_cEERzL-4GIh2kAh08EpiDbSz5cTWdqF4I3vq6rcq_2SSXDnHMZtMuzt1aBZuK5tVdSmV-qqHb9OKFTg-WHyPZxgFQbOe70O9g8prf80sZW6ktA4b9WhFElOLzkUGrF7EjBkf15a_3FplDJ2sNovcGBdeOF5T2XiGb3tRWAoL-IxLI59WKIV1"
                alt="Audio and Earphones"
                class="w-20 h-20 object-contain"
              />
            </div>
            <span class="font-label text-label-lg text-on-surface group-hover:text-primary">Audio and Earphones</span>
          </a>

          <a
            href="<?= e(nk_url('pc-builder.php')) ?>"
            class="group flex flex-col items-center gap-gutter-sm text-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-md p-gutter-xs"
          >
            <div class="w-28 h-28 rounded-full bg-surface-container-low border border-outline-variant flex items-center justify-center p-gutter-md overflow-hidden transition-colors duration-state-change group-hover:border-primary">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrAX6tY5QOKadrzBy_7emaJo-NAtVMpjj7hk6lmEyI5pdMIz8T1_BdgCXKU6BLdzEohvkvWG3Qb8UlxrRI4rzy0kovYdOIVk4nXNbyf6O_6wZmdiNqYEm0cdgPkuQV2kA7AjSeixvCUNcMXrOqGhquKNe4tmJwycrMgnMXGQf7Xqv5BHTj4MhbBTDCDBEm5tAq3SP7m1-tO1ybofw3ToMwUgbH4BTOkaiy5jD-ZREFUnS-PyYrPa"
                alt="PC Skins and Customisation"
                class="w-20 h-20 object-contain"
              />
            </div>
            <span class="font-label text-label-lg text-on-surface group-hover:text-primary">PC Skins &amp; Customisation</span>
          </a>

          <a
            href="<?= e(nk_url('services.php')) ?>"
            class="group flex flex-col items-center gap-gutter-sm text-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-md p-gutter-xs"
          >
            <div class="w-28 h-28 rounded-full bg-surface-container-low border border-outline-variant flex items-center justify-center p-gutter-md transition-colors duration-state-change group-hover:border-primary">
              <span class="material-symbols-outlined text-display-lg text-primary" aria-hidden="true">terminal</span>
            </div>
            <span class="font-label text-label-lg text-on-surface group-hover:text-primary">Software &amp; IT Services</span>
          </a>
        </div>
      </section>

      <!-- 6. Featured Technology & Promotional Sections -->
      <section class="bg-surface rounded-lg p-gutter-lg border border-outline-variant">
        <div
          class="flex items-center justify-between gap-gutter-md border-b border-outline-variant pb-gutter-sm mb-gutter-lg"
        >
          <h2 class="font-headline text-headline-sm text-on-surface border-b-2 border-primary pb-gutter-sm -mb-[9px]">
            Featured <span class="text-primary">Technology &amp; Offers</span>
          </h2>
          <a
            href="<?= e(nk_url('shop.php')) ?>"
            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-on-surface hover:text-primary"
          >
            <span>View All</span>
            <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">chevron_right</span>
          </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md items-stretch">
          <a
            href="<?= e(nk_url('shop.php?category=desktop-pcs')) ?>"
            class="bg-deep-navy text-on-deep-navy rounded-lg p-gutter-lg flex items-center justify-between gap-gutter-md hover:opacity-95 transition-opacity duration-state-change"
          >
            <div class="flex flex-col gap-gutter-xs">
              <span class="inline-block w-fit px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary font-label text-label-sm">Featured Technology</span>
              <h3 class="font-headline text-title-md text-on-deep-navy">Office &amp; Studio Desktops</h3>
              <p class="font-body text-body-sm text-cyan-accent">Ready-to-use configurations</p>
            </div>
            <img
              src="https://lh3.googleusercontent.com/aida/ALJJyrCXnB6T2CgiI4cFPvSavrEwhkUfCUj59afP7_HL0aKBYG4yU91vq_SYugGUsbOnWldxVyZYZNOZoHSsTbLUFLrOzni6F_kMxMyw0iDLRXxrHT9Ixsm0Afj9DdAx0uuPuDktEdWsqY4BmcGgpHk5Fujc_WN0OUSFVcX9KocY5-xFUg7y0teJbA0G0a8NZ33F61tGxL61TH0jCPrThVypMTNBKjpCtQhEvChhqahMz4LULcCBlngj"
              alt="24-inch IPS Monitor and Desktop"
              class="w-24 h-24 object-contain rounded bg-surface p-gutter-xs shrink-0"
            />
          </a>

          <a
            href="<?= e(nk_url('pc-builder.php')) ?>"
            class="bg-primary-container text-on-primary-container rounded-lg p-gutter-lg flex items-center justify-between gap-gutter-md border border-outline-variant hover:border-primary transition-colors duration-state-change"
          >
            <div class="flex flex-col gap-gutter-xs">
              <span class="inline-block w-fit px-gutter-sm py-gutter-xs rounded bg-deep-navy text-on-deep-navy font-label text-label-sm">PC Customisation</span>
              <h3 class="font-headline text-title-md text-on-primary-container">Custom PC Skin Showcase</h3>
              <p class="font-body text-body-sm text-primary">Instant image-based previews</p>
            </div>
            <img
              src="https://lh3.googleusercontent.com/aida/ALJJyrAX6tY5QOKadrzBy_7emaJo-NAtVMpjj7hk6lmEyI5pdMIz8T1_BdgCXKU6BLdzEohvkvWG3Qb8UlxrRI4rzy0kovYdOIVk4nXNbyf6O_6wZmdiNqYEm0cdgPkuQV2kA7AjSeixvCUNcMXrOqGhquKNe4tmJwycrMgnMXGQf7Xqv5BHTj4MhbBTDCDBEm5tAq3SP7m1-tO1ybofw3ToMwUgbH4BTOkaiy5jD-ZREFUnS-PyYrPa"
              alt="Custom PC Skin"
              class="w-24 h-24 object-contain rounded bg-surface p-gutter-xs shrink-0"
            />
          </a>

          <a
            href="<?= e(nk_url('shop.php?category=accessories')) ?>"
            class="bg-surface-container text-on-surface rounded-lg p-gutter-lg flex items-center justify-between gap-gutter-md border border-outline-variant hover:border-primary transition-colors duration-state-change"
          >
            <div class="flex flex-col gap-gutter-xs">
              <span class="inline-block w-fit px-gutter-sm py-gutter-xs rounded bg-success text-on-success font-label text-label-sm">Special Offers</span>
              <h3 class="font-headline text-title-md text-on-surface">Popular PC Accessories</h3>
              <p class="font-body text-body-sm text-on-surface">Keyboards, hubs &amp; audio</p>
            </div>
            <img
              src="https://lh3.googleusercontent.com/aida/ALJJyrCoxyeNAuj9hoMHG3U91PmbrUqq7Fo_FY7_sqp_PxdR7jpG_XoF87NxNm-2aSvqbiJ6WKBx1fBdH68MKXbedSuzmypYzdAUGWpiLS6I1IvCraKmGyUW8XcPuBfvYptyk1r0DQTqW3AUUGeLWyz2lDAL2gDjZ3azCWvqx1a_xHudxj4g4NAgxQNwuhbQegMj4KbXu1896tuzLSN8EuLZ1HuEnECM99koK6PJJ0yXp0Q2nrnyIcjSMnJ4fDHZVxk"
              alt="Keyboard and Mouse Combo"
              class="w-24 h-24 object-contain rounded bg-surface p-gutter-xs shrink-0"
            />
          </a>
        </div>
      </section>

      <!-- 7. Technology Essentials -->
      <section id="tech-essentials" class="bg-surface rounded-lg p-gutter-lg border border-outline-variant">
        <div
          class="flex items-center justify-between gap-gutter-md border-b border-outline-variant pb-gutter-sm mb-gutter-lg"
        >
          <h2 class="font-headline text-headline-sm text-on-surface border-b-2 border-primary pb-gutter-sm -mb-[9px]">
            Technology <span class="text-primary">Essentials</span>
          </h2>
          <a
            href="<?= e(nk_url('shop.php')) ?>"
            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-on-surface hover:text-primary"
          >
            <span>View All</span>
            <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">chevron_right</span>
          </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-gutter-md">
          <a href="<?= e(nk_url('shop.php?category=ram-memory')) ?>" class="group flex flex-col items-center text-center gap-gutter-xs">
            <div class="w-full aspect-square bg-surface-container-low border border-outline-variant rounded-md p-gutter-md flex items-center justify-center group-hover:border-primary transition-colors duration-state-change">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrCithEejKw9lOTUeZjkA8xsFzxJ3kcYTw_3mlXbPcZr5yfnCIE6MRbyXfk1ea5XZ7ni4YiAoF1TaqShSOCvUS6Cyz3tOWCEmPSnLzpXV8W6XUF-843tIkJK8k7m8aMWkFhYGNFpzOQCI8z0J8fDasqHlE6CedJ2qHPVyZya7epEWu2cukFRzRbrh5smT_I-UdB5OAsykLbTgZYl0_aIZE_mf05JWc9OHdd3rDFsrTfgAtPM6Cg"
                alt="RAM Upgrades"
                class="max-h-28 object-contain"
              />
            </div>
            <span class="font-body text-body-sm text-on-surface-variant">RAM Upgrades</span>
            <span class="font-title text-title-sm text-on-surface tabular-nums">From <?= e(nk_price(650)) ?></span>
          </a>

          <a href="<?= e(nk_url('shop.php?category=storage')) ?>" class="group flex flex-col items-center text-center gap-gutter-xs">
            <div class="w-full aspect-square bg-surface-container-low border border-outline-variant rounded-md p-gutter-md flex items-center justify-center group-hover:border-primary transition-colors duration-state-change">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrBRlgtxSbdPnYRB7_yA1qaDu4Bhhbi5-YvWn1pnoHl8SaqoYBQYPWgDnNLWYCuSnUb5kEr0k7ae4Jjam0es7SRZZMJEr6A4RKvklPp8t7Gx-TRJpm97aHJUnVh3rHfjdFW0WZLO64CexqodsM7ba6fJ6HtAnnsrVqwfMMRHjNParAUHTAsL9JWVzqhkC_2p0wKQxayZyvz8xZzAyDfr0Bvsf6tNQJC_EI9qOYiBOCMMdlQ"
                alt="Storage Devices"
                class="max-h-28 object-contain"
              />
            </div>
            <span class="font-body text-body-sm text-on-surface-variant">Storage Devices</span>
            <span class="font-title text-title-sm text-on-surface tabular-nums">From <?= e(nk_price(890)) ?></span>
          </a>

          <a href="<?= e(nk_url('shop.php?category=audio')) ?>" class="group flex flex-col items-center text-center gap-gutter-xs">
            <div class="w-full aspect-square bg-surface-container-low border border-outline-variant rounded-md p-gutter-md flex items-center justify-center group-hover:border-primary transition-colors duration-state-change">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrBz1KPVigj163n46ZKjqz8IXB_60uozXsKLzhW7khhszSblfWwumWKtW3om_BT1MJd_cEERzL-4GIh2kAh08EpiDbSz5cTWdqF4I3vq6rcq_2SSXDnHMZtMuzt1aBZuK5tVdSmV-qqHb9OKFTg-WHyPZxgFQbOe70O9g8prf80sZW6ktA4b9WhFElOLzkUGrF7EjBkf15a_3FplDJ2sNovcGBdeOF5T2XiGb3tRWAoL-IxLI59WKIV1"
                alt="Earphones &amp; Audio"
                class="max-h-28 object-contain"
              />
            </div>
            <span class="font-body text-body-sm text-on-surface-variant">Earphones</span>
            <span class="font-title text-title-sm text-on-surface tabular-nums">From <?= e(nk_price(420)) ?></span>
          </a>

          <a href="<?= e(nk_url('shop.php?category=accessories')) ?>" class="group flex flex-col items-center text-center gap-gutter-xs">
            <div class="w-full aspect-square bg-surface-container-low border border-outline-variant rounded-md p-gutter-md flex items-center justify-center group-hover:border-primary transition-colors duration-state-change">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrCoxyeNAuj9hoMHG3U91PmbrUqq7Fo_FY7_sqp_PxdR7jpG_XoF87NxNm-2aSvqbiJ6WKBx1fBdH68MKXbedSuzmypYzdAUGWpiLS6I1IvCraKmGyUW8XcPuBfvYptyk1r0DQTqW3AUUGeLWyz2lDAL2gDjZ3azCWvqx1a_xHudxj4g4NAgxQNwuhbQegMj4KbXu1896tuzLSN8EuLZ1HuEnECM99koK6PJJ0yXp0Q2nrnyIcjSMnJ4fDHZVxk"
                alt="Keyboards &amp; Mice"
                class="max-h-28 object-contain"
              />
            </div>
            <span class="font-body text-body-sm text-on-surface-variant">Keyboards &amp; Mice</span>
            <span class="font-title text-title-sm text-on-surface tabular-nums">From <?= e(nk_price(550)) ?></span>
          </a>

          <a href="<?= e(nk_url('shop.php?category=accessories')) ?>" class="group flex flex-col items-center text-center gap-gutter-xs">
            <div class="w-full aspect-square bg-surface-container-low border border-outline-variant rounded-md p-gutter-md flex items-center justify-center group-hover:border-primary transition-colors duration-state-change">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrA3rGMPLsGeSx_DKLB5o7r-X0IdFhd4IYqtFvgvC3AilJh9d3rH6S9cleePTH4S06D6ltdhpmI8HHPhAq3J9MIGI2P0vlnf9tYz94CEH-yC7p8AOplRLGPe-fwmYrZLvPgPcG39MM3b67JWGgpiHcMcVM-mA7lXbGUlF4PLP-dntxb_7y0eIC995fyNnIG5885YVYxYYHkCTbVuKqAZ2JzaUiASimYPjT30jYzASC8DKRj6xa16"
                alt="USB-C Hubs &amp; Adapters"
                class="max-h-28 object-contain"
              />
            </div>
            <span class="font-body text-body-sm text-on-surface-variant">USB-C Hubs</span>
            <span class="font-title text-title-sm text-on-surface tabular-nums">From <?= e(nk_price(380)) ?></span>
          </a>

          <a href="<?= e(nk_url('shop.php?category=monitors')) ?>" class="group flex flex-col items-center text-center gap-gutter-xs">
            <div class="w-full aspect-square bg-surface-container-low border border-outline-variant rounded-md p-gutter-md flex items-center justify-center group-hover:border-primary transition-colors duration-state-change">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrCXnB6T2CgiI4cFPvSavrEwhkUfCUj59afP7_HL0aKBYG4yU91vq_SYugGUsbOnWldxVyZYZNOZoHSsTbLUFLrOzni6F_kMxMyw0iDLRXxrHT9Ixsm0Afj9DdAx0uuPuDktEdWsqY4BmcGgpHk5Fujc_WN0OUSFVcX9KocY5-xFUg7y0teJbA0G0a8NZ33F61tGxL61TH0jCPrThVypMTNBKjpCtQhEvChhqahMz4LULcCBlngj"
                alt="IPS Monitors"
                class="max-h-28 object-contain"
              />
            </div>
            <span class="font-body text-body-sm text-on-surface-variant">Displays &amp; Monitors</span>
            <span class="font-title text-title-sm text-on-surface tabular-nums">From <?= e(nk_price(3200)) ?></span>
          </a>
        </div>
      </section>

      <!-- 8. Custom PC Builder Promotional Section -->
      <section id="custom-pc-builder" class="bg-deep-navy text-on-deep-navy rounded-lg p-gutter-lg sm:p-gutter-xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
          <div class="lg:col-span-6 flex flex-col gap-gutter-md">
            <span class="inline-flex items-center gap-gutter-xs w-fit px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary font-label text-label-md">
              <span class="material-symbols-outlined text-body-lg" aria-hidden="true">palette</span>
              <span>Signature Feature • Custom PC Builder</span>
            </span>
            <h2 class="font-display text-headline-lg-mobile lg:text-headline-lg text-on-deep-navy text-balance">
              Choose Your PC Model. Preview Your Skin.
            </h2>
            <p class="font-body text-body-lg text-on-deep-navy opacity-90 text-pretty max-w-prose">
              Select an available desktop PC, browse precision-cut skins, and
              see the combined image preview update immediately alongside base
              PC, skin, and total Kwacha pricing.
            </p>

            <!-- Interactive Skin Preview Selector -->
            <div class="bg-surface text-on-surface rounded-md p-gutter-md flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-md text-on-surface-variant">Quick Skin Preview (Sample):</span>
                <span id="builder-skin-label" class="font-label text-label-md text-primary">Cyan Geometric Wrap (+ K 450)</span>
              </div>
              <div class="flex flex-wrap items-center gap-gutter-sm">
                <button
                  type="button"
                  data-skin="Cyan Geometric Wrap (+ K 450)"
                  data-total="K 11,850"
                  data-img="https://lh3.googleusercontent.com/aida/ALJJyrAX6tY5QOKadrzBy_7emaJo-NAtVMpjj7hk6lmEyI5pdMIz8T1_BdgCXKU6BLdzEohvkvWG3Qb8UlxrRI4rzy0kovYdOIVk4nXNbyf6O_6wZmdiNqYEm0cdgPkuQV2kA7AjSeixvCUNcMXrOqGhquKNe4tmJwycrMgnMXGQf7Xqv5BHTj4MhbBTDCDBEm5tAq3SP7m1-tO1ybofw3ToMwUgbH4BTOkaiy5jD-ZREFUnS-PyYrPa"
                  class="skin-switch-btn px-gutter-md py-gutter-xs rounded border-2 border-primary bg-primary-container text-on-primary-container font-label text-label-md"
                >Cyan Geometric</button>
                <button
                  type="button"
                  data-skin="Matte Carbon Navy (+ K 400)"
                  data-total="K 11,800"
                  data-img="https://lh3.googleusercontent.com/aida/ALJJyrAfR7OLwH_5fy6WupfOUKKH6sHBN1m9I3_2Xv1GGvAZHs7qJsw8VE2CYBZpD0SSN2Jonfqe0UXq3MCoWcmWMk2b8mFIY7eINQmm0o2OcCzLuHqs1J9RMEQyF-s22hctpWxJvcrDiUbuKJdqEaoBcmvh9r6L0Rxic9G-LcXRs6orMsn3aJNJ9uSgR-BGtFImS0S7gaIGhRu23-BvUNbBcAWqjSjVm7yKDnUIXoZeU1aXybParRJjCqAQ6g"
                  class="skin-switch-btn px-gutter-md py-gutter-xs rounded border border-outline-variant bg-surface-container-low text-on-surface font-label text-label-md hover:border-primary"
                >Matte Carbon Navy</button>
                <button
                  type="button"
                  data-skin="Standard Factory Chassis (+ K 0)"
                  data-total="K 11,400"
                  data-img="https://lh3.googleusercontent.com/aida/ALJJyrAcsxlTZLXYbzzHkITjzhYxwAA-STl0YHEJa-0v0EFa2E9_AwA7FiLWPDKNjE1A9YNDbFz9B_btJ29uEucaJAvM2RazRnYoiYzxfzL-4Xf28HJYeykTuRY_z2_jA-Tm6806LiLbSwxDdfiMagUAiw4U6aApCxD6VYBu5PsZ9D6HC-K2ukAzkxGt_vLcF8iC9xWhqNPpWZunJq1Ej3q5Qd1iXhVEDlxeOS4b1ZMKte67PsclGfUjz2aBOg"
                  class="skin-switch-btn px-gutter-md py-gutter-xs rounded border border-outline-variant bg-surface-container-low text-on-surface font-label text-label-md hover:border-primary"
                >Standard Chassis</button>
              </div>
              <div class="flex items-center justify-between pt-gutter-xs border-t border-outline-variant tabular-nums">
                <span class="font-body text-body-md text-on-surface-variant">Configured Total (Base + Skin):</span>
                <span id="builder-total-price" class="font-headline text-title-lg text-on-surface">K 11,850</span>
              </div>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
              <a
                href="<?= e(nk_url('pc-builder.php')) ?>"
                class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm bg-cyan-accent text-on-cyan-accent rounded font-label text-label-lg hover:bg-surface transition-colors duration-state-change"
              >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">tune</span>
                <span>Launch Custom PC Builder</span>
              </a>
              <a
                href="<?= e(nk_url('quotation.php')) ?>"
                class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm border border-outline-variant text-on-deep-navy rounded font-label text-label-lg hover:bg-primary transition-colors duration-state-change"
              >
                <span>Generate PDF Quotation</span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-6">
            <div class="bg-surface rounded-lg p-gutter-md flex items-center justify-center">
              <img
                id="builder-preview-img"
                src="https://lh3.googleusercontent.com/aida/ALJJyrAX6tY5QOKadrzBy_7emaJo-NAtVMpjj7hk6lmEyI5pdMIz8T1_BdgCXKU6BLdzEohvkvWG3Qb8UlxrRI4rzy0kovYdOIVk4nXNbyf6O_6wZmdiNqYEm0cdgPkuQV2kA7AjSeixvCUNcMXrOqGhquKNe4tmJwycrMgnMXGQf7Xqv5BHTj4MhbBTDCDBEm5tAq3SP7m1-tO1ybofw3ToMwUgbH4BTOkaiy5jD-ZREFUnS-PyYrPa"
                alt="Preview of desktop PC with selected custom skin"
                class="w-full max-h-[320px] object-contain rounded"
              />
            </div>
          </div>
        </div>
      </section>

      <!-- 9. IT Services Section -->
      <section id="it-services" class="bg-surface rounded-lg p-gutter-lg border border-outline-variant">
        <div
          class="flex flex-wrap items-center justify-between gap-gutter-md border-b border-outline-variant pb-gutter-sm mb-gutter-lg"
        >
          <h2 class="font-headline text-headline-sm text-on-surface border-b-2 border-primary pb-gutter-sm -mb-[9px]">
            Professional <span class="text-primary">IT Services</span>
          </h2>
          <span class="font-body text-body-sm text-on-surface">No account required • Direct WhatsApp booking</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
          <article class="bg-surface-container-low border border-outline-variant rounded-md p-gutter-md flex flex-col justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">computer</span>
              <h3 class="font-title text-title-md text-on-surface">Windows 11 &amp; 10 Installation</h3>
              <p class="font-body text-body-md text-on-surface">
                Clean OS installation, driver setup, and system readiness configuration.
              </p>
            </div>
            <footer class="flex items-center justify-between gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
              <span class="font-label text-label-md text-on-surface">Request Price</span>
              <a
                href="<?= e(nk_whatsapp_url('Hello NK Designs, I am interested in your Windows 11/10 installation service. Please provide more information and pricing.')) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs bg-success text-on-success rounded font-label text-label-md hover:bg-deep-navy transition-colors duration-state-change"
              >
                <span>Request This Service</span>
              </a>
            </footer>
          </article>

          <article class="bg-surface-container-low border border-outline-variant rounded-md p-gutter-md flex flex-col justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">description</span>
              <h3 class="font-title text-title-md text-on-surface">Microsoft Office &amp; 365</h3>
              <p class="font-body text-body-md text-on-surface">
                Installation for Office 2016, 2019, 2021, 2024, and Microsoft 365 suites.
              </p>
            </div>
            <footer class="flex items-center justify-between gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
              <span class="font-label text-label-md text-on-surface">Request Price</span>
              <a
                href="<?= e(nk_whatsapp_url('Hello NK Designs, I am interested in your Microsoft Office installation service. Please provide more information and pricing.')) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs bg-success text-on-success rounded font-label text-label-md hover:bg-deep-navy transition-colors duration-state-change"
              >
                <span>Request This Service</span>
              </a>
            </footer>
          </article>

          <article class="bg-surface-container-low border border-outline-variant rounded-md p-gutter-md flex flex-col justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">terminal</span>
              <h3 class="font-title text-title-md text-on-surface">Linux Installation</h3>
              <p class="font-body text-body-md text-on-surface">
                Desktop or workstation Linux setup, dual-boot configuration, and tooling.
              </p>
            </div>
            <footer class="flex items-center justify-between gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
              <span class="font-label text-label-md text-on-surface">Request Price</span>
              <a
                href="<?= e(nk_whatsapp_url('Hello NK Designs, I am interested in your Linux installation service. Please provide more information and pricing.')) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs bg-success text-on-success rounded font-label text-label-md hover:bg-deep-navy transition-colors duration-state-change"
              >
                <span>Request This Service</span>
              </a>
            </footer>
          </article>

          <article class="bg-surface-container-low border border-outline-variant rounded-md p-gutter-md flex flex-col justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">verified_user</span>
              <h3 class="font-title text-title-md text-on-surface">Genuine Licence Activation</h3>
              <p class="font-body text-body-md text-on-surface">
                Legitimate Windows and Microsoft Office licence activation and verification.
              </p>
            </div>
            <footer class="flex items-center justify-between gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
              <span class="font-label text-label-md text-on-surface">Request Price</span>
              <a
                href="<?= e(nk_whatsapp_url('Hello NK Designs, I am interested in genuine Windows and Office licence activation. Please provide more information and pricing.')) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs bg-success text-on-success rounded font-label text-label-md hover:bg-deep-navy transition-colors duration-state-change"
              >
                <span>Request This Service</span>
              </a>
            </footer>
          </article>
        </div>
      </section>

      <!-- 10. Why Choose NK Designs? -->
      <section class="bg-surface rounded-lg p-gutter-lg border border-outline-variant">
        <div class="border-b border-outline-variant pb-gutter-sm mb-gutter-lg">
          <h2 class="font-headline text-headline-sm text-on-surface border-b-2 border-primary pb-gutter-sm -mb-[9px] w-fit">
            Why Choose <span class="text-primary">NK Designs?</span>
          </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
          <div class="p-gutter-md rounded-md bg-surface-container-low flex flex-col gap-gutter-xs">
            <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">payments</span>
            <h3 class="font-title text-title-md text-on-surface">Lenco Online Payments</h3>
            <p class="font-body text-body-md text-on-surface">
              Pay online in Zambian Kwacha (<?= e(CURRENCY_SYMBOL) ?>) through Lenco with no account required.
            </p>
          </div>

          <div class="p-gutter-md rounded-md bg-surface-container-low flex flex-col gap-gutter-xs">
            <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">image</span>
            <h3 class="font-title text-title-md text-on-surface">Visual PC Customisation</h3>
            <p class="font-body text-body-md text-on-surface">
              Preview pre-made PC model and skin combinations before adding to cart or quoting.
            </p>
          </div>

          <div class="p-gutter-md rounded-md bg-surface-container-low flex flex-col gap-gutter-xs">
            <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">picture_as_pdf</span>
            <h3 class="font-title text-title-md text-on-surface">Instant PDF Quotations</h3>
            <p class="font-body text-body-md text-on-surface">
              Build itemised hardware and custom PC quotations ready for business approval.
            </p>
          </div>

          <div class="p-gutter-md rounded-md bg-surface-container-low flex flex-col gap-gutter-xs">
            <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">chat</span>
            <h3 class="font-title text-title-md text-on-surface">Direct WhatsApp Support</h3>
            <p class="font-body text-body-md text-on-surface">
              Request OS installations and genuine software activation directly over WhatsApp.
            </p>
          </div>
        </div>
      </section>

      <!-- 11. Customer Testimonials (Clearly Marked Placeholders) -->
      <section class="bg-surface rounded-lg p-gutter-lg border border-outline-variant">
        <div
          class="flex flex-wrap items-center justify-between gap-gutter-sm border-b border-outline-variant pb-gutter-sm mb-gutter-lg"
        >
          <h2 class="font-headline text-headline-sm text-on-surface border-b-2 border-primary pb-gutter-sm -mb-[9px]">
            Customer <span class="text-primary">Feedback</span>
          </h2>
          <span class="px-gutter-sm py-gutter-xs rounded bg-surface-container text-on-surface font-label text-label-md">
            Sample Placeholder Testimonials
          </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
          <blockquote class="p-gutter-md rounded-md bg-surface-container-low border border-outline-variant flex flex-col justify-between gap-gutter-sm">
            <p class="font-body text-body-md text-on-surface">
              "[Placeholder] Ordered a desktop PC with a custom matte skin and received an itemised PDF quote for our office procurement team."
            </p>
            <footer class="font-label text-label-md text-on-surface">Sample Customer A • Lusaka (Placeholder)</footer>
          </blockquote>

          <blockquote class="p-gutter-md rounded-md bg-surface-container-low border border-outline-variant flex flex-col justify-between gap-gutter-sm">
            <p class="font-body text-body-md text-on-surface">
              "[Placeholder] Upgraded my workstation RAM and booked a Windows 11 installation via WhatsApp without needing to register an account."
            </p>
            <footer class="font-label text-label-md text-on-surface">Sample Customer B • Kitwe (Placeholder)</footer>
          </blockquote>

          <blockquote class="p-gutter-md rounded-md bg-surface-container-low border border-outline-variant flex flex-col justify-between gap-gutter-sm">
            <p class="font-body text-body-md text-on-surface">
              "[Placeholder] Clear Kwacha pricing and fast online checkout through Lenco made buying accessories straightforward."
            </p>
            <footer class="font-label text-label-md text-on-surface">Sample Customer C • Ndola (Placeholder)</footer>
          </blockquote>
        </div>
      </section>

      <!-- 12. Frequently Asked Questions & Quotation Anchor -->
      <section id="quote" class="bg-surface rounded-lg p-gutter-lg border border-outline-variant">
        <div class="border-b border-outline-variant pb-gutter-sm mb-gutter-lg">
          <h2 class="font-headline text-headline-sm text-on-surface border-b-2 border-primary pb-gutter-sm -mb-[9px] w-fit">
            Frequently Asked <span class="text-primary">Questions</span>
          </h2>
        </div>

        <div class="flex flex-col gap-gutter-sm max-w-4xl">
          <details open class="group bg-surface-container-low border border-outline-variant rounded-md p-gutter-md">
            <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none font-title text-title-md text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded">
              <span>Do I need to create an account to purchase or request IT services?</span>
              <span class="material-symbols-outlined text-primary transition-transform duration-state-change group-open:rotate-180" aria-hidden="true">expand_more</span>
            </summary>
            <div class="pt-gutter-sm mt-gutter-sm border-t border-outline-variant">
              <p class="font-body text-body-md text-on-surface">
                No. You can check out as a guest using Lenco online payments or request any IT service directly via WhatsApp without creating an account.
              </p>
            </div>
          </details>

          <details class="group bg-surface-container-low border border-outline-variant rounded-md p-gutter-md">
            <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none font-title text-title-md text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded">
              <span>How does the Custom PC Builder skin preview work?</span>
              <span class="material-symbols-outlined text-primary transition-transform duration-state-change group-open:rotate-180" aria-hidden="true">expand_more</span>
            </summary>
            <div class="pt-gutter-sm mt-gutter-sm border-t border-outline-variant">
              <p class="font-body text-body-md text-on-surface">
                Select your preferred desktop PC model and choose from available skins to see the corresponding preview image and combined Kwacha price immediately.
              </p>
            </div>
          </details>

          <details class="group bg-surface-container-low border border-outline-variant rounded-md p-gutter-md">
            <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none font-title text-title-md text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded">
              <span>Can I generate a formal PDF quotation for my business or school?</span>
              <span class="material-symbols-outlined text-primary transition-transform duration-state-change group-open:rotate-180" aria-hidden="true">expand_more</span>
            </summary>
            <div class="pt-gutter-sm mt-gutter-sm border-t border-outline-variant">
              <p class="font-body text-body-md text-on-surface">
                Yes. Use our Quotation Generator to add products or custom PC configurations, enter your contact details, and download an itemised PDF quotation in Zambian Kwacha (<?= e(CURRENCY_SYMBOL) ?>).
              </p>
            </div>
          </details>
        </div>
      </section>

      <!-- 13. WhatsApp Contact Banner -->
      <section
        id="contact-whatsapp"
        class="bg-primary text-on-primary rounded-lg p-gutter-lg sm:p-gutter-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg"
      >
        <div class="flex flex-col gap-gutter-xs">
          <h2 class="font-headline text-headline-md text-on-primary">
            Need Help Choosing Hardware or Booking an IT Service?
          </h2>
          <p class="font-body text-body-lg text-on-primary opacity-90">
            Message NK Designs on WhatsApp for software installation, genuine licensing, or custom PC advice.
          </p>
        </div>
        <a
          href="<?= e(nk_whatsapp_url('Hello NK Designs, I would like to enquire about your products and IT services.')) ?>"
          target="_blank"
          rel="noopener noreferrer"
          class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm bg-surface text-deep-navy rounded font-label text-label-lg hover:bg-cyan-accent transition-colors duration-state-change shrink-0"
        >
          <span class="material-symbols-outlined text-title-lg text-success" aria-hidden="true">chat</span>
          <span>Chat on WhatsApp</span>
        </a>
      </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
