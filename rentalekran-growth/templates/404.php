<?php
defined('ABSPATH') || exit;
status_header(404);
nocache_headers();
rle_render_shell_open();
rle_render_404_body();
echo '<div class="wrap">';
rle_cta();
echo '</div>';
rle_render_shell_close();
