<?php

/**
 * Collection Manager - Main Wrapper Snippet
 * This is the default wrapper that contains all collection manager components
 * Uses htmx for AJAX interactions
 */

$classes = $config['classes'] ?? [];
$cssClass = trim(trim($config['containers']['wrapper'] ?? '', '.') . ' ' . ($classes['wrapper'] ?? ''));
$instanceId = $config['instanceId'] ?? 'collection';
?>

<?php if (($config['enableCss'] ?? false) && !defined('COLLECTION_MANAGER_CSS')) : ?>
<?php define('COLLECTION_MANAGER_CSS', true) ?>
<?= css(kirby()->plugin('shallowred/collection-manager')->asset('collection-manager.css')->url()) ?>
<?php endif ?>

<?php if ($config['enableJs'] ?? true) : ?>
<?php $htmxUrl = kirby()->plugin('shallowred/collection-manager')->asset('htmx.min.js')->url() ?>
<script>
  if (!window.htmx && !window.collectionManagerHtmxLoaded) {
    window.collectionManagerHtmxLoaded = true;
    // Refetch on history navigation so back/forward always reflect the URL
    var cmHtmxMeta = document.createElement('meta');
    cmHtmxMeta.name = 'htmx-config';
    cmHtmxMeta.content = '{"historyCacheSize": 0, "refreshOnHistoryMiss": true}';
    document.head.appendChild(cmHtmxMeta);
    // htmx never starts when it runs between DOMContentLoaded and the load
    // event. A script element created here may run at that moment; a deferred
    // one written to the parser always runs before DOMContentLoaded.
    // When the parser runs this script, nothing follows it yet. A listing that
    // another script inserts comes whole, and writing would erase the page.
    var cmElements = document.getElementsByTagName('*');
    if (document.readyState === 'loading' && document.currentScript === cmElements[cmElements.length - 1]) {
      document.write(<?= json_encode(js($htmxUrl, ['defer' => true])) ?>);
    } else {
      var cmLoadHtmx = function () {
        var script = document.createElement('script');
        script.src = <?= json_encode($htmxUrl) ?>;
        document.head.appendChild(script);
      };
      if (document.readyState === 'complete') {
        cmLoadHtmx();
      } else {
        window.addEventListener('load', cmLoadHtmx);
      }
    }
  }
</script>
<?php endif ?>

<div <?php echo attr([
  'class' => $cssClass,
  'data-collection-manager' => true,
  'id' => $instanceId
]) ?>>

  <div id="<?= esc($instanceId) ?>-content">
    <?php if ($config['enableSearch'] ?? true) : ?>
      <!-- Search Form -->
      <div <?php echo attr(['class' => trim($config['containers']['search'] ?? '', '.')]) ?>>
      <?php echo $snippets['search'] ?? '' ?>
      </div>
    <?php endif ?>

    <?php if ($config['enableFilters'] ?? true) : ?>
      <!-- Taxonomy Filters -->
      <div <?php echo attr(['class' => trim($config['containers']['filters'] ?? '', '.')]) ?>>
      <?php echo $snippets['filters'] ?? '' ?>
      </div>
    <?php endif ?>

    <?php if ($config['enableSorting'] ?? false) : ?>
      <!-- Sorting -->
      <div <?php echo attr(['class' => trim($config['containers']['sorting'] ?? '', '.')]) ?>>
      <?php echo $snippets['sorting'] ?? '' ?>
      </div>
    <?php endif ?>

    <!-- Collection Items -->
    <div <?php echo attr(['class' => trim($config['containers']['items'] ?? '', '.'), 'id' => $instanceId . '-results']) ?>>
      <?php echo $snippets['items'] ?? '' ?>
    </div>

    <!-- Pagination and Indicator -->
    <div class="collection-pagination-wrapper">
      <?php echo $snippets['pagination'] ?? '' ?>

      <?php echo $snippets['indicator'] ?? '' ?>
    </div>
  </div>

  <?php if (($config['enableJs'] ?? true) && ($config['useIsotope'] ?? false)) : ?>
    <!-- Isotope integration (optional) -->
    <script type="module">
      import { IsotopeManager } from <?= json_encode(kirby()->plugin('shallowred/collection-manager')->asset('isotope.js')->url()) ?>;

      const isotope = new IsotopeManager({
        container: '.collection-items__list',
        itemSelector: '.collection-item',
        options: <?php echo json_encode($config['isotopeOptions'] ?? []) ?>
      });

      // Re-initialize Isotope after htmx swaps
      document.body.addEventListener('htmx:afterSwap', () => {
        isotope.reinit();
      });
    </script>
  <?php endif ?>

</div>
