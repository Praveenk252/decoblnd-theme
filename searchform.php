<?php
/**
 * Custom search form
 *
 * @package DecoBlnd
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
  <label>
    <span class="screen-reader-text"><?php echo esc_html_x('Search for:', 'label', 'decoblnd'); ?></span>
    <input type="search" class="search-field" placeholder="<?php echo esc_attr_x('Search&hellip;', 'placeholder', 'decoblnd'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
  </label>
  <button type="submit" class="search-submit" aria-label="<?php esc_attr_e('Search', 'decoblnd'); ?>">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
  </button>
</form>
