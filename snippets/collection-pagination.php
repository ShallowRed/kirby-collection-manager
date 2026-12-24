<?php

/**
 * Collection Manager - Pagination Snippet
 * Uses htmx for AJAX pagination
 */

// Defensive defaults for when controller doesn't run
$config = $config ?? [];
$shouldShowPagination = $shouldShowPagination ?? false;
$cssClasses = $cssClasses ?? ['nav' => 'collection-pagination', 'item' => 'collection-pagination__item', 'icon' => 'collection-pagination__icon'];
$hasPrevPage = $hasPrevPage ?? false;
$hasNextPage = $hasNextPage ?? false;
$currentPage = $currentPage ?? 1;
$totalPages = $totalPages ?? 1;
$rangePages = $rangePages ?? [1];
$firstPageUrl = $firstPageUrl ?? '#';
$prevPageUrl = $prevPageUrl ?? '#';
$nextPageUrl = $nextPageUrl ?? '#';
$lastPageUrl = $lastPageUrl ?? '#';
$pageUrls = $pageUrls ?? [];
$firstPageLabel = $firstPageLabel ?? t('collection.pagination.first', 'Go to first page');
$prevPageLabel = $prevPageLabel ?? t('collection.pagination.prev', 'Go to previous page');
$nextPageLabel = $nextPageLabel ?? t('collection.pagination.next', 'Go to next page');
$lastPageLabel = $lastPageLabel ?? t('collection.pagination.last', 'Go to last page');
$firstPageClasses = $firstPageClasses ?? $cssClasses['item'];
$prevPageClasses = $prevPageClasses ?? $cssClasses['item'];
$nextPageClasses = $nextPageClasses ?? $cssClasses['item'];
$lastPageClasses = $lastPageClasses ?? $cssClasses['item'];

$classes = $config['classes'] ?? [];
$iconSuffix = trim((string)($classes['paginationIcon'] ?? ''));
$iconSuffix = $iconSuffix === '' ? '' : ' ' . $iconSuffix;
$itemSuffix = trim((string)($classes['paginationItem'] ?? ''));
$itemSuffix = $itemSuffix === '' ? '' : ' ' . $itemSuffix;

$htmxEnabled = $config['enableJs'] ?? true;
$instanceId = $config['instanceId'] ?? 'collection';
$htmxTarget = '#' . $instanceId . '-content';
// Scroll to the results: on a phone, a few filters are enough to push them
// below the screen.
$htmxSwap = 'innerHTML show:#' . $instanceId . '-results:top';

?>

