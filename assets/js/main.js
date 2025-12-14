// Register GSAP Plugins
gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {
    // Scroll Progress Bar
    const scrollProgress = document.getElementById('scroll-progress');
    if (scrollProgress) {
        window.addEventListener('scroll', () => {
            const winScroll = document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            scrollProgress.style.width = scrolled + '%';
        });
    }

    // Hero Glitch Initialization
    const glitchText = document.querySelector('.glitch-text');
    if (glitchText) {
        gsap.to(glitchText, {
            duration: 0.1,
            skewX: 20,
            ease: "power4.inOut",
            repeat: 5,
            yoyo: true,
            onComplete: () => {
                gsap.to(glitchText, { skewX: 0 });
            }
        });
    }

    // Button Hover Effects with Purple Accent
    document.querySelectorAll('.btn-neon').forEach(btn => {
        btn.addEventListener('mouseenter', () => {
            gsap.to(btn, {
                scale: 1.05,
                duration: 0.2,
                boxShadow: "0 0 20px #FF6A00, 0 0 30px rgba(176, 38, 255, 0.5)"
            });
        });
        btn.addEventListener('mouseleave', () => {
            gsap.to(btn, {
                scale: 1,
                duration: 0.2,
                boxShadow: "0 0 10px rgba(255, 106, 0, 0.5)"
            });
        });
    });

    // Mouse Parallax Effect on Cards
    document.querySelectorAll('.card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            const rotateX = (y - centerY) / 20;
            const rotateY = (centerX - x) / 20;

            gsap.to(card, {
                duration: 0.3,
                rotationX: rotateX,
                rotationY: rotateY,
                transformPerspective: 1000,
                ease: "power2.out"
            });
        });

        card.addEventListener('mouseleave', () => {
            gsap.to(card, {
                duration: 0.5,
                rotationX: 0,
                rotationY: 0,
                ease: "power2.out"
            });
        });
    });

    // Purple Accent Pulse Animation
    gsap.to(".text-purple", {
        textShadow: "0 0 20px rgba(176, 38, 255, 0.8)",
        duration: 1.5,
        repeat: -1,
        yoyo: true,
        ease: "power1.inOut"
    });
});
