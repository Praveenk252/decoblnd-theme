<?php
/**
 * Single product tabs
 *
 * @package DecoBlnd
 * @version 7.0.0
 */

defined('ABSPATH') || exit;

/**
 * Filterable array of tabs.
 *
 * @var array
 */
$tabs = apply_filters('woocommerce_product_tabs', array());

if (empty($tabs)) {
  return;
}

<div class="woocommerce-tabs">
  <ul class="tabs" role="tablist">
    <?php
    $i = 0;
    foreach ($tabs as $key => $tab) :
      $i++;
      $active = ($i === 1) ? 'active' : '';
      ?>
      <li class="tab-<?php echo esc_attr($key); ?> <?php echo esc_attr($active); ?>" role="tab" aria-selected="<?php echo ($i === 1) ? 'true' : 'false'; ?>" aria-controls="tab-<?php echo esc_attr($key); ?>">
        <a href="#tab-<?php echo esc_attr($key); ?>"><?php echo esc_html($tab['title']); ?></a>
      </li>
    <?php endforeach; ?>
  </ul>

  <?php foreach ($tabs as $key => $tab) : ?>
    <div class="woocommerce-Tabs-panel woocommerce-Tabs-panel-<?php echo esc_attr($key); ?> panel entry-content" id="tab-<?php echo esc_attr($key); ?>" role="tabpanel" <?php echo ($key === array_key_first($tabs)) ? '' : 'style="display:none;"'; ?>>
      <?php
      if (isset($tab['callback'])) {
        call_user_func($tab['callback'], $key, $tab);
      }
      ?>
    </div>
  <?php endforeach; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var tabs = document.querySelectorAll('.woocommerce-tabs ul.tabs li a');
  var panels = document.querySelectorAll('.woocommerce-Tabs-panel');

  tabs.forEach(function(tab) {
    tab.addEventListener('click', function(e) {
      e.preventDefault();
      var target = this.getAttribute('href').substring(1);

      // Deactivate all tabs
      tabs.forEach(function(t) {
        t.parentElement.classList.remove('active');
        t.parentElement.setAttribute('aria-selected', 'false');
      });
      panels.forEach(function(p) {
        p.style.display = 'none';
      });

      // Activate clicked tab
      this.parentElement.classList.add('active');
      this.parentElement.setAttribute('aria-selected', 'true');
      document.getElementById(target).style.display = 'block';
    });
  });
});
</script>
