<?php
/**
 * Reusable Card Grid Component
 * Supports different card types: service, feature, case-study, testimonial
 */

// Default values
$grid_type = $grid_type ?? 'auto';
$card_type = $card_type ?? 'service';
$cards = $cards ?? [];
$grid_class = $grid_class ?? '';
$card_class = $card_class ?? '';
$columns = $columns ?? 3;
$gap = $gap ?? 'xl';

// Generate grid classes
$grid_classes = ['card-grid'];
if ($grid_type === 'auto') {
    $grid_classes[] = 'grid-auto';
} else {
    $grid_classes[] = "grid-{$columns}";
}
$grid_classes[] = "gap-{$gap}";
if ($grid_class) {
    $grid_classes[] = $grid_class;
}

// Generate card classes based on type
$base_card_classes = ['card', "card-{$card_type}"];
if ($card_class) {
    $base_card_classes[] = $card_class;
}

// Validate required card fields based on type
$required_fields = [
    'service' => ['icon', 'title', 'description'],
    'feature' => ['icon', 'title', 'description'],
    'case-study' => ['title', 'result', 'testimonial', 'author'],
    'testimonial' => ['quote', 'author', 'role'],
    'stats' => ['value', 'label'],
    'team' => ['name', 'role', 'image']
];
?>

<div class="<?= implode(' ', $grid_classes) ?>" role="grid" aria-label="<?= ucfirst($card_type) ?> Grid">
    <?php foreach ($cards as $index => $card): ?>
        <?php
        // Skip cards with missing required fields
        $missing_fields = array_diff($required_fields[$card_type] ?? [], array_keys($card));
        if (!empty($missing_fields)) {
            continue;
        }

        // Generate individual card classes
        $individual_card_classes = $base_card_classes;
        if (isset($card['featured']) && $card['featured']) {
            $individual_card_classes[] = 'card-featured';
        }
        ?>

        <div class="<?= implode(' ', $individual_card_classes) ?>"
             role="gridcell"
             data-card-type="<?= htmlspecialchars($card_type) ?>"
             data-index="<?= $index ?>"
             <?= isset($card['id']) ? 'id="' . htmlspecialchars($card['id']) . '"' : '' ?>>

            <?php if ($card_type === 'service'): ?>
                <?php include __DIR__ . '/cards/service-card.php'; ?>

            <?php elseif ($card_type === 'feature'): ?>
                <?php include __DIR__ . '/cards/feature-card.php'; ?>

            <?php elseif ($card_type === 'case-study'): ?>
                <?php include __DIR__ . '/cards/case-study-card.php'; ?>

            <?php elseif ($card_type === 'testimonial'): ?>
                <?php include __DIR__ . '/cards/testimonial-card.php'; ?>

            <?php elseif ($card_type === 'stats'): ?>
                <?php include __DIR__ . '/cards/stats-card.php'; ?>

            <?php elseif ($card_type === 'team'): ?>
                <?php include __DIR__ . '/cards/team-card.php'; ?>

            <?php else: ?>
                <!-- Fallback for custom card types -->
                <div class="card-content">
                    <?= $card['content'] ?? '' ?>
                </div>
            <?php endif; ?>

        </div>
    <?php endforeach; ?>
</div>

<style>
/* Card Grid Base Styles */
.card-grid {
    display: grid;
    width: 100%;
}

.card-grid.grid-auto {
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
}

.card-grid.grid-2 {
    grid-template-columns: repeat(2, 1fr);
}

.card-grid.grid-3 {
    grid-template-columns: repeat(3, 1fr);
}

.card-grid.grid-4 {
    grid-template-columns: repeat(4, 1fr);
}

/* Gap utilities */
.gap-sm { gap: var(--space-sm); }
.gap-md { gap: var(--space-md); }
.gap-lg { gap: var(--space-lg); }
.gap-xl { gap: var(--space-xl); }
.gap-2xl { gap: var(--space-2xl); }

/* Base Card Styles */
.card {
    background: var(--bg-card);
    border-radius: 20px;
    box-shadow: var(--shadow-md);
    border: 1px solid var(--border-light);
    transition: var(--transition-base);
    position: relative;
    overflow: hidden;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.card-featured {
    border-color: var(--professional-blue);
    box-shadow: var(--shadow-lg);
    transform: scale(1.02);
}

.card-featured::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--primary-gradient);
    z-index: 1;
}

/* Dark theme cards */
body.homepage .section-dark .card,
body.homepage .section-gradient-blue .card,
body.homepage .section-gradient-red .card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: white;
}

body.homepage .section-dark .card:hover,
body.homepage .section-gradient-blue .card:hover,
body.homepage .section-gradient-red .card:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.2);
}

/* Responsive Grid */
@media (max-width: 1024px) {
    .card-grid.grid-4 {
        grid-template-columns: repeat(2, 1fr);
    }

    .card-grid.grid-3 {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .card-grid.grid-2,
    .card-grid.grid-3,
    .card-grid.grid-4,
    .card-grid.grid-auto {
        grid-template-columns: 1fr;
    }

    .card-featured {
        transform: none;
    }
}

/* Animation on scroll */
@media (prefers-reduced-motion: no-preference) {
    .card {
        opacity: 0;
        transform: translateY(30px);
        animation: cardFadeInUp 0.6s ease forwards;
    }

    .card:nth-child(1) { animation-delay: 0.1s; }
    .card:nth-child(2) { animation-delay: 0.2s; }
    .card:nth-child(3) { animation-delay: 0.3s; }
    .card:nth-child(4) { animation-delay: 0.4s; }
    .card:nth-child(5) { animation-delay: 0.5s; }
    .card:nth-child(6) { animation-delay: 0.6s; }

    @keyframes cardFadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
}

/* Accessibility improvements */
.card:focus-within {
    outline: 2px solid var(--professional-blue);
    outline-offset: 2px;
}

/* Print styles */
@media print {
    .card-grid {
        display: block;
    }

    .card {
        break-inside: avoid;
        margin-bottom: var(--space-lg);
        box-shadow: none;
        border: 1px solid #ccc;
    }
}
</style>