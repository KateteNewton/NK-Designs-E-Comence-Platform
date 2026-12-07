<?php
/**
 * Reusable Multi-Column Deep Navy Footer & Application Scripts
 */

declare(strict_types=1);

$whatsappDisplay = nk_setting('whatsapp_number', '[Business WhatsApp Number]');
$emailDisplay = nk_setting('business_email', '[Business Email Address]');
$locationDisplay = nk_setting('business_location', BUSINESS_LOCATION);
?>
    <!-- 14. Professional Multi-Column Footer -->
    <footer class="bg-deep-navy text-on-deep-navy mt-section">
      <div
        class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-xl grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-xl"
      >
        <!-- Column 1: NK Designs -->
        <div class="flex flex-col gap-gutter-sm">
          <div class="flex items-center gap-gutter-sm">
            <svg width="32" height="32" viewBox="0 0 36 36" fill="none" aria-hidden="true">
              <rect width="36" height="36" rx="8" fill="#124AE8"></rect>
              <path d="M9 25V11H13L19.5 20.5V11H23V25H19L12.5 15.5V25H9Z" fill="#FFFFFF"></path>
              <path d="M24.5 11H28L25 18L28.5 25H24.5L21.5 18L24.5 11Z" fill="#35D6FF"></path>
            </svg>
            <span class="font-display text-title-lg text-on-deep-navy"><?= e(APP_NAME) ?></span>
          </div>
          <p class="font-body text-body-md text-on-deep-navy opacity-85">
            <?= e(APP_TAGLINE) ?> Reliable computer hardware, custom PCs, and IT services in Zambia.
          </p>
          <div class="flex flex-col gap-gutter-xs pt-gutter-xs font-body text-body-sm opacity-90">
            <span>WhatsApp: <?= e($whatsappDisplay) ?></span>
            <span>Email: <?= e($emailDisplay) ?></span>
            <span>Location: <?= e($locationDisplay) ?></span>
          </div>
        </div>

        <!-- Column 2: Shop -->
        <div class="flex flex-col gap-gutter-sm">
          <h3 class="font-title text-title-md text-on-deep-navy border-b border-primary pb-gutter-xs w-fit">Shop</h3>
          <ul class="flex flex-col gap-gutter-xs font-body text-body-md opacity-90">
            <li><a href="<?= e(nk_url('shop.php?category=desktop-pcs')) ?>" class="hover:text-cyan-accent transition-colors duration-state-change">Desktop PCs</a></li>
            <li><a href="<?= e(nk_url('shop.php?category=ram-memory')) ?>" class="hover:text-cyan-accent transition-colors duration-state-change">RAM and Memory</a></li>
            <li><a href="<?= e(nk_url('shop.php?category=accessories')) ?>" class="hover:text-cyan-accent transition-colors duration-state-change">Accessories</a></li>
            <li><a href="<?= e(nk_url('shop.php?category=audio')) ?>" class="hover:text-cyan-accent transition-colors duration-state-change">Audio Products</a></li>
            <li><a href="<?= e(nk_url('pc-builder.php')) ?>" class="hover:text-cyan-accent transition-colors duration-state-change">PC Customisation</a></li>
          </ul>
        </div>

        <!-- Column 3: Customer Services -->
        <div class="flex flex-col gap-gutter-sm">
          <h3 class="font-title text-title-md text-on-deep-navy border-b border-primary pb-gutter-xs w-fit">Customer Services</h3>
          <ul class="flex flex-col gap-gutter-xs font-body text-body-md opacity-90">
            <li><a href="<?= e(nk_url('contact.php')) ?>" class="hover:text-cyan-accent transition-colors duration-state-change">Contact Us</a></li>
            <li><a href="<?= e(nk_url('index.php#quote')) ?>" class="hover:text-cyan-accent transition-colors duration-state-change">Frequently Asked Questions</a></li>
            <li><a href="<?= e(nk_url('quotation.php')) ?>" class="hover:text-cyan-accent transition-colors duration-state-change">Request a Quotation</a></li>
            <li><a href="<?= e(nk_url('services.php')) ?>" class="hover:text-cyan-accent transition-colors duration-state-change">IT Services</a></li>
            <li><a href="<?= e(nk_url('checkout.php')) ?>" class="hover:text-cyan-accent transition-colors duration-state-change">Guest Checkout</a></li>
            <li><a href="<?= e(nk_url('admin/dashboard.php')) ?>" class="hover:text-cyan-accent transition-colors duration-state-change">Admin Portal</a></li>
          </ul>
        </div>

        <!-- Column 4: Follow Us -->
        <div class="flex flex-col gap-gutter-sm">
          <h3 class="font-title text-title-md text-on-deep-navy border-b border-primary pb-gutter-xs w-fit">Follow Us</h3>
          <p class="font-body text-body-sm opacity-85">Connect with NK Designs on social media (links to be added).</p>
          <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
            <a href="<?= e(nk_url('contact.php')) ?>" aria-label="Facebook" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary font-label text-label-md hover:bg-cyan-accent hover:text-on-cyan-accent transition-colors duration-state-change">Facebook</a>
            <a href="<?= e(nk_url('contact.php')) ?>" aria-label="Instagram" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary font-label text-label-md hover:bg-cyan-accent hover:text-on-cyan-accent transition-colors duration-state-change">Instagram</a>
            <a href="<?= e(nk_url('contact.php')) ?>" aria-label="TikTok" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary font-label text-label-md hover:bg-cyan-accent hover:text-on-cyan-accent transition-colors duration-state-change">TikTok</a>
          </div>
        </div>
      </div>

      <div class="border-t border-primary/40">
        <div
          class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm font-body text-body-sm opacity-85"
        >
          <span>© <?= date('Y') ?> <?= e(APP_NAME) ?>. All rights reserved.</span>
          <span>Payments powered by Lenco • Currency: Zambian Kwacha (<?= e(CURRENCY_SYMBOL) ?>)</span>
        </div>
      </div>
    </footer>

    <script src="<?= e(nk_asset('js/app.js')) ?>" defer></script>
  </body>
</html>
