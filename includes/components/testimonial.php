<?php
/**
 * Testimonial Component
 * Usage: Define $testimonial_config array before including
 */

// Default configuration
$default_testimonial = [
    'quote' => 'This is a default testimonial quote.',
    'author' => 'John Doe',
    'title' => 'CEO',
    'company' => 'Company Name',
    'avatar' => '',
    'rating' => 5,
    'class' => 'testimonial-card',
    'animation' => 'scroll-reveal',
    'layout' => 'card' // 'card', 'quote', 'minimal'
];

// Merge with provided configuration
$testimonial = isset($testimonial_config) ? array_merge($default_testimonial, $testimonial_config) : $default_testimonial;

// Generate star rating HTML
$stars = '';
for ($i = 1; $i <= 5; $i++) {
    $stars .= $i <= $testimonial['rating'] ? '⭐' : '☆';
}
?>

<div class="<?php echo htmlspecialchars($testimonial['class'] . ' ' . $testimonial['animation']); ?>"
     data-aos="fade-up">

    <?php if ($testimonial['layout'] === 'quote'): ?>
        <div class="testimonial-quote-layout">
            <div class="quote-mark">"</div>
            <blockquote class="testimonial-quote">
                <?php echo htmlspecialchars($testimonial['quote']); ?>
            </blockquote>
            <div class="testimonial-author">
                <?php if (!empty($testimonial['avatar'])): ?>
                    <img src="<?php echo htmlspecialchars($testimonial['avatar']); ?>"
                         alt="<?php echo htmlspecialchars($testimonial['author']); ?>"
                         class="author-avatar"
                         loading="lazy">
                <?php endif; ?>
                <div class="author-info">
                    <div class="author-name"><?php echo htmlspecialchars($testimonial['author']); ?></div>
                    <div class="author-title">
                        <?php echo htmlspecialchars($testimonial['title']); ?>
                        <?php if (!empty($testimonial['company'])): ?>
                            at <?php echo htmlspecialchars($testimonial['company']); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    <?php elseif ($testimonial['layout'] === 'minimal'): ?>
        <div class="testimonial-minimal-layout">
            <div class="testimonial-rating"><?php echo $stars; ?></div>
            <p class="testimonial-quote">
                "<?php echo htmlspecialchars($testimonial['quote']); ?>"
            </p>
            <div class="testimonial-author">
                <strong><?php echo htmlspecialchars($testimonial['author']); ?></strong>
                <span class="author-title">
                    <?php echo htmlspecialchars($testimonial['title']); ?>,
                    <?php echo htmlspecialchars($testimonial['company']); ?>
                </span>
            </div>
        </div>

    <?php else: // Default card layout ?>
        <div class="testimonial-card-layout">
            <div class="card-header">
                <div class="testimonial-rating"><?php echo $stars; ?></div>
            </div>

            <div class="card-body">
                <blockquote class="testimonial-quote">
                    "<?php echo htmlspecialchars($testimonial['quote']); ?>"
                </blockquote>
            </div>

            <div class="card-footer">
                <div class="testimonial-author">
                    <?php if (!empty($testimonial['avatar'])): ?>
                        <img src="<?php echo htmlspecialchars($testimonial['avatar']); ?>"
                             alt="<?php echo htmlspecialchars($testimonial['author']); ?>"
                             class="author-avatar"
                             loading="lazy">
                    <?php else: ?>
                        <div class="author-avatar-placeholder">
                            <?php echo strtoupper(substr($testimonial['author'], 0, 1)); ?>
                        </div>
                    <?php endif; ?>

                    <div class="author-info">
                        <div class="author-name"><?php echo htmlspecialchars($testimonial['author']); ?></div>
                        <div class="author-title">
                            <?php echo htmlspecialchars($testimonial['title']); ?>
                            <?php if (!empty($testimonial['company'])): ?>
                                <br><span class="company-name"><?php echo htmlspecialchars($testimonial['company']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
/* Testimonial Component Styles */
.testimonial-card {
    background: var(--bg-light);
    border-radius: var(--border-radius-lg);
    padding: 2rem;
    box-shadow: var(--shadow-card);
    border: 1px solid var(--border-light);
    transition: all var(--transition-normal);
    height: 100%;
}

.testimonial-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-soft);
}

.testimonial-quote {
    font-size: var(--font-size-lg);
    line-height: 1.6;
    color: var(--text-secondary);
    font-style: italic;
    margin-bottom: 1.5rem;
}

.testimonial-rating {
    font-size: 1.2rem;
    margin-bottom: 1rem;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.author-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}

.author-avatar-placeholder {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--professional-blue);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1.2rem;
}

.author-name {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.author-title {
    font-size: var(--font-size-sm);
    color: var(--text-muted);
}

.company-name {
    color: var(--professional-blue);
    font-weight: 500;
}

/* Quote layout specific */
.testimonial-quote-layout {
    text-align: center;
}

.quote-mark {
    font-size: 4rem;
    color: var(--professional-blue);
    opacity: 0.3;
    line-height: 1;
}

/* Minimal layout specific */
.testimonial-minimal-layout {
    padding: 1.5rem;
    border-left: 4px solid var(--professional-blue);
    background: var(--bg-gray);
}

.testimonial-minimal-layout .testimonial-author {
    flex-direction: column;
    align-items: flex-start;
    gap: 0.25rem;
}

/* Responsive */
@media (max-width: 768px) {
    .testimonial-card {
        padding: 1.5rem;
    }

    .testimonial-author {
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
    }

    .author-avatar,
    .author-avatar-placeholder {
        width: 40px;
        height: 40px;
    }
}
</style>