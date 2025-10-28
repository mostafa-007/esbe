<?php
/**
 * Template Name: FAQs Page
 * Template for displaying FAQs page
 *
 * @package Elite_Business_School
 */

get_header();
?>

<!-- FAQs Hero -->
<section class="page-hero">
    <div class="container text-center">
        <h1><?php _e('Frequently Asked Questions', 'elite-business-school'); ?></h1>
        <p class="lead"><?php _e('Find answers to common questions about our programs, admissions, and more', 'elite-business-school'); ?></p>
    </div>
</section>

<!-- FAQs Content -->
<section class="section">
    <div class="container-narrow">
        <!-- FAQ Categories -->
        <div class="faq-categories">
            <button class="category-btn active" data-category="all"><?php _e('All Questions', 'elite-business-school'); ?></button>
            <button class="category-btn" data-category="programs"><?php _e('Programs', 'elite-business-school'); ?></button>
            <button class="category-btn" data-category="admissions"><?php _e('Admissions', 'elite-business-school'); ?></button>
            <button class="category-btn" data-category="costs"><?php _e('Costs & Financing', 'elite-business-school'); ?></button>
            <button class="category-btn" data-category="online"><?php _e('Online Learning', 'elite-business-school'); ?></button>
        </div>

        <!-- Programs FAQs -->
        <div class="faq-section" data-category="programs">
            <h2><?php _e('Program Questions', 'elite-business-school'); ?></h2>
            
            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('What is the difference between Track 1, Track 2, and Track 3 programs?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('Track 1 consists of comprehensive executive programs organized into four specialized lines. Track 2 offers focused microcredentials for targeted skill development. Track 3 provides customized corporate training journeys designed specifically for organizations.', 'elite-business-school'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('How long do the programs typically last?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('Program duration varies: Track 1 executive programs typically run 6-12 months, Track 2 microcredentials are 4-8 weeks, and Track 3 corporate programs are customized based on organizational needs.', 'elite-business-school'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('Can I study while working full-time?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('Yes! Our programs are designed for busy executives. We offer flexible schedules including evening classes, weekend sessions, and hybrid/online formats that allow you to balance work and study commitments.', 'elite-business-school'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('Do you offer certificates or degrees?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('We offer professional certificates for all our executive education programs. Upon successful completion, participants receive a certificate of achievement from our institution, which is recognized regionally and internationally.', 'elite-business-school'); ?></p>
                </div>
            </div>
        </div>

        <!-- Admissions FAQs -->
        <div class="faq-section" data-category="admissions">
            <h2><?php _e('Admissions Questions', 'elite-business-school'); ?></h2>
            
            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('What are the admission requirements?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('Requirements vary by program, but generally include: Bachelor\'s degree, minimum 3-5 years of professional experience (7+ years for senior executive programs), completed application form, CV/resume, and professional references.', 'elite-business-school'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('When can I apply?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('We offer multiple intake periods throughout the year. Applications are reviewed on a rolling basis. We recommend applying at least 6-8 weeks before your desired start date.', 'elite-business-school'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('Is there an application fee?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('No, we do not charge an application fee. However, once accepted, a registration fee is required to secure your place in the program.', 'elite-business-school'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('Do I need to take an entrance exam?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('No standardized tests (GMAT/GRE) are required. Admission is based on your professional experience, academic background, and alignment with program objectives.', 'elite-business-school'); ?></p>
                </div>
            </div>
        </div>

        <!-- Costs FAQs -->
        <div class="faq-section" data-category="costs">
            <h2><?php _e('Costs & Financing', 'elite-business-school'); ?></h2>
            
            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('What is the tuition cost?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('Tuition varies by program. Track 1 programs range from $12,000-$25,000, Track 2 microcredentials from $2,500-$5,000, and Track 3 programs are customized based on corporate needs. Detailed pricing is available on individual program pages.', 'elite-business-school'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('Do you offer payment plans?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('Yes, we offer flexible payment plans for Track 1 programs, allowing you to spread payments over the program duration. Corporate sponsorship arrangements are also available.', 'elite-business-school'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('What is included in the tuition?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('Tuition includes all course materials, access to learning platforms, faculty mentorship, networking events, and certificate upon completion. Some programs may include additional benefits such as business simulation tools or executive coaching sessions.', 'elite-business-school'); ?></p>
                </div>
            </div>
        </div>

        <!-- Online Learning FAQs -->
        <div class="faq-section" data-category="online">
            <h2><?php _e('Online Learning', 'elite-business-school'); ?></h2>
            
            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('How do online programs work?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('Our online programs combine live virtual sessions with self-paced learning. You\'ll attend scheduled online classes, engage in discussion forums, complete assignments, and participate in group projects—all through our advanced learning platform.', 'elite-business-school'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('What technology do I need?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('You\'ll need a computer or tablet with reliable internet connection, webcam, and microphone. We use standard video conferencing tools and a dedicated learning management system. Full technical requirements are provided upon acceptance.', 'elite-business-school'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php _e('Is online learning as effective as in-person?', 'elite-business-school'); ?>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php _e('Absolutely. Our online programs are designed using best practices in executive education. You receive the same high-quality content, faculty interaction, and networking opportunities as in-person programs, with added flexibility.', 'elite-business-school'); ?></p>
                </div>
            </div>
        </div>

        <!-- Still have questions? -->
        <div class="faq-cta">
            <h3><?php _e('Still have questions?', 'elite-business-school'); ?></h3>
            <p><?php _e('Our admissions team is here to help. Contact us for personalized answers to your questions.', 'elite-business-school'); ?></p>
            <a href="<?php echo home_url('/contact'); ?>" class="btn btn-primary btn-lg"><?php _e('Contact Us', 'elite-business-school'); ?></a>
        </div>
    </div>
</section>

<style>
.page-hero {
    background: linear-gradient(135deg, var(--color-navy) 0%, var(--color-powder-blue) 100%);
    color: var(--color-white);
    padding: 4rem 0;
}

.page-hero h1 {
    color: var(--color-white);
}

.page-hero .lead {
    color: rgba(255, 255, 255, 0.9);
}

.faq-categories {
    display: flex;
    gap: 1rem;
    margin-bottom: 3rem;
    flex-wrap: wrap;
    justify-content: center;
}

.category-btn {
    padding: 0.75rem 1.5rem;
    border: 2px solid var(--color-navy);
    background-color: transparent;
    color: var(--color-navy);
    border-radius: 4px;
    cursor: pointer;
    font-weight: 600;
    transition: var(--transition);
}

.category-btn:hover,
.category-btn.active {
    background-color: var(--color-navy);
    color: var(--color-white);
}

.faq-section {
    margin-bottom: 3rem;
}

.faq-section h2 {
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--color-beige);
}

.faq-item {
    margin-bottom: 1rem;
    border: 1px solid var(--color-beige);
    border-radius: 8px;
    overflow: hidden;
}

.faq-question {
    width: 100%;
    padding: 1.5rem;
    background-color: var(--color-white);
    border: none;
    text-align: left;
    cursor: pointer;
    font-weight: 600;
    font-size: 1.0625rem;
    color: var(--color-navy);
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: var(--transition);
}

.faq-question:hover {
    background-color: var(--color-beige);
}

.faq-icon {
    font-size: 1.5rem;
    transition: transform 0.3s ease;
}

.faq-item.active .faq-icon {
    transform: rotate(45deg);
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
    background-color: var(--color-beige);
}

.faq-item.active .faq-answer {
    max-height: 500px;
    padding: 1.5rem;
}

.faq-cta {
    text-align: center;
    padding: 3rem;
    background-color: var(--color-light-gray);
    border-radius: 8px;
    margin-top: 4rem;
}

.faq-cta h3 {
    color: var(--color-navy);
    margin-bottom: 1rem;
}

@media (max-width: 768px) {
    .faq-categories {
        flex-direction: column;
    }
    
    .category-btn {
        width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Category filtering
    const categoryBtns = document.querySelectorAll('.category-btn');
    const faqSections = document.querySelectorAll('.faq-section');
    
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.dataset.category;
            
            // Update active button
            categoryBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Show/hide sections
            if (category === 'all') {
                faqSections.forEach(section => section.style.display = 'block');
            } else {
                faqSections.forEach(section => {
                    if (section.dataset.category === category) {
                        section.style.display = 'block';
                    } else {
                        section.style.display = 'none';
                    }
                });
            }
        });
    });
});
</script>

<?php
get_footer();
?>
