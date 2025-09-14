<?php
/**
 * Lazy Loading Image Component
 * Optimized image loading with WebP support, responsive sizing, and accessibility
 * Usage: Define $image_config array before including
 */

// Default configuration
$default_image = [
    'src' => '',
    'alt' => '',
    'width' => null,
    'height' => null,
    'class' => 'lazy-image',
    'loading' => 'lazy', // 'lazy', 'eager', 'auto'
    'sizes' => '100vw',
    'srcset' => [],
    'webp_support' => true,
    'placeholder' => 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgZmlsbD0iI2YwZjBmMCIvPjx0ZXh0IGZpbGw9IiNjY2MiIHg9IjUwJSIgeT0iNTAlIiBkb21pbmFudC1iYXNlbGluZT0ibWlkZGxlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmb250LXNpemU9IjE0cHgiPkxvYWRpbmc8L3RleHQ+PC9zdmc+',
    'error_placeholder' => 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgZmlsbD0iI2Y1ZjVmNSIvPjx0ZXh0IGZpbGw9IiM5OTkiIHg9IjUwJSIgeT0iNTAlIiBkb21pbmFudC1iYXNlbGluZT0ibWlkZGxlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmb250LXNpemU9IjEycHgiPkVycm9yPC90ZXh0Pjwvc3ZnPg==',
    'container_class' => 'image-container',
    'aspect_ratio' => null, // '16/9', '4/3', '1/1', etc.
    'fade_in' => true,
    'progressive' => true, // Load low-quality placeholder first
    'progressive_quality' => 20 // Quality for progressive placeholder
];

// Merge with provided configuration
$image = isset($image_config) ? array_merge($default_image, $image_config) : $default_image;

// Generate responsive srcset if not provided
if (empty($image['srcset']) && !empty($image['src'])) {
    $image['srcset'] = generateResponsiveSrcset($image['src']);
}

// Generate WebP sources if supported
$webp_srcset = '';
if ($image['webp_support'] && !empty($image['src'])) {
    $webp_srcset = generateWebPSrcset($image['src']);
}

// Generate container classes
$container_classes = [$image['container_class']];
if ($image['aspect_ratio']) {
    $container_classes[] = 'aspect-ratio';
    $container_classes[] = 'aspect-' . str_replace('/', '-', $image['aspect_ratio']);
}
if ($image['fade_in']) {
    $container_classes[] = 'fade-in-image';
}

$container_class_string = implode(' ', $container_classes);

// Generate image classes
$image_classes = [$image['class']];
if ($image['loading'] === 'lazy') {
    $image_classes[] = 'lazy';
}
if ($image['progressive']) {
    $image_classes[] = 'progressive';
}

$image_class_string = implode(' ', $image_classes);

// Helper functions
function generateResponsiveSrcset($src) {
    $path_info = pathinfo($src);
    $base_name = $path_info['dirname'] . '/' . $path_info['filename'];
    $extension = $path_info['extension'];

    return [
        $base_name . '-320.' . $extension . ' 320w',
        $base_name . '-640.' . $extension . ' 640w',
        $base_name . '-960.' . $extension . ' 960w',
        $base_name . '-1280.' . $extension . ' 1280w',
        $base_name . '-1920.' . $extension . ' 1920w'
    ];
}

function generateWebPSrcset($src) {
    $path_info = pathinfo($src);
    $base_name = $path_info['dirname'] . '/' . $path_info['filename'];

    return [
        $base_name . '-320.webp 320w',
        $base_name . '-640.webp 640w',
        $base_name . '-960.webp 960w',
        $base_name . '-1280.webp 1280w',
        $base_name . '-1920.webp 1920w'
    ];
}
?>

