<?php
/**
 * Reusable HTML Document Head & Top Utility Bar
 * Expects: $pageTitle (string), $activePage (string, optional)
 */

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? (APP_NAME . ' — ' . APP_TAGLINE);
$activePage = $activePage ?? 'home';
$locationText = nk_setting('business_location', BUSINESS_LOCATION);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" type="image/png" href="<?= e(nk_asset('images/NK full color.png')) ?>" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
      /** @type {import('tailwindcss').Config} */
      globalThis.tailwind = globalThis.tailwind || {};
      globalThis.tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              primary: "#124AE8",
              "on-primary": "#FFFFFF",
              "primary-container": "#EBF2FF",
              "on-primary-container": "#071A3D",
              "deep-navy": "#071A3D",
              "on-deep-navy": "#FFFFFF",
              "bright-blue": "#2F80FF",
              "on-bright-blue": "#1D1D1D",
              "cyan-accent": "#35D6FF",
              "on-cyan-accent": "#071A3D",
              secondary: "#071A3D",
              "on-secondary": "#FFFFFF",
              "secondary-container": "#E2E9F7",
              "on-secondary-container": "#17243A",
              background: "#F4F7FC",
              "on-background": "#17243A",
              surface: "#FFFFFF",
              "on-surface": "#17243A",
              "surface-container-lowest": "#FFFFFF",
              "surface-container-low": "#F4F7FC",
              "surface-container": "#EBF0F9",
              "surface-container-high": "#E1E8F5",
              "on-surface-variant": "#68758A",
              outline: "#68758A",
              "outline-variant": "#DCE3F0",
              success: "#168653",
              "on-success": "#FFFFFF",
              "success-container": "#E6F4ED",
              "on-success-container": "#0E5A37",
              error: "#BA1A1A",
              "on-error": "#FFFFFF",
              "error-container": "#FFDAD6",
              "on-error-container": "#93000A",
            },
            borderRadius: {
              sm: "4px",
              DEFAULT: "8px",
              md: "12px",
              lg: "16px",
              xl: "20px",
              full: "9999px",
            },
            spacing: {
              "gutter-xs": "4px",
              "gutter-sm": "8px",
              "gutter-md": "16px",
              "gutter-lg": "24px",
              "gutter-xl": "32px",
              section: "48px",
              "page-margin": "24px",
            },
            fontFamily: {
              display: ['"Plus Jakarta Sans"', "sans-serif"],
              headline: ['"Manrope"', "sans-serif"],
              title: ['"Manrope"', "sans-serif"],
              body: ['"Inter"', "sans-serif"],
              label: ['"Inter"', "sans-serif"],
            },
            fontSize: {
              "display-lg": ["44px", { lineHeight: "50px", letterSpacing: "-0.5px", fontWeight: "800" }],
              "display-lg-mobile": ["30px", { lineHeight: "36px", letterSpacing: "-0.25px", fontWeight: "800" }],
              "headline-lg": ["36px", { lineHeight: "42px", letterSpacing: "-0.35px", fontWeight: "700" }],
              "headline-lg-mobile": ["26px", { lineHeight: "32px", letterSpacing: "-0.2px", fontWeight: "700" }],
              "headline-md": ["24px", { lineHeight: "32px", letterSpacing: "-0.2px", fontWeight: "700" }],
              "headline-sm": ["20px", { lineHeight: "28px", letterSpacing: "-0.1px", fontWeight: "700" }],
              "title-lg": ["18px", { lineHeight: "24px", letterSpacing: "0px", fontWeight: "700" }],
              "title-md": ["16px", { lineHeight: "22px", letterSpacing: "0px", fontWeight: "600" }],
              "title-sm": ["14px", { lineHeight: "20px", letterSpacing: "0px", fontWeight: "600" }],
              "body-lg": ["16px", { lineHeight: "24px", letterSpacing: "0px", fontWeight: "400" }],
              "body-md": ["14px", { lineHeight: "22px", letterSpacing: "0px", fontWeight: "400" }],
              "body-sm": ["12px", { lineHeight: "18px", letterSpacing: "0px", fontWeight: "400" }],
              "label-lg": ["14px", { lineHeight: "20px", letterSpacing: "0.1px", fontWeight: "600" }],
              "label-md": ["12px", { lineHeight: "16px", letterSpacing: "0.2px", fontWeight: "600" }],
              "label-sm": ["12px", { lineHeight: "16px", letterSpacing: "0.3px", fontWeight: "600" }],
            },
            transitionDuration: {
              "state-change": "150ms",
              "surface-enter": "220ms",
              "surface-exit": "150ms",
            },
            transitionTimingFunction: {
              "state-change": "ease-out",
              "surface-enter": "cubic-bezier(0.2, 0, 0, 1)",
              "surface-exit": "cubic-bezier(0.3, 0, 1, 1)",
            },
          },
        },
      };
    </script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Manrope:wght@600;700;800&amp;family=Plus+Jakarta+Sans:wght@700;800&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="<?= e(nk_asset('css/app.css')) ?>" />
  </head>
  <body class="bg-background text-on-background font-body min-h-screen antialiased">
    <!-- Top Utility Bar -->
    <div class="bg-surface-container-low border-b border-outline-variant">
      <div
        class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-gutter-xs flex flex-wrap items-center justify-between gap-gutter-sm"
      >
        <p class="font-body text-body-sm text-on-surface">
          Welcome to <?= e(APP_NAME) ?> — <?= e($locationText) ?> • Hardware, Custom PCs &amp; IT Services
        </p>
        <div class="flex items-center gap-gutter-md">
          <a
            href="<?= e(nk_url('services.php')) ?>"
            class="inline-flex items-center gap-gutter-xs font-label text-label-md text-on-surface hover:text-primary transition-colors duration-state-change"
          >
            <span class="material-symbols-outlined text-body-lg text-primary" aria-hidden="true">support_agent</span>
            <span>IT Support via WhatsApp</span>
          </a>
          <span class="text-outline-variant" aria-hidden="true">|</span>
          <a
            href="<?= e(nk_url('quotation.php')) ?>"
            class="inline-flex items-center gap-gutter-xs font-label text-label-md text-on-surface hover:text-primary transition-colors duration-state-change"
          >
            <span class="material-symbols-outlined text-body-lg text-primary" aria-hidden="true">request_quote</span>
            <span>PDF Quotations</span>
          </a>
        </div>
      </div>
    </div>
    <?php require __DIR__ . '/navbar.php'; ?>
