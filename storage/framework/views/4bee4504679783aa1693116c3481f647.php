<?php $__env->startSection("title", $page->meta_title_ar ?? $page->title_ar . " - Style Masr"); ?>
<?php $__env->startSection("description", $page->meta_description_ar ?? $page->description_ar ?? ""); ?>

<?php
    // Parse content: convert ## headings, bullet points, bold text into HTML
    $rawContent = $page->content_ar ?? $page->content ?? "";
    $lines = explode("\n", $rawContent);
    $sections = [];
    $currentBody = [];
    $introBody = [];
    $inIntro = true;
    $tocItems = [];

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '') {
            if (!empty($currentBody)) $currentBody[] = '';
            if ($inIntro && !empty($introBody)) $introBody[] = '';
            continue;
        }
        if (str_starts_with($trimmed, '## ')) {
            if (!empty($currentBody) || !$inIntro) {
                $sections[] = ['heading' => $currentHeading ?? '', 'slug' => $currentSlug ?? '', 'body' => $currentBody];
            }
            $currentHeading = trim(substr($trimmed, 3));
            $currentSlug = \Illuminate\Support\Str::slug($currentHeading);
            $tocItems[] = ['title' => $currentHeading, 'slug' => $currentSlug];
            $currentBody = [];
            $inIntro = false;
        } else {
            if ($inIntro) {
                $introBody[] = $trimmed;
            } else {
                $currentBody[] = $trimmed;
            }
        }
    }
    if (!empty($currentBody)) {
        $sections[] = ['heading' => $currentHeading, 'slug' => $currentSlug, 'body' => $currentBody];
    }

    // Render a body array into HTML
    $renderBody = function($bodyLines) {
        $html = '';
        $inList = false;
        foreach ($bodyLines as $line) {
            if ($line === '') {
                if ($inList) { $html .= "</ul>\n"; $inList = false; }
                continue;
            }
            // Bullet point
            if (str_starts_with($line, '- ')) {
                if (!$inList) { $html .= "<ul class=\"legal-list\">\n"; $inList = true; }
                $item = trim(substr($line, 2));
                // Bold **text:**
                $item = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', e($item));
                $html .= "<li>{$item}</li>\n";
            } else {
                if ($inList) { $html .= "</ul>\n"; $inList = false; }
                $escaped = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', e($line));
                $html .= "<p>{$escaped}</p>\n";
            }
        }
        if ($inList) $html .= "</ul>\n";
        return $html;
    };

    // Determine page icon and accent
    $pageType = $page->type ?? 'custom';
    $icons = [
        'privacy' => 'fa-shield-halved',
        'terms' => 'fa-file-contract',
        'refund' => 'fa-rotate-left',
        'shipping' => 'fa-truck',
        'about' => 'fa-store',
        'faq' => 'fa-circle-question',
        'contact' => 'fa-headset',
        'custom' => 'fa-file-lines',
    ];
    $pageIcon = $icons[$pageType] ?? 'fa-file-lines';

    // Extract last updated date from content
    $lastUpdated = '';
    if (preg_match('/(?:آخر تحديث|Last updated)[:\s]+(\d{4}-\d{2}-\d{2})/i', $rawContent, $m)) {
        $lastUpdated = $m[1];
    }
?>

