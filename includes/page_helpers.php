<?php
/**
 * Shared Phase 3 Module Page Renderer Helper
 * Keeps Phase 3 storefront route stubs consistent with the NK Designs UI system.
 */

declare(strict_types=1);

/**
 * Render a consistent Phase 3 scaffold banner inside a storefront page.
 */
function nk_render_phase_notice(string $title, string $description, string $targetPhase, array $actions = []): void
{
    ?>
    <section class="bg-surface rounded-lg p-gutter-lg border border-outline-variant">
      <div class="flex flex-wrap items-center justify-between gap-gutter-md border-b border-outline-variant pb-gutter-sm mb-gutter-lg">
        <h1 class="font-headline text-headline-md text-on-surface border-b-2 border-primary pb-gutter-sm -mb-[9px]">
          <?= e($title) ?>
        </h1>
        <span class="px-gutter-sm py-gutter-xs rounded bg-primary-container text-on-primary-container font-label text-label-md">
          <?= e($targetPhase) ?>
        </span>
      </div>
      <p class="font-body text-body-lg text-on-surface max-w-prose mb-gutter-lg">
        <?= e($description) ?>
      </p>
      <?php if ($actions !== []): ?>
        <div class="flex flex-wrap items-center gap-gutter-sm">
          <?php foreach ($actions as $action): ?>
            <a
              href="<?= e($action['href']) ?>"
              class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded font-label text-label-lg transition-colors duration-state-change <?= !empty($action['primary']) ? 'bg-primary text-on-primary hover:bg-deep-navy' : 'border border-outline-variant text-on-surface hover:border-primary hover:text-primary' ?>"
            >
              <?= e($action['label']) ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
    <?php
}
