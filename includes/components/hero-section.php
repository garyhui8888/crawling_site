<?php
/**
 * Reusable Hero Section Component
 * Usage: include this file and define $hero_config array
 */

// Default configuration
$default_hero = [
    'title' => 'Default Hero Title',
    'subtitle' => 'Default hero subtitle text',
    'cta_text' => 'Get Started',
    'cta_link' => '#',
    'background_class' => 'bg-gradient-primary',
    'text_class' => 'text-light',
    'show_particles' => false,
    'show_stats' => false,
    'stats' => []
];

// Merge with provided configuration
$hero = isset($hero_config) ? array_merge($default_hero, $hero_config) : $default_hero;
?>

<section class="hero <?php echo htmlspecialchars($hero['background_class']); ?>" id="hero">
    <?php if ($hero['show_particles']): ?>
        <div id="particles-js" class="particles-container"></div>
    <?php endif; ?>

    <div class="hero-content">
        <div class="container">
            <div class="hero-text text-center">
                <h1 class="hero-title <?php echo htmlspecialchars($hero['text_class']); ?> fade-in-up">
                    <?php echo htmlspecialchars($hero['title']); ?>
                </h1>

                <?php if (!empty($hero['subtitle'])): ?>
                    <p class="hero-subtitle <?php echo htmlspecialchars($hero['text_class']); ?> fade-in-up">
                        <?php echo htmlspecialchars($hero['subtitle']); ?>
                    </p>
                <?php endif; ?>

                <?php if (!empty($hero['features']) && is_array($hero['features'])): ?>
                    <ul class="hero-features fade-in-up">
                        <?php foreach ($hero['features'] as $feature): ?>
                            <li class="<?php echo htmlspecialchars($hero['text_class']); ?>">
                                ✓ <?php echo htmlspecialchars($feature); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <div class="hero-cta fade-in-up">
                    <a href="<?php echo htmlspecialchars($hero['cta_link']); ?>"
                       class="btn btn-primary btn-lg"
                       aria-label="<?php echo htmlspecialchars($hero['cta_text']); ?>">
                        <?php echo htmlspecialchars($hero['cta_text']); ?>
                    </a>

                    <?php if (!empty($hero['secondary_cta'])): ?>
                        <a href="<?php echo htmlspecialchars($hero['secondary_cta']['link']); ?>"
                           class="btn btn-secondary btn-lg ml-3"
                           aria-label="<?php echo htmlspecialchars($hero['secondary_cta']['text']); ?>">
                            <?php echo htmlspecialchars($hero['secondary_cta']['text']); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($hero['show_stats'] && !empty($hero['stats'])): ?>
                <div class="hero-stats fade-in-up">
                    <div class="stats-grid">
                        <?php foreach ($hero['stats'] as $stat): ?>
                            <div class="stat-item">
                                <div class="stat-number <?php echo htmlspecialchars($hero['text_class']); ?>"
                                     data-target="<?php echo htmlspecialchars($stat['number']); ?>">
                                    <?php echo htmlspecialchars($stat['number']); ?>
                                </div>
                                <div class="stat-label <?php echo htmlspecialchars($hero['text_class']); ?>">
                                    <?php echo htmlspecialchars($stat['label']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
/* Hero Section Styles */
.hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding: 2rem 0;
}

.hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
}

.hero-title {
    font-size: clamp(2.5rem, 5vw, 4.5rem);
    font-weight: 700;
    line-height: 1.1;
    margin-bottom: 1.5rem;
}

.hero-subtitle {
    font-size: clamp(1.125rem, 2vw, 1.5rem);
    margin-bottom: 2rem;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
    opacity: 0.9;
}

.hero-features {
    list-style: none;
    padding: 0;
    margin: 2rem 0;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 1rem;
}

.hero-features li {
    background: rgba(255, 255, 255, 0.1);
    padding: 0.5rem 1rem;
    border-radius: var(--border-radius);
    font-weight: 500;
}

.hero-cta {
    margin-top: 2.5rem;
}

.hero-cta .btn {
    margin: 0.5rem;
}

.hero-stats {
    margin-top: 4rem;
    padding-top: 3rem;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 2rem;
    max-width: 600px;
    margin: 0 auto;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: clamp(2rem, 3vw, 3rem);
    font-weight: 700;
    display: block;
    line-height: 1;
}

.stat-label {
    font-size: 0.875rem;
    opacity: 0.8;
    margin-top: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.particles-container {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .hero {
        min-height: 80vh;
        padding: 1rem 0;
    }

    .hero-title {
        margin-bottom: 1rem;
    }

    .hero-subtitle {
        margin-bottom: 1.5rem;
    }

    .hero-features {
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }

    .hero-cta .btn {
        display: block;
        margin: 0.5rem auto;
        width: 100%;
        max-width: 300px;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>