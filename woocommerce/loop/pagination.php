<?php
/**
 * Loop pagination
 *
 * @package DecoBlnd
 * @version 7.0.0
 */

defined('ABSPATH') || exit;

$links = paginate_links(array(
  'base'      => str_replace(999999999, '%#%', esc_url(add_query_arg('paged', 999999999))),
  'format'    => '?paged=%#%',
  'current'   => max(1, get_query_var('paged')),
  'total'     => $wp_query->max_num_pages,
  'type'      => 'array',
  'prev_text' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>',
  'next_text' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>',
));

if ($links) :
?>
<nav class="woocommerce-pagination" aria-label="<?php esc_attr_e('Products pagination', 'decoblnd'); ?>">
  <ul class="page-numbers">
    <?php foreach ($links as $link) : ?>
      <li><?php echo str_replace('page-numbers', 'page-numbers ' . (is_array($link) ? '' : ''), $link); ?></li>
    <?php endforeach; ?>
  </ul>
</nav>
<?php endif; ?>