<?php if (!$shouldShowPagination) : ?>
<nav class="collection-pagination collection-pagination--empty"></nav>
<?php else : ?>
<nav
  <?php echo attr(['class' => $cssClasses['nav'], 'role' => 'navigation', 'aria-label' => t('collection.pagination.label', 'Collection pagination'), 'data-testid' => 'collection-pagination']) ?>>
  <ul>
    <!-- First Page Button -->
    <li <?php echo attr(['class' => $firstPageClasses]) ?>>
      <a <?= attr(array_filter([
      'href' => $firstPageUrl,
      'data-page' => '1',
      'aria-label' => $firstPageLabel,
      'data-testid' => 'collection-pagination-first',
      'aria-disabled' => !$hasPrevPage ? 'true' : null,
      'tabindex' => !$hasPrevPage ? '-1' : null,
      'hx-get' => $htmxEnabled && $hasPrevPage ? $firstPageUrl : null,
      'hx-target' => $htmxEnabled && $hasPrevPage ? $htmxTarget : null,
      'hx-swap' => $htmxEnabled && $hasPrevPage ? $htmxSwap : null,
      'hx-push-url' => $htmxEnabled && $hasPrevPage ? 'true' : null
])) ?>>
        <span
          <?php echo attr(['class' => $cssClasses['icon'] . ' ' . $cssClasses['icon'] . '--first' . $iconSuffix, 'aria-hidden' => 'true']) ?>></span>
        <span <?php echo attr(['class' => 'sr-only']) ?>><?php echo esc($firstPageLabel, 'html') ?></span>
      </a>
    </li>

    <!-- Previous Page Button -->
    <li <?php echo attr(['class' => $prevPageClasses]) ?>>
      <a <?php echo attr(array_filter([
      'href' => $prevPageUrl,
      'data-page' => $hasPrevPage ? $currentPage - 1 : 1,
      'aria-label' => $prevPageLabel,
      'data-testid' => 'collection-pagination-prev',
      'aria-disabled' => !$hasPrevPage ? 'true' : null,
      'tabindex' => !$hasPrevPage ? '-1' : null,
      'hx-get' => $htmxEnabled && $hasPrevPage ? $prevPageUrl : null,
      'hx-target' => $htmxEnabled && $hasPrevPage ? $htmxTarget : null,
      'hx-swap' => $htmxEnabled && $hasPrevPage ? $htmxSwap : null,
      'hx-push-url' => $htmxEnabled && $hasPrevPage ? 'true' : null
])) ?>>
        <span
          <?php echo attr(['class' => $cssClasses['icon'] . ' ' . $cssClasses['icon'] . '--prev' . $iconSuffix, 'aria-hidden' => 'true']) ?>></span>
        <span <?php echo attr(['class' => 'sr-only']) ?>><?php echo esc($prevPageLabel, 'html') ?></span>
      </a>
    </li>

    <!-- Page Numbers -->
    <?php foreach ($rangePages as $pageNum) : ?>
    <li <?php echo attr(['class' => $cssClasses['item'] . ' ' . $cssClasses['item'] . '--to-number' . $itemSuffix]) ?>>
      <?php
    $isCurrentPage = $currentPage === $pageNum;
    $pageLabel = $isCurrentPage
      ? tt('collection.pagination.current', 'Current page, page {page}', ['page' => $pageNum])
      : tt('collection.pagination.page', 'Go to page {page}', ['page' => $pageNum]);
    $pageUrl = $pageUrls[$pageNum];
    ?>
      <a <?php echo attr(array_filter([
      'href' => $pageUrl,
      'data-page' => $pageNum,
      'aria-current' => $isCurrentPage ? 'page' : null,
      'data-testid' => 'collection-pagination-page-' . $pageNum,
      'tabindex' => $isCurrentPage ? '-1' : null,
      'aria-label' => $pageLabel,
      'hx-get' => $htmxEnabled && !$isCurrentPage ? $pageUrl : null,
      'hx-target' => $htmxEnabled && !$isCurrentPage ? $htmxTarget : null,
      'hx-swap' => $htmxEnabled && !$isCurrentPage ? $htmxSwap : null,
      'hx-push-url' => $htmxEnabled && !$isCurrentPage ? 'true' : null
])) ?>>
        <?php echo esc($pageNum, 'html') ?>
      </a>
    </li>
    <?php endforeach ?>

    <!-- Next Page Button -->
    <li <?php echo attr(['class' => $nextPageClasses]) ?>>
      <a <?php echo attr(array_filter([
      'href' => $nextPageUrl,
      'data-page' => $hasNextPage ? $currentPage + 1 : $totalPages,
      'aria-label' => $nextPageLabel,
      'data-testid' => 'collection-pagination-next',
      'aria-disabled' => !$hasNextPage ? 'true' : null,
      'tabindex' => !$hasNextPage ? '-1' : null,
      'hx-get' => $htmxEnabled && $hasNextPage ? $nextPageUrl : null,
      'hx-target' => $htmxEnabled && $hasNextPage ? $htmxTarget : null,
      'hx-swap' => $htmxEnabled && $hasNextPage ? $htmxSwap : null,
      'hx-push-url' => $htmxEnabled && $hasNextPage ? 'true' : null
])) ?>>
        <span
          <?php echo attr(['class' => $cssClasses['icon'] . ' ' . $cssClasses['icon'] . '--next' . $iconSuffix, 'aria-hidden' => 'true']) ?>></span>
        <span <?php echo attr(['class' => 'sr-only']) ?>><?php echo esc($nextPageLabel, 'html') ?></span>
      </a>
    </li>

    <!-- Last Page Button -->
    <li <?php echo attr(['class' => $lastPageClasses]) ?>>
      <a <?php echo attr(array_filter([
      'href' => $lastPageUrl,
      'data-page' => $totalPages,
      'aria-label' => $lastPageLabel,
      'data-testid' => 'collection-pagination-last',
      'aria-disabled' => !$hasNextPage ? 'true' : null,
      'tabindex' => !$hasNextPage ? '-1' : null,
      'hx-get' => $htmxEnabled && $hasNextPage ? $lastPageUrl : null,
      'hx-target' => $htmxEnabled && $hasNextPage ? $htmxTarget : null,
      'hx-swap' => $htmxEnabled && $hasNextPage ? $htmxSwap : null,
      'hx-push-url' => $htmxEnabled && $hasNextPage ? 'true' : null
])) ?>>
        <span
          <?php echo attr(['class' => $cssClasses['icon'] . ' ' . $cssClasses['icon'] . '--last' . $iconSuffix, 'aria-hidden' => 'true']) ?>></span>
        <span <?php echo attr(['class' => 'sr-only']) ?>><?php echo esc($lastPageLabel, 'html') ?></span>
      </a>
    </li>
  </ul>
</nav>
<?php endif ?>
