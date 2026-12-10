<?php
declare(strict_types=1);

/** Линейные SVG-иконки (stroke=currentColor) вместо эмодзи. */
function icon(string $name, int $size = 22): string {
    $paths = [
        'cup' => '<path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/><line x1="6" x2="6" y1="2" y2="4"/><line x1="10" x2="10" y1="2" y2="4"/><line x1="14" x2="14" y1="2" y2="4"/>',
        'pin' => '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'phone' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'mail' => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a2 2 0 0 1-2.06 0L2 7"/>',
        'leaf' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'check' => '<path d="M20 6 9 17l-5-5"/>',
        'sparkles' => '<path d="M12 3l1.9 5.7 5.7 1.9-5.7 1.9L12 18.2l-1.9-5.7L4.4 10.6l5.7-1.9z"/><path d="M19 15l.6 1.9L21.5 17.5l-1.9.6L19 20l-.6-1.9L16.5 17.5l1.9-.6z"/>',
        'arrow' => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'star' => '<path fill="currentColor" stroke="none" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"/>',
    ];
    $inner = $paths[$name] ?? $paths['cup'];
    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
}

function unsplashPhoto(string $id, int $w = 900): string {
    // Фото лежат локально в public/photos/ — сайт не зависит от внешнего CDN.
    $local = [
        '1509042239860-f550ce710b93' => '/photos/espresso.jpg',
        '1495474472287-4d71bcdd2085' => '/photos/cappuccino.jpg',
        '1442512595331-e89e73853f31' => '/photos/latte.jpg',
        '1447933601403-0c6688de566e' => '/photos/raf.jpg',
        '1578985545062-69928b1d9587' => '/photos/cheesecake.jpg',
        '1555507036-ab1f4038808a' => '/photos/croissant.jpg',
        '1544787219-7f47ccb76574' => '/photos/matcha.jpg',
        '1437418747212-8d9709afab22' => '/photos/lemonade.jpg',
        '1554118811-1e0d58224f24' => '/photos/interior1.jpg',
        '1521017432531-fbd92d768814' => '/photos/interior2.jpg',
        '1445116572660-236099ec97a0' => '/photos/interior3.jpg',
        '1544005313-94ddf0286df2' => '/photos/team1.jpg',
        '1438761681033-6461ffad8d80' => '/photos/team2.jpg',
        '1531746020798-e6953c6e8e04' => '/photos/team3.jpg',
    ];
    return $local[$id] ?? 'https://images.unsplash.com/photo-' . $id . '?auto=format&fit=crop&w=' . $w . '&q=80';
}