<div class="<?php echo htmlspecialchars($container_class_string); ?>"
     <?php if ($image['aspect_ratio']): ?>
         style="--aspect-ratio: <?php echo htmlspecialchars($image['aspect_ratio']); ?>"
     <?php endif; ?>>

    <?php if ($image['webp_support'] && !empty($webp_srcset)): ?>
        <picture class="responsive-image">
            <!-- WebP sources for modern browsers -->
            <source type="image/webp"
                    srcset="<?php echo is_array($webp_srcset) ? implode(', ', $webp_srcset) : htmlspecialchars($webp_srcset); ?>"
                    sizes="<?php echo htmlspecialchars($image['sizes']); ?>">

            <!-- Fallback for browsers that don't support WebP -->
            <source type="image/<?php echo pathinfo($image['src'], PATHINFO_EXTENSION); ?>"
                    srcset="<?php echo is_array($image['srcset']) ? implode(', ', $image['srcset']) : htmlspecialchars($image['srcset']); ?>"
                    sizes="<?php echo htmlspecialchars($image['sizes']); ?>">

            <img class="<?php echo htmlspecialchars($image_class_string); ?>"
                 src="<?php echo htmlspecialchars($image['placeholder']); ?>"
                 data-src="<?php echo htmlspecialchars($image['src']); ?>"
                 alt="<?php echo htmlspecialchars($image['alt']); ?>"
                 <?php if ($image['width']): ?>width="<?php echo intval($image['width']); ?>"<?php endif; ?>
                 <?php if ($image['height']): ?>height="<?php echo intval($image['height']); ?>"<?php endif; ?>
                 loading="<?php echo htmlspecialchars($image['loading']); ?>"
                 decoding="async"
                 data-error-src="<?php echo htmlspecialchars($image['error_placeholder']); ?>"
                 onload="this.classList.add('loaded')"
                 onerror="this.src=this.dataset.errorSrc; this.classList.add('error')">
        </picture>
    <?php else: ?>
        <img class="<?php echo htmlspecialchars($image_class_string); ?>"
             src="<?php echo $image['loading'] === 'lazy' ? htmlspecialchars($image['placeholder']) : htmlspecialchars($image['src']); ?>"
             <?php if ($image['loading'] === 'lazy'): ?>
                 data-src="<?php echo htmlspecialchars($image['src']); ?>"
             <?php endif; ?>
             <?php if (!empty($image['srcset'])): ?>
                 srcset="<?php echo is_array($image['srcset']) ? implode(', ', $image['srcset']) : htmlspecialchars($image['srcset']); ?>"
             <?php endif; ?>
             sizes="<?php echo htmlspecialchars($image['sizes']); ?>"
             alt="<?php echo htmlspecialchars($image['alt']); ?>"
             <?php if ($image['width']): ?>width="<?php echo intval($image['width']); ?>"<?php endif; ?>
             <?php if ($image['height']): ?>height="<?php echo intval($image['height']); ?>"<?php endif; ?>
             loading="<?php echo htmlspecialchars($image['loading']); ?>"
             decoding="async"
             data-error-src="<?php echo htmlspecialchars($image['error_placeholder']); ?>"
             onload="this.classList.add('loaded')"
             onerror="this.src=this.dataset.errorSrc; this.classList.add('error')">
    <?php endif; ?>

    <!-- Loading spinner -->
    <div class="image-loading-overlay">
        <div class="image-spinner"></div>
    </div>

    <!-- Progressive enhancement for very slow connections -->
    <?php if ($image['progressive'] && !empty($image['src'])): ?>
        <canvas class="progressive-canvas" style="display: none;"></canvas>
    <?php endif; ?>
</div>

<style>
/* Lazy Image Component Styles */
.image-container {
    position: relative;
    display: block;
    overflow: hidden;
    background: #f5f5f5;
    border-radius: var(--border-radius, 8px);
}

.image-container.aspect-ratio {
    width: 100%;
    position: relative;
}

.image-container.aspect-ratio::before {
    content: '';
    display: block;
    padding-bottom: calc(100% / (var(--aspect-ratio, 1)));
}

.image-container.aspect-ratio img,
.image-container.aspect-ratio picture {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Common aspect ratios */
.aspect-16-9::before { padding-bottom: 56.25%; }
.aspect-4-3::before { padding-bottom: 75%; }
.aspect-3-2::before { padding-bottom: 66.67%; }
.aspect-1-1::before { padding-bottom: 100%; }

.responsive-image {
    display: block;
    width: 100%;
    height: 100%;
}

.lazy-image {
    width: 100%;
    height: auto;
    transition: opacity 0.3s ease, filter 0.3s ease;
    opacity: 0;
    filter: blur(5px);
    will-change: opacity, filter;
}

.lazy-image.loaded {
    opacity: 1;
    filter: none;
}

.lazy-image.error {
    opacity: 0.8;
    filter: grayscale(100%);
}

.fade-in-image .lazy-image {
    animation: fadeInImage 0.6s ease-out forwards;
}

.progressive .lazy-image {
    filter: blur(10px);
    transition: filter 0.8s ease;
}

.progressive .lazy-image.loaded {
    filter: none;
}

.image-loading-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.9);
    opacity: 1;
    transition: opacity 0.3s ease;
    pointer-events: none;
}

.lazy-image.loaded + .image-loading-overlay,
.lazy-image.error + .image-loading-overlay {
    opacity: 0;
}

.image-spinner {
    width: 24px;
    height: 24px;
    border: 2px solid #f0f0f0;
    border-top: 2px solid #3b82f6;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

.progressive-canvas {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.5;
    filter: blur(2px);
    transition: opacity 0.3s ease;
}

.progressive-canvas.hidden {
    opacity: 0;
}

/* Performance optimizations */
.lazy-image {
    transform: translateZ(0);
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
}

/* Reduced motion support */
@media (prefers-reduced-motion: reduce) {
    .lazy-image {
        transition: none;
        animation: none;
    }

    .fade-in-image .lazy-image {
        animation: none;
        opacity: 1;
        filter: none;
    }

    .progressive .lazy-image {
        filter: none;
        transition: none;
    }
}

/* Animations */
@keyframes fadeInImage {
    from {
        opacity: 0;
        transform: scale(1.02);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* High contrast mode support */
@media (prefers-contrast: high) {
    .image-container {
        border: 1px solid;
    }

    .lazy-image.error {
        filter: grayscale(100%) contrast(150%);
    }
}

/* Print styles */
@media print {
    .image-loading-overlay,
    .image-spinner {
        display: none;
    }

    .lazy-image {
        opacity: 1;
        filter: none;
    }
}

/* Responsive design */
@media (max-width: 768px) {
    .image-container {
        border-radius: 4px;
    }

    .image-spinner {
        width: 20px;
        height: 20px;
    }
}
</style>

<script>
// Enhanced image lazy loading with intersection observer
document.addEventListener('DOMContentLoaded', function() {
    const imageObserverOptions = {
        threshold: 0.1,
        rootMargin: '50px 0px'
    };

    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                const src = img.dataset.src;

                if (src) {
                    // Progressive enhancement for slow connections
                    if (img.classList.contains('progressive')) {
                        loadProgressively(img, src);
                    } else {
                        img.src = src;
                    }

                    img.classList.remove('lazy');
                    observer.unobserve(img);
                }
            }
        });
    }, imageObserverOptions);

    // Observe all lazy images
    document.querySelectorAll('.lazy').forEach(img => {
        imageObserver.observe(img);
    });

    // Progressive loading function
    function loadProgressively(img, src) {
        if (img.classList.contains('progressive')) {
            // Load a low-quality version first if available
            const lowQualitySrc = src.replace(/\.(jpg|jpeg|png)$/, '-low.$1');

            const lowQualityImg = new Image();
            lowQualityImg.onload = () => {
                img.src = lowQualitySrc;
                img.style.filter = 'blur(5px)';

                // Then load the full quality version
                const fullQualityImg = new Image();
                fullQualityImg.onload = () => {
                    img.src = src;
                    img.style.filter = 'none';
                };
                fullQualityImg.src = src;
            };

            lowQualityImg.onerror = () => {
                // Fallback to regular loading
                img.src = src;
            };

            lowQualityImg.src = lowQualitySrc;
        } else {
            img.src = src;
        }
    }

    // WebP support detection
    function supportsWebP() {
        const canvas = document.createElement('canvas');
        canvas.width = 1;
        canvas.height = 1;
        return canvas.toDataURL('image/webp').indexOf('data:image/webp') === 0;
    }

    // Add WebP support class to body
    if (supportsWebP()) {
        document.body.classList.add('webp-support');
    }
});
</script>