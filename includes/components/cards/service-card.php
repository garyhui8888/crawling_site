<?php
/**
 * Service Card Component
 * Individual card for services grid
 */
?>

<div class="service-card-content" role="article" tabindex="0">
    <?php if (isset($card['icon'])): ?>
        <div class="service-icon" aria-hidden="true">
            <?= $card['icon'] ?>
        </div>
    <?php endif; ?>

    <div class="service-info">
        <h3 class="service-title">
            <?= htmlspecialchars($card['title']) ?>
        </h3>

        <?php if (isset($card['description'])): ?>
            <p class="service-description">
                <?= htmlspecialchars($card['description']) ?>
            </p>
        <?php endif; ?>

        <?php if (isset($card['metrics']) && is_array($card['metrics'])): ?>
            <div class="service-metrics" role="list" aria-label="Service Metrics">
                <?php foreach ($card['metrics'] as $metric): ?>
                    <span class="service-metric" role="listitem">
                        <?= htmlspecialchars($metric) ?>
                    </span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($card['link'])): ?>
            <div class="service-actions">
                <a href="<?= htmlspecialchars($card['link']['url']) ?>"
                   class="service-link btn btn-outline btn-sm"
                   <?= isset($card['link']['target']) ? 'target="' . htmlspecialchars($card['link']['target']) . '"' : '' ?>
                   aria-label="Learn more about <?= htmlspecialchars($card['title']) ?>">
                    <?= htmlspecialchars($card['link']['text'] ?? 'Learn More') ?>
                    <span class="btn-icon" aria-hidden="true">→</span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* Service Card Specific Styles */
.card-service {
    padding: var(--space-2xl);
    text-align: center;
    position: relative;
    min-height: 300px;
    display: flex;
    flex-direction: column;
}

.card-service::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--primary-gradient);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}

.card-service:hover::before {
    transform: scaleX(1);
}

.service-card-content {
    display: flex;
    flex-direction: column;
    height: 100%;
    text-align: center;
}

.service-icon {
    font-size: 4rem;
    margin-bottom: var(--space-lg);
    display: inline-block;
    line-height: 1;
}

.service-info {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.service-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: var(--space-md);
    color: var(--text-primary);
    line-height: 1.3;
}

.service-description {
    color: var(--text-secondary);
    line-height: 1.6;
    margin-bottom: var(--space-lg);
    flex-grow: 1;
}

.service-metrics {
    display: flex;
    flex-wrap: wrap;
    gap: var(--space-sm);
    justify-content: center;
    margin-bottom: var(--space-lg);
}

.service-metric {
    background: rgba(102, 126, 234, 0.1);
    color: var(--professional-blue);
    padding: var(--space-xs) var(--space-sm);
    border-radius: 20px;
    font-size: var(--text-sm);
    font-weight: 600;
    white-space: nowrap;
}

.service-actions {
    margin-top: auto;
}

.service-link {
    width: 100%;
    justify-content: center;
}

/* Dark theme adjustments */
body.homepage .section-dark .card-service,
body.homepage .section-gradient-blue .card-service,
body.homepage .section-gradient-red .card-service {
    color: white;
}

body.homepage .section-dark .service-title,
body.homepage .section-gradient-blue .service-title,
body.homepage .section-gradient-red .service-title {
    color: white;
}

body.homepage .section-dark .service-description,
body.homepage .section-gradient-blue .service-description,
body.homepage .section-gradient-red .service-description {
    color: rgba(255, 255, 255, 0.8);
}

body.homepage .section-dark .service-metric,
body.homepage .section-gradient-blue .service-metric,
body.homepage .section-gradient-red .service-metric {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}

/* Hover animations */
.card-service:hover .service-icon {
    transform: scale(1.1);
    transition: transform 0.3s ease;
}

/* Accessibility */
.service-card-content:focus {
    outline: 2px solid var(--professional-blue);
    outline-offset: -2px;
    border-radius: inherit;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-service {
        padding: var(--space-xl);
        min-height: 250px;
    }

    .service-icon {
        font-size: 3rem;
        margin-bottom: var(--space-md);
    }

    .service-title {
        font-size: 1.3rem;
    }

    .service-metrics {
        margin-bottom: var(--space-md);
    }
}

@media (max-width: 480px) {
    .card-service {
        padding: var(--space-lg);
    }

    .service-metrics {
        flex-direction: column;
        align-items: center;
    }
}
</style>