<?php
// =====================================================
// AFUSTA SUG PORTAL - FAQ Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'FAQ';

// Get FAQs
$faqs = dbGetAll(
    "SELECT * FROM faqs 
     WHERE status = 'active' 
     ORDER BY order_position ASC, created_at ASC"
);

// Group by category
$grouped = [];
foreach ($faqs as $faq) {
    $cat = $faq['category'] ?? 'general';
    if (!isset($grouped[$cat])) {
        $grouped[$cat] = [];
    }
    $grouped[$cat][] = $faq;
}

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Frequently Asked Questions</h1>
        <p class="page-subtitle">Find answers to common questions about SUG and student life</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <?php if (!empty($faqs)): ?>
            <?php foreach ($grouped as $category => $items): ?>
            <div class="faq-category">
                <h2 class="category-title"><?php echo ucfirst(str_replace('-', ' ', $category)); ?></h2>
                <div class="faq-list">
                    <?php foreach ($items as $index => $faq): ?>
                    <div class="faq-item">
                        <button class="faq-question" data-target="faq-<?php echo $index; ?>-<?php echo md5($category); ?>">
                            <span><?php echo escape($faq['question']); ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer" id="faq-<?php echo $index; ?>-<?php echo md5($category); ?>">
                            <?php echo $faq['answer']; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-question-circle"></i>
            <p>No FAQs available at the moment.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
.page-header {
    background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #10b981 100%);
    padding: 80px 0 60px;
    color: #ffffff;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.page-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 50%;
}

.page-header::after {
    content: '';
    position: absolute;
    bottom: -40%;
    left: -10%;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 50%;
}

.page-title {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 12px;
    position: relative;
    z-index: 1;
}

.page-subtitle {
    font-size: 1.25rem;
    color: rgba(255, 255, 255, 0.85);
    max-width: 700px;
    margin: 0 auto 20px;
    position: relative;
    z-index: 1;
}

.breadcrumb {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.6);
    position: relative;
    z-index: 1;
}

.breadcrumb a {
    color: #fbbf24;
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb a:hover {
    color: #fcd34d;
}

.breadcrumb span {
    color: rgba(255, 255, 255, 0.7);
}

.faq-section {
    padding: 60px 0;
    background: #f9fafb;
}

.faq-category {
    max-width: 800px;
    margin: 0 auto 40px;
}

.faq-category:last-child {
    margin-bottom: 0;
}

.category-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid rgba(251, 191, 36, 0.3);
}

.faq-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.faq-item {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    overflow: hidden;
    background: #ffffff;
    transition: all 0.3s ease;
}

.faq-item:hover {
    border-color: #d1d5db;
}

.faq-question {
    width: 100%;
    padding: 16px 20px;
    background: none;
    border: none;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.95rem;
    font-weight: 600;
    color: #1f2937;
    text-align: left;
    font-family: inherit;
    transition: all 0.3s ease;
}

.faq-question:hover {
    background: #f9fafb;
}

.faq-question.active {
    background: #f3f4f6;
    color: #064e3b;
}

.faq-question i {
    color: #9ca3af;
    transition: transform 0.3s ease;
    font-size: 0.85rem;
    flex-shrink: 0;
    margin-left: 12px;
}

.faq-question.active i {
    transform: rotate(180deg);
    color: #064e3b;
}

.faq-answer {
    padding: 0 20px;
    max-height: 0;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    color: #4b5563;
    line-height: 1.7;
    font-size: 0.95rem;
}

.faq-answer.open {
    padding: 0 20px 20px;
    max-height: 1000px;
}

.faq-answer p {
    margin: 0 0 12px;
}

.faq-answer p:last-child {
    margin-bottom: 0;
}

.faq-answer ul,
.faq-answer ol {
    padding-left: 20px;
    margin: 8px 0 12px;
}

.faq-answer li {
    margin-bottom: 4px;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: #ffffff;
    border-radius: 12px;
}

.empty-state i {
    font-size: 3.5rem;
    color: #d1d5db;
    margin-bottom: 16px;
}

.empty-state p {
    color: #9ca3af;
    font-size: 1rem;
    margin: 0;
}

@media (max-width: 768px) {
    .page-header {
        padding: 60px 0 40px;
    }
    .page-title {
        font-size: 2.25rem;
    }
    .page-subtitle {
        font-size: 1rem;
    }
    .faq-question {
        font-size: 0.9rem;
        padding: 14px 16px;
    }
    .faq-answer {
        font-size: 0.9rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const faqQuestions = document.querySelectorAll('.faq-question');

    faqQuestions.forEach(function(question) {
        question.addEventListener('click', function() {
            const answer = document.getElementById(this.dataset.target);
            const isOpen = answer.classList.contains('open');

            // Close all other FAQs in the same category
            const category = this.closest('.faq-category');
            if (category) {
                category.querySelectorAll('.faq-answer').forEach(function(a) {
                    if (a !== answer) {
                        a.classList.remove('open');
                        const q = a.closest('.faq-item').querySelector('.faq-question');
                        if (q) q.classList.remove('active');
                    }
                });
            }

            // Toggle current FAQ
            if (isOpen) {
                answer.classList.remove('open');
                this.classList.remove('active');
            } else {
                answer.classList.add('open');
                this.classList.add('active');
            }
        });
    });

    // Open FAQ from URL hash
    if (window.location.hash) {
        const hash = window.location.hash.replace('#', '');
        const targetQuestion = document.querySelector(`.faq-question[data-target="${hash}"]`);
        if (targetQuestion) {
            setTimeout(function() {
                targetQuestion.click();
                targetQuestion.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 500);
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>