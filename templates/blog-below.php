<?php
global $wp_query;
$query = isset($args['query']) ? $args['query'] : $wp_query;
$pagination_links = paginate_links(array(
    'base'      => get_pagenum_link(1) . '%_%',
    'format'    => '?paged=%#%',
    'current'   => max(1, get_query_var('paged')),
    'total'     => $query->max_num_pages,
    'prev_text' => sprintf(esc_html__('%s newer', 'umm'), '<span class="meta-nav">&larr;</span>'),
    'next_text' => sprintf(esc_html__('older %s', 'umm'), '<span class="meta-nav">&rarr;</span>'),
    'type'      => 'array', // Use array instead of list
));
if ($pagination_links) {
    echo '<nav class="pt-8"><ul class="inline-flex -space-x-px text-base h-10">';
    foreach ($pagination_links as $link) {
        if (strpos($link, 'dots') !== false) {
            echo '<li class="page-item"><span class="page-numbers dots p-2 block">…</span></li>';
        } else {
            $link = str_replace('<a', '<a class="p-2 block"', $link);
            $link = str_replace('page-numbers current', 'page-numbers current p-2 block opacity-60', $link);

            if (strpos($link, 'current') !== false) {
                echo '<li class="page-item active">' . $link . '</li>';
            } else {
                echo '<li class="page-item">' . $link . '</li>';
            }
        }
    }
    echo '</ul></nav>';
}