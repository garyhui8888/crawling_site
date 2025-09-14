<?php
/**
 * Feature Card Component
 * Usage: Define $feature_config array before including
 */

// Default configuration
$default_feature = [
    'icon' => '🚀',
    'title' => 'Feature Title',
    'description' => 'Feature description goes here.',
    'link' => '',
    'link_text' => 'Learn More',
    'class' => 'feature-card',
    'animation' => 'hover-lift',
    'icon_class' => 'feature-icon',
    'title_class' => 'feature-title',
    'description_class' => 'feature-description'
];

// Merge with provided configuration
$feature = isset($feature_config) ? array_merge($default_feature, $feature_config) : $default_feature;
?>

<div class="<?php echo htmlspecialchars($feature['class'] . ' ' . $feature['animation']); ?>"
     data-aos="fade-up">
    <div class="<?php echo htmlspecialchars($feature['icon_class']); ?>">
        <?php echo htmlspecialchars($feature['icon']); ?>
    </div>

    <h3 class="<?php echo htmlspecialchars($feature['title_class']); ?>">
        <?php echo htmlspecialchars($feature['title']); ?>
    </h3>

    <p class="<?php echo htmlspecialchars($feature['description_class']); ?>">
        <?php echo htmlspecialchars($feature['description']); ?>
    </p>

    <?php if (!empty($feature['link'])): ?>
        <a href="<?php echo htmlspecialchars($feature['link']); ?>"
           class="feature-link"
           aria-label="<?php echo htmlspecialchars($feature['link_text'] . ' - ' . $feature['title']); ?>">
            <?php echo htmlspecialchars($feature['link_text']); ?> →
        </a>
    <?php endif; ?>
</div>