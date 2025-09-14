<?php
/**
 * Section Wrapper Component
 * Provides consistent section styling with background patterns and animations
 * Usage: Define $section_config array before including
 */

// Default configuration
$default_section = [
    'id' => '',
    'class' => 'section',
    'background' => 'bg-light', // bg-light, bg-dark, bg-gradient-primary, etc.
    'pattern' => false, // true for background pattern
    'padding' => 'section', // section, section-lg, section-xl
    'container' => true, // wrap in container
    'animation' => 'scroll-reveal', // scroll-reveal, fade-in-up, etc.
    'title' => '',
    'subtitle' => '',
    'title_class' => 'section-title',
    'subtitle_class' => 'section-subtitle'
];

// Merge with provided configuration
$section = isset($section_config) ? array_merge($default_section, $section_config) : $default_section;

// Generate classes
$section_classes = [];
$section_classes[] = $section['padding'];
$section_classes[] = $section['background'];
if ($section['pattern']) $section_classes[] = 'bg-pattern';
if ($section['animation']) $section_classes[] = $section['animation'];
if (!empty($section['class'])) $section_classes[] = $section['class'];

$section_class_string = implode(' ', array_filter($section_classes));
?>

<section <?php if ($section['id']): ?>id="<?php echo htmlspecialchars($section['id']); ?>"<?php endif; ?>
         class="<?php echo htmlspecialchars($section_class_string); ?>"
         <?php if ($section['animation']): ?>data-aos="fade-up"<?php endif; ?>>

    <?php if ($section['container']): ?><div class="container"><?php endif; ?>

    <?php if (!empty($section['title']) || !empty($section['subtitle'])): ?>
        <div class="section-header text-center mb-6">
            <?php if (!empty($section['title'])): ?>
                <h2 class="<?php echo htmlspecialchars($section['title_class']); ?>">
                    <?php echo htmlspecialchars($section['title']); ?>
                </h2>
            <?php endif; ?>

            <?php if (!empty($section['subtitle'])): ?>
                <p class="<?php echo htmlspecialchars($section['subtitle_class']); ?>">
                    <?php echo htmlspecialchars($section['subtitle']); ?>
                </p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Section content will be inserted here by the calling page -->
    <div class="section-content">
        <?php if (isset($section_content)): ?>
            <?php echo $section_content; ?>
        <?php endif; ?>
    </div>

    <?php if ($section['container']): ?></div><?php endif; ?>
</section>