<?php $__env->startSection("content"); ?>
<div class="legal-page-wrapper" style="background: linear-gradient(180deg, var(--gold-light) 0%, #FFFFFF 400px);">

    
    <div class="legal-hero" style="background: linear-gradient(135deg, #1A1A1A 0%, #2D2D2D 100%);">
        <div class="legal-hero-pattern"></div>
        <div class="legal-hero-content">
            <div class="legal-hero-icon" style="background: linear-gradient(135deg, var(--gold) 0%, var(--gold-hover) 100%);">
                <i class="fa-solid <?php echo e($pageIcon); ?>"></i>
            </div>
            <h1 class="legal-hero-title"><?php echo e($page->title_ar ?? $page->title); ?></h1>
            <?php if($lastUpdated): ?>
            <div class="legal-hero-meta">
                <i class="fa-regular fa-clock"></i>
                <span>آخر تحديث: <?php echo e($lastUpdated); ?></span>
            </div>
            <?php endif; ?>
        </div>
        <div class="legal-hero-wave">
            <svg viewBox="0 0 1440 80" fill="none" preserveAspectRatio="none">
                <path d="M0 80L60 70C120 60 240 40 360 35C480 30 600 40 720 45C840 50 960 50 1080 45C1200 40 1320 30 1380 25L1440 20V80H0Z" fill="#FFFFFF"/>
            </svg>
        </div>
    </div>

    
    <div class="legal-container">
        <div class="legal-layout">

            
            <?php if(!empty($tocItems)): ?>
            <aside class="legal-toc">
                <div class="legal-toc-inner">
                    <h3 class="legal-toc-title">
                        <i class="fa-solid fa-list-ul"></i>
                        <span>المحتويات</span>
                    </h3>
                    <nav class="legal-toc-nav">
                        <?php $__currentLoopData = $tocItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="#<?php echo e($item['slug']); ?>" class="legal-toc-link" data-slug="<?php echo e($item['slug']); ?>">
                            <span class="legal-toc-number"><?php echo e($loop->iteration); ?></span>
                            <span class="legal-toc-text"><?php echo e($item['title']); ?></span>
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </nav>
                    <button class="legal-print-btn" onclick="window.print()">
                        <i class="fa-solid fa-print"></i>
                        <span>طباعة الصفحة</span>
                    </button>
                </div>
            </aside>
            <?php endif; ?>

            
            <article class="legal-content">

                <?php if(!empty($introBody)): ?>
                <div class="legal-intro">
                    <?php echo $renderBody($introBody); ?>

                </div>
                <?php endif; ?>

                <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <section id="<?php echo e($section['slug']); ?>" class="legal-section">
                    <div class="legal-section-header">
                        <span class="legal-section-icon">
                            <i class="fa-solid fa-chevron-<?php echo e(app()->getLocale() == 'en' ? 'right' : 'left'); ?>"></i>
                        </span>
                        <h2 class="legal-section-title"><?php echo e($section['heading']); ?></h2>
                    </div>
                    <div class="legal-section-body">
                        <?php echo $renderBody($section['body']); ?>

                    </div>
                </section>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <div class="legal-contact-card">
                    <div class="legal-contact-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div class="legal-contact-text">
                        <h4>لديك أسئلة؟</h4>
                        <p>فريق خدمة العملاء جاهز لمساعدتك</p>
                    </div>
                    <div class="legal-contact-actions">
                        <a href="mailto:info@stylemasr.com" class="legal-contact-btn">
                            <i class="fa-solid fa-envelope"></i>
                            <span>راسلنا</span>
                        </a>
                        <a href="tel:01234567890" class="legal-contact-btn legal-contact-btn-outline">
                            <i class="fa-solid fa-phone"></i>
                            <span>اتصل بنا</span>
                        </a>
                    </div>
                </div>

            </article>
        </div>
    </div>

    
    <button id="legalBackToTop" class="legal-back-to-top" aria-label="العودة للأعلى">
        <i class="fa-solid fa-arrow-up"></i>
    </button>
</div>

<style>
/* === Legal Page Styles === */
.legal-page-wrapper { min-height: 100vh; padding-bottom: 3rem; }

/* Hero */
.legal-hero {
    position: relative;
    padding: 3.5rem 1.5rem 5rem;
    overflow: hidden;
    margin-top: -8px;
}
.legal-hero-pattern {
    position: absolute; inset: 0;
    background-image: radial-gradient(circle at 20% 50%, rgba(201,168,76,0.08) 0%, transparent 50%),
                      radial-gradient(circle at 80% 20%, rgba(201,168,76,0.06) 0%, transparent 40%);
    pointer-events: none;
}
.legal-hero-content {
    position: relative;
    max-width: 768px;
    margin: 0 auto;
    text-align: center;
}
.legal-hero-icon {
    width: 72px; height: 72px;
    border-radius: 20px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 1.25rem;
    font-size: 1.75rem;
    color: #fff;
    box-shadow: 0 8px 32px rgba(201,168,76,0.3);
}
.legal-hero-title {
    font-size: 1.75rem;
    font-weight: 900;
    color: #fff;
    margin: 0 0 0.75rem;
    line-height: 1.3;
}
.legal-hero-meta {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: rgba(255,255,255,0.6);
    font-size: 0.875rem;
    background: rgba(255,255,255,0.08);
    padding: 0.4rem 1rem;
    border-radius: 999px;
    border: 1px solid rgba(255,255,255,0.1);
}
.legal-hero-wave {
    position: absolute;
    bottom: -1px; left: 0; right: 0;
    line-height: 0;
}
.legal-hero-wave svg {
    width: 100%; height: 60px;
}

