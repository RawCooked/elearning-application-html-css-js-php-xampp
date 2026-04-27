<?php
function placeholder_image(int $id): string {
    $imgs = [
        'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600',
        'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600',
        'https://images.unsplash.com/photo-1518770660439-4636190af475?w=600',
        'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=600',
        'https://images.unsplash.com/photo-1542831371-29b0f74f9713?w=600',
        'https://images.unsplash.com/photo-1551434678-e076c223a692?w=600',
    ];
    return $imgs[$id % count($imgs)];
}

function render_stars(int $likes): string {
    $stars = min(5, max(1, (int) floor($likes / 5) + 1));
    $out = '';
    for ($i = 0; $i < 5; $i++) {
        $out .= $i < $stars ? '<i class="fa fa-star"></i>' : '<i class="fa-regular fa-star"></i>';
    }
    return $out;
}

function diff_label(int $d): string {
    return ['1' => 'Beginner', '2' => 'Intermediate', '3' => 'Advanced'][$d] ?? '—';
}

function fmt_duration(int $seconds): string {
    if ($seconds <= 0) return '—';
    $m = (int) floor($seconds / 60);
    $s = $seconds % 60;
    return sprintf('%dm %02ds', $m, $s);
}
