<?php
/**
 * Stats Counter Component
 * Animated counters with customizable styling
 * Usage: Define $stats_config array before including
 */

// Default configuration
$default_stats = [
    'stats' => [
        ['number' => '100', 'label' => 'Statistic', 'suffix' => '+'],
        ['number' => '50', 'label' => 'Another Stat', 'suffix' => '%'],
        ['number' => '25', 'label' => 'More Stats', 'suffix' => 'M+']
    ],
    'title' => '',
    'subtitle' => '',
    'layout' => 'grid', // 'grid', 'inline', 'vertical'
    'columns' => 4, // for grid layout
    'class' => 'stats-section',
    'animation' => 'scroll-reveal',
    'counter_animation' => true
];

// Merge with provided configuration
$stats = isset($stats_config) ? array_merge($default_stats, $stats_config) : $default_stats;

// Generate grid classes based on column count
$grid_class = 'grid-' . $stats['columns'];
if (count($stats['stats']) < $stats['columns']) {
    $grid_class = 'grid-' . count($stats['stats']);
}
?>

<div class="<?php echo htmlspecialchars($stats['class'] . ' ' . $stats['animation']); ?>"
     data-aos="fade-up">

    <?php if (!empty($stats['title']) || !empty($stats['subtitle'])): ?>
        <div class="stats-header text-center mb-4">
            <?php if (!empty($stats['title'])): ?>
                <h2 class="section-title"><?php echo htmlspecialchars($stats['title']); ?></h2>
            <?php endif; ?>

            <?php if (!empty($stats['subtitle'])): ?>
                <p class="section-subtitle"><?php echo htmlspecialchars($stats['subtitle']); ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="stats-container <?php echo $stats['layout'] === 'grid' ? "stats-grid $grid_class" : "stats-{$stats['layout']}"; ?>">
        <?php foreach ($stats['stats'] as $index => $stat): ?>
            <div class="stat-item"
                 data-aos="fade-up"
                 data-aos-delay="<?php echo $index * 100; ?>">

                <div class="stat-number-wrapper">
                    <span class="stat-number <?php echo $stats['counter_animation'] ? 'counter-animate' : ''; ?>"
                          data-target="<?php echo htmlspecialchars($stat['number']); ?>">
                        <?php echo $stats['counter_animation'] ? '0' : htmlspecialchars($stat['number']); ?>
                    </span>
                    <?php if (!empty($stat['suffix'])): ?>
                        <span class="stat-suffix"><?php echo htmlspecialchars($stat['suffix']); ?></span>
                    <?php endif; ?>
                </div>

                <div class="stat-label">
                    <?php echo htmlspecialchars($stat['label']); ?>
                </div>

                <?php if (!empty($stat['description'])): ?>
                    <div class="stat-description">
                        <?php echo htmlspecialchars($stat['description']); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
/* Stats Counter Component Styles */
.stats-section {
    padding: 3rem 0;
}

.stats-grid {
    display: grid;
    gap: 2rem;
    justify-items: center;
}

.stats-grid.grid-2 {
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
}

.stats-grid.grid-3 {
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
}

.stats-grid.grid-4 {
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
}

.stats-inline {
    display: flex;
    justify-content: space-around;
    align-items: center;
    flex-wrap: wrap;
    gap: 2rem;
}

.stats-vertical .stat-item {
    text-align: left;
    padding: 1rem 0;
    border-bottom: 1px solid var(--border-light);
}

.stats-vertical .stat-item:last-child {
    border-bottom: none;
}

.stat-item {
    text-align: center;
    padding: 1rem;
    min-width: 120px;
}

.stat-number-wrapper {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 0.25rem;
    margin-bottom: 0.5rem;
}

.stat-number {
    font-size: clamp(2rem, 4vw, 3.5rem);
    font-weight: 700;
    color: var(--professional-blue);
    line-height: 1;
    display: block;
}

.stat-suffix {
    font-size: clamp(1.2rem, 2vw, 1.8rem);
    font-weight: 600;
    color: var(--professional-navy);
}

.stat-label {
    font-size: var(--font-size-base);
    font-weight: 600;
    color: var(--text-primary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.25rem;
}

.stat-description {
    font-size: var(--font-size-sm);
    color: var(--text-secondary);
    line-height: 1.4;
}

/* Animation variations */
.stat-item.pulse-on-scroll {
    transition: all var(--transition-normal);
}

.stat-item.pulse-on-scroll.in-view {
    animation: pulse 0.6s ease-in-out;
}

/* Dark theme support */
body.homepage .stats-section .stat-number {
    color: var(--text-light);
}

body.homepage .stats-section .stat-suffix {
    color: var(--professional-blue);
}

body.homepage .stats-section .stat-label {
    color: var(--text-light);
}

/* Responsive design */
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .stats-inline {
        flex-direction: column;
        gap: 1.5rem;
    }

    .stat-number {
        font-size: 2.5rem;
    }

    .stat-suffix {
        font-size: 1.4rem;
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .stat-item {
        padding: 0.5rem;
    }
}

/* Counter animation */
.counter-animate {
    transition: all 0.3s ease;
}
</style>

<script>
// Counter animation functionality
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.counter-animate');
    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px 0px -50px 0px'
    };

    const animateCounter = (counter) => {
        const target = parseInt(counter.dataset.target);
        const duration = 2000; // 2 seconds
        const increment = target / (duration / 16); // 60fps
        let current = 0;

        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            counter.textContent = Math.floor(current);
        }, 16);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    counters.forEach(counter => {
        observer.observe(counter);
    });
});
</script>