/* Container & Layout */
.legal-container {
    max-width: 1100px;
    margin: -2rem auto 0;
    padding: 0 1rem;
    position: relative;
    z-index: 2;
}
.legal-layout {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
}
@media (min-width: 1024px) {
    .legal-layout {
        grid-template-columns: 260px 1fr;
        gap: 2.5rem;
    }
}

/* Table of Contents */
.legal-toc {
    display: none;
}
@media (min-width: 1024px) {
    .legal-toc {
        display: block;
    }
    .legal-toc-inner {
        position: sticky;
        top: 5.5rem;
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 1.25rem;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    }
}
.legal-toc-title {
    font-size: 0.8125rem;
    font-weight: 700;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin: 0 0 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.legal-toc-title i { color: var(--gold); }
.legal-toc-nav {
    display: flex;
    flex-direction: column;
    gap: 2px;
    margin-bottom: 1.25rem;
}
.legal-toc-link {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    padding: 0.5rem 0.625rem;
    border-radius: 8px;
    font-size: 0.8125rem;
    color: var(--text-secondary);
    text-decoration: none;
    transition: all 0.2s ease;
    line-height: 1.4;
}
.legal-toc-link:hover {
    background: var(--gold-light);
    color: var(--text-primary);
}
.legal-toc-link.active {
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-hover) 100%);
    color: #fff;
    font-weight: 600;
}
.legal-toc-number {
    flex-shrink: 0;
    width: 22px; height: 22px;
    border-radius: 50%;
    background: var(--off-white-card);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.6875rem;
    font-weight: 700;
    color: var(--text-hint);
    transition: all 0.2s ease;
}
.legal-toc-link.active .legal-toc-number {
    background: rgba(255,255,255,0.25);
    color: #fff;
}
.legal-toc-text { flex: 1; }

.legal-print-btn {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.625rem;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    background: var(--off-white-card);
    color: var(--text-secondary);
    font-size: 0.8125rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    font-family: inherit;
}
.legal-print-btn:hover {
    border-color: var(--gold);
    color: var(--gold-hover);
    background: var(--gold-light);
}

/* Content Body */
.legal-content {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 20px;
    padding: 1.5rem;
    box-shadow: 0 2px 20px rgba(0,0,0,0.04);
}
@media (min-width: 768px) {
    .legal-content { padding: 2.5rem 3rem; }
}

/* Intro */
.legal-intro {
    padding-bottom: 1.5rem;
    margin-bottom: 0.5rem;
    border-bottom: 1px dashed var(--border-color);
}
.legal-intro p {
    font-size: 0.9375rem;
    line-height: 1.8;
    color: var(--text-secondary);
    margin: 0;
}

/* Sections */
.legal-section {
    padding: 1.75rem 0;
    border-bottom: 1px solid var(--border-light);
    scroll-margin-top: 5rem;
}
.legal-section:last-of-type { border-bottom: none; }
.legal-section:first-of-type { padding-top: 1.5rem; }

.legal-section-header {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    margin-bottom: 1rem;
}
.legal-section-icon {
    width: 28px; height: 28px;
    border-radius: 8px;
    background: var(--gold-light);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.625rem;
    color: var(--gold);
    flex-shrink: 0;
}
.legal-section-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
    line-height: 1.4;
}
@media (min-width: 768px) {
    .legal-section-title { font-size: 1.25rem; }
}

.legal-section-body p {
    font-size: 0.9375rem;
    line-height: 1.85;
    color: var(--text-secondary);
    margin: 0 0 0.75rem;
}
.legal-section-body p strong {
    color: var(--text-primary);
    font-weight: 700;
}

/* Lists */
.legal-list {
    list-style: none;
    padding: 0;
    margin: 0.5rem 0;
    display: flex;
    flex-direction: column;
    gap: 0.625rem;
}
.legal-list li {
    position: relative;
    padding-inline-start: 1.5rem;
    font-size: 0.9375rem;
    line-height: 1.7;
    color: var(--text-secondary);
}
.legal-list li::before {
    content: '';
    position: absolute;
    inset-inline-start: 0;
    top: 0.625rem;
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--gold);
    flex-shrink: 0;
}
.legal-list li strong {
    color: var(--text-primary);
    font-weight: 700;
}

/* Contact Card */
.legal-contact-card {
    margin-top: 2rem;
    padding: 1.5rem;
    background: linear-gradient(135deg, var(--gold-light) 0%, #FFFCF2 100%);
    border: 1px solid rgba(201,168,76,0.2);
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 1rem;
}
@media (min-width: 640px) {
    .legal-contact-card {
        flex-direction: row;
        text-align: start;
    }
}
.legal-contact-icon {
    width: 48px; height: 48px;
    border-radius: 14px;
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-hover) 100%);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.25rem;
    color: #fff;
    flex-shrink: 0;
    box-shadow: 0 4px 16px rgba(201,168,76,0.25);
}
.legal-contact-text { flex: 1; }
.legal-contact-text h4 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0 0 0.25rem;
}
.legal-contact-text p {
    font-size: 0.8125rem;
    color: var(--text-secondary);
    margin: 0;
}
.legal-contact-actions {
    display: flex;
    gap: 0.625rem;
    flex-shrink: 0;
}
.legal-contact-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 1rem;
    border-radius: 10px;
    font-size: 0.8125rem;
    font-weight: 600;
    text-decoration: none;
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-hover) 100%);
    color: #fff;
    transition: all 0.2s ease;
    white-space: nowrap;
}
.legal-contact-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 16px rgba(201,168,76,0.3);
    color: #fff;
}
.legal-contact-btn-outline {
    background: transparent;
    color: var(--gold-hover);
    border: 1px solid rgba(201,168,76,0.3);
}
.legal-contact-btn-outline:hover {
    background: var(--gold-light);
    color: var(--gold-hover);
    box-shadow: none;
}

/* Back to Top */
.legal-back-to-top {
    position: fixed;
    bottom: 5rem;
    inset-inline-end: 1.5rem;
    width: 44px; height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-hover) 100%);
    color: #fff;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    box-shadow: 0 4px 20px rgba(201,168,76,0.35);
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s ease;
    z-index: 40;
}
.legal-back-to-top.visible {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}
.legal-back-to-top:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 24px rgba(201,168,76,0.45);
}

/* Mobile TOC */
@media (max-width: 1023px) {
    .legal-toc-mobile {
        margin-bottom: 1.5rem;
    }
    .legal-toc-mobile summary {
        cursor: pointer;
        font-weight: 700;
        font-size: 0.875rem;
        color: var(--text-primary);
        padding: 0.75rem 1rem;
        background: var(--off-white-card);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        list-style: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .legal-toc-mobile summary::-webkit-details-marker { display: none; }
    .legal-toc-mobile summary i { color: var(--gold); }
}

/* Print */
@media print {
    .legal-toc, .legal-back-to-top, .legal-print-btn, .legal-contact-card { display: none !important; }
    .legal-content { box-shadow: none; border: none; padding: 0; }
    .legal-hero { background: none !important; color: #000 !important; padding: 1rem 0; }
    .legal-hero-title { color: #000 !important; }
    .legal-hero-icon, .legal-hero-wave, .legal-hero-pattern { display: none; }
    .legal-section { page-break-inside: avoid; }
}
</style>

<script>
(function() {
    // Back to top
    var btn = document.getElementById('legalBackToTop');
    if (btn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 400) {
                btn.classList.add('visible');
            } else {
                btn.classList.remove('visible');
            }
        }, { passive: true });
        btn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // TOC active highlighting
    var tocLinks = document.querySelectorAll('.legal-toc-link');
    var sections = document.querySelectorAll('.legal-section');

    if (tocLinks.length && sections.length) {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    var slug = entry.target.getAttribute('id');
                    tocLinks.forEach(function(link) {
                        if (link.getAttribute('data-slug') === slug) {
                            link.classList.add('active');
                        } else {
                            link.classList.remove('active');
                        }
                    });
                }
            });
        }, { rootMargin: '-30% 0px -60% 0px' });

        sections.forEach(function(s) { observer.observe(s); });
    }

    // Smooth scroll for TOC links
    tocLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            var target = document.getElementById(this.getAttribute('data-slug'));
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("layouts.frontend", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/style-masr/resources/views/page.blade.php ENDPATH**/ ?>