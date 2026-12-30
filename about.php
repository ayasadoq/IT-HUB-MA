<?php
session_start();
$pageTitle = "About Us | IT Hub Marocain";
include 'includes/header.php';
?>

<style>
    .mission-card {
        background: linear-gradient(135deg, rgba(255, 106, 0, 0.1), rgba(176, 38, 255, 0.1));
        border: 1px solid rgba(255, 106, 0, 0.3);
        transition: all 0.3s ease;
    }

    .mission-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(255, 106, 0, 0.3);
    }

    .faq-item {
        background: rgba(20, 20, 20, 0.9);
        border: 1px solid rgba(255, 106, 0, 0.2);
        transition: all 0.3s ease;
    }

    .faq-item:hover {
        border-color: var(--neon-purple);
    }

    .faq-question {
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .faq-question:hover {
        color: var(--neon-orange) !important;
    }

    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease;
    }

    .faq-answer.active {
        max-height: 500px;
    }
</style>

<div class="container py-5 mt-5">
    <!-- Hero Text -->
    <div class="row align-items-center min-vh-50 mb-5">
        <div class="col-md-6" id="about-text">
            <h1 class="display-2 fw-bold text-white mb-4">WE ARE THE <span class="text-neon">GLITCH</span> IN THE
                MATRIX.</h1>
            <p class="lead text-light mb-4">
                IT HUB MAROCAIN is not just a platform. It is a movement. We are bridging the gap between traditional IT
                and the cyberpunk future.
            </p>
            <div class="d-flex gap-3">
                <div class="p-3 border-neon bg-glass">
                    <h3 class="text-neon display-6 fw-bold">50+</h3>
                    <small class="text-white font-monospace">EVENTS HOSTED</small>
                </div>
                <div class="p-3 border-neon bg-glass">
                    <h3 class="text-neon display-6 fw-bold">10K+</h3>
                    <small class="text-white font-monospace">DEV COMMUNITY</small>
                </div>
            </div>
        </div>
        <div class="col-md-6 position-relative text-center">
            <div class="tech-circle-big position-absolute top-50 start-50 translate-middle"
                style="width: 300px; height: 300px; border: 2px dashed var(--neon-orange); border-radius: 50%; opacity: 0.5;">
            </div>
            <i class="fas fa-network-wired text-neon display-1" style="font-size: 15rem; opacity: 0.8;"></i>
        </div>
    </div>

    <!-- Mission & Vision Section -->
    <section class="mb-5">
        <div class="text-center mb-5">
            <h2 class="display-4 font-display text-white mb-3">
                OUR <span class="text-purple">MISSION</span>
            </h2>
            <p class="text-white-50 lead">Empowering Morocco's tech ecosystem, one event at a time</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="mission-card p-5 rounded h-100">
                    <i class="fas fa-bullseye fa-4x text-neon mb-4"></i>
                    <h3 class="text-white font-display mb-3">MISSION</h3>
                    <p class="text-white-50 lead">
                        To create a vibrant, inclusive platform that connects tech professionals, students, and
                        enthusiasts
                        across Morocco through world-class events, workshops, and networking opportunities.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mission-card p-5 rounded h-100">
                    <i class="fas fa-eye fa-4x text-purple mb-4"></i>
                    <h3 class="text-white font-display mb-3">VISION</h3>
                    <p class="text-white-50 lead">
                        To position Morocco as a leading tech hub in Africa and the MENA region, fostering innovation,
                        entrepreneurship, and digital transformation across all sectors.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- What We Do Section -->
    <section class="mb-5">
        <div class="text-center mb-5">
            <h2 class="display-4 font-display text-white mb-3">
                WHAT WE <span class="text-neon">DO</span>
            </h2>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card bg-dark border-secondary h-100 p-4">
                    <i class="fas fa-brain text-neon fa-3x mb-3"></i>
                    <h4 class="text-white">TECH CONFERENCES</h4>
                    <p class="text-white-50">
                        Host large-scale conferences featuring international speakers, cutting-edge topics, and
                        networking opportunities with industry leaders.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark border-secondary h-100 p-4">
                    <i class="fas fa-code text-neon fa-3x mb-3"></i>
                    <h4 class="text-white">WORKSHOPS & TRAINING</h4>
                    <p class="text-white-50">
                        Hands-on workshops covering the latest technologies, frameworks, and best practices
                        to elevate your technical skills.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark border-secondary h-100 p-4">
                    <i class="fas fa-rocket text-neon fa-3x mb-3"></i>
                    <h4 class="text-white">STARTUP SUPPORT</h4>
                    <p class="text-white-50">
                        Pitch competitions, mentorship programs, and funding opportunities to propel
                        Moroccan startups into the global market.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark border-secondary h-100 p-4">
                    <i class="fas fa-laptop-code text-purple fa-3x mb-3"></i>
                    <h4 class="text-white">HACKATHONS</h4>
                    <p class="text-white-50">
                        Intensive coding competitions where developers collaborate to build innovative
                        solutions to real-world problems.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark border-secondary h-100 p-4">
                    <i class="fas fa-users text-purple fa-3x mb-3"></i>
                    <h4 class="text-white">COMMUNITY BUILDING</h4>
                    <p class="text-white-50">
                        Regular meetups, networking events, and online communities to connect tech
                        professionals across Morocco.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark border-secondary h-100 p-4">
                    <i class="fas fa-certificate text-purple fa-3x mb-3"></i>
                    <h4 class="text-white">CERTIFICATION PROGRAMS</h4>
                    <p class="text-white-50">
                        Professional certification courses in cloud computing, cybersecurity, AI,
                        and other in-demand tech fields.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="mb-5">
        <div class="text-center mb-5">
            <h2 class="display-4 font-display text-white mb-3">
                FREQUENTLY ASKED <span class="text-purple">QUESTIONS</span>
            </h2>
            <p class="text-white-50 lead">Everything you need to know about IT Hub Marocain</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- FAQ Item 1 -->
                <div class="faq-item p-4 rounded mb-3">
                    <button type="button" class="faq-question d-flex justify-content-between align-items-center w-100 bg-transparent border-0 p-0 text-start" onclick="toggleFAQ(1)" aria-expanded="false" aria-controls="answer-1">
                        <span class="h5 text-white mb-0">
                            <i class="fas fa-question-circle text-neon me-2"></i>
                            How do I register for an event?
                        </span>
                        <i class="fas fa-chevron-down text-neon" id="icon-1"></i>
                    </button>
                    <div class="faq-answer mt-3" id="answer-1">
                        <p class="text-white-50 ps-4">
                            Simply browse our events page, select the event you're interested in, and click the
                            "Register" button.
                            You can register as a guest or create an account for a personalized experience with access
                            to your
                            dashboard, ticket history, and favorites.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="faq-item p-4 rounded mb-3">
                    <button type="button" class="faq-question d-flex justify-content-between align-items-center w-100 bg-transparent border-0 p-0 text-start" onclick="toggleFAQ(2)" aria-expanded="false" aria-controls="answer-2">
                        <span class="h5 text-white mb-0">
                            <i class="fas fa-question-circle text-neon me-2"></i>
                            What payment methods do you accept?
                        </span>
                        <i class="fas fa-chevron-down text-neon" id="icon-2"></i>
                    </button>
                    <div class="faq-answer mt-3" id="answer-2">
                        <p class="text-white-50 ps-4">
                            We accept various payment methods including credit/debit cards, bank transfers, and mobile
                            payment
                            solutions. Some events are completely free! Payment details are provided during the
                            registration process.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="faq-item p-4 rounded mb-3">
                    <button type="button" class="faq-question d-flex justify-content-between align-items-center w-100 bg-transparent border-0 p-0 text-start" onclick="toggleFAQ(3)" aria-expanded="false" aria-controls="answer-3">
                        <span class="h5 text-white mb-0">
                            <i class="fas fa-question-circle text-neon me-2"></i>
                            Can I get a refund if I can't attend?
                        </span>
                        <i class="fas fa-chevron-down text-neon" id="icon-3"></i>
                    </button>
                    <div class="faq-answer mt-3" id="answer-3">
                        <p class="text-white-50 ps-4">
                            Refund policies vary by event. Generally, cancellations made 7+ days before the event are
                            eligible
                            for a full refund. Cancellations within 7 days may receive a 50% refund. Please check the
                            specific
                            event's terms and conditions for details.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="faq-item p-4 rounded mb-3">
                    <button type="button" class="faq-question d-flex justify-content-between align-items-center w-100 bg-transparent border-0 p-0 text-start" onclick="toggleFAQ(4)" aria-expanded="false" aria-controls="answer-4">
                        <span class="h5 text-white mb-0">
                            <i class="fas fa-question-circle text-neon me-2"></i>
                            Do you offer student discounts?
                        </span>
                        <i class="fas fa-chevron-down text-neon" id="icon-4"></i>
                    </button>
                    <div class="faq-answer mt-3" id="answer-4">
                        <p class="text-white-50 ps-4">
                            Yes! Many of our events offer special student pricing. Students can enjoy discounts ranging
                            from
                            20% to 50% on select events. Valid student ID required at check-in. Some events are
                            completely
                            free for students!
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="faq-item p-4 rounded mb-3">
                    <button type="button" class="faq-question d-flex justify-content-between align-items-center w-100 bg-transparent border-0 p-0 text-start" onclick="toggleFAQ(5)" aria-expanded="false" aria-controls="answer-5">
                        <span class="h5 text-white mb-0">
                            <i class="fas fa-question-circle text-neon me-2"></i>
                            How can I become a speaker or sponsor?
                        </span>
                        <i class="fas fa-chevron-down text-neon" id="icon-5"></i>
                    </button>
                    <div class="faq-answer mt-3" id="answer-5">
                        <p class="text-white-50 ps-4">
                            We're always looking for passionate speakers and supportive sponsors! Please contact us at
                            <a href="mailto:speakers@ithubma.com" class="text-neon">speakers@ithubma.com</a> for
                            speaking
                            opportunities or <a href="mailto:sponsors@ithubma.com"
                                class="text-neon">sponsors@ithubma.com</a>
                            for sponsorship packages.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 6 -->
                <div class="faq-item p-4 rounded mb-3">
                    <button type="button" class="faq-question d-flex justify-content-between align-items-center w-100 bg-transparent border-0 p-0 text-start" onclick="toggleFAQ(6)" aria-expanded="false" aria-controls="answer-6">
                        <span class="h5 text-white mb-0">
                            <i class="fas fa-question-circle text-neon me-2"></i>
                            Where are events typically held?
                        </span>
                        <i class="fas fa-chevron-down text-neon" id="icon-6"></i>
                    </button>
                    <div class="faq-answer mt-3" id="answer-6">
                        <p class="text-white-50 ps-4">
                            Our events are held across major cities in Morocco including Casablanca, Rabat, Marrakech,
                            Fes,
                            Tangier, and Agadir. We also offer virtual events that you can attend from anywhere. Check
                            each
                            event's details for specific location information.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="mb-5">
        <div class="text-center p-5 rounded"
            style="background: linear-gradient(135deg, rgba(255, 106, 0, 0.2), rgba(176, 38, 255, 0.2)); border: 2px solid rgba(255, 106, 0, 0.5);">
            <h2 class="display-4 font-display text-white mb-4">
                GET IN <span class="text-neon">TOUCH</span>
            </h2>
            <p class="lead text-white-50 mb-4">
                Have questions? Want to collaborate? We'd love to hear from you!
            </p>
            <div class="row justify-content-center">
                <div class="col-md-4 mb-3">
                    <i class="fas fa-envelope fa-2x text-neon mb-2"></i>
                    <p class="text-white mb-0">contact@ithubma.com</p>
                </div>
                <div class="col-md-4 mb-3">
                    <i class="fas fa-phone fa-2x text-purple mb-2"></i>
                    <p class="text-white mb-0">+212 5XX-XXXXXX</p>
                </div>
                <div class="col-md-4 mb-3">
                    <i class="fas fa-map-marker-alt fa-2x text-neon mb-2"></i>
                    <p class="text-white mb-0">Casablanca, Morocco</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="#" class="btn btn-neon btn-lg px-5 me-2">
                    <i class="fab fa-linkedin me-2"></i>LinkedIn
                </a>
                <a href="#" class="btn btn-outline-light btn-lg px-5 border-purple">
                    <i class="fab fa-twitter me-2"></i>Twitter
                </a>
            </div>
        </div>
    </section>
</div>

<script>
    function toggleFAQ(id) {
        const answer = document.getElementById(`answer-${id}`);
        const icon = document.getElementById(`icon-${id}`);

        const open = answer.classList.toggle('active');
        document.querySelector(`[aria-controls="answer-${id}"]`).setAttribute('aria-expanded', String(open));

        if (answer.classList.contains('active')) {
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
        } else {
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
        }
    }

    // GSAP est chargé dans le pied de page : attendre la fin du chargement.
    document.addEventListener('DOMContentLoaded', () => {
        gsap.from("#about-text", { duration: 1, x: -100, opacity: 0, ease: "power3.out" });
        gsap.to(".tech-circle-big", { rotation: 360, duration: 20, repeat: -1, ease: "linear" });
    });
</script>

<?php include 'includes/footer.php'; ?>