<!-- Loading Screen -->
<div id="loading-screen"
    class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
    style="background: #000; z-index: 9999;">
    <div class="text-center">
        <div class="glitch-wrapper mb-4">
            <h1 class="display-4 fw-bold text-white font-display glitch-text" data-text="LOADING">LOADING</h1>
        </div>

        <!-- Progress Bar -->
        <div class="position-relative mx-auto" style="width: 300px; height: 4px; background: rgba(255,255,255,0.1);">
            <div id="loading-progress" class="position-absolute top-0 start-0 h-100"
                style="width: 0%; background: linear-gradient(90deg, #FF6A00, #B026FF); box-shadow: 0 0 10px #FF6A00; transition: width 0.3s ease;">
            </div>
        </div>

        <p class="text-neon mt-3 font-monospace" id="loading-percent">0%</p>

        <!-- Animated Tech Lines -->
        <div class="mt-4 d-flex justify-content-center gap-2">
            <div class="loading-dot"
                style="width: 8px; height: 8px; background: #FF6A00; border-radius: 50%; animation: pulse 1s infinite;">
            </div>
            <div class="loading-dot"
                style="width: 8px; height: 8px; background: #B026FF; border-radius: 50%; animation: pulse 1s infinite 0.2s;">
            </div>
            <div class="loading-dot"
                style="width: 8px; height: 8px; background: #00F0FF; border-radius: 50%; animation: pulse 1s infinite 0.4s;">
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes pulse {

        0%,
        100% {
            opacity: 0.3;
            transform: scale(1);
        }

        50% {
            opacity: 1;
            transform: scale(1.2);
        }
    }
</style>

<script>
    // Loading Screen Logic with Fallback
    window.addEventListener('load', () => {
        let progress = 0;
        const loadingScreen = document.getElementById('loading-screen');
        const progressBar = document.getElementById('loading-progress');
        const percentText = document.getElementById('loading-percent');

        const interval = setInterval(() => {
            progress += Math.random() * 15;
            if (progress >= 100) {
                progress = 100;
                clearInterval(interval);

                // Immediately disable pointer events to allow clicks
                loadingScreen.style.pointerEvents = 'none';

                // Fade out with fallback
                setTimeout(() => {
                    // Try GSAP animation if available
                    if (typeof gsap !== 'undefined') {
                        gsap.to(loadingScreen, {
                            opacity: 0,
                            duration: 0.5,
                            onComplete: () => {
                                loadingScreen.style.display = 'none';
                            }
                        });
                    } else {
                        // Fallback: simple CSS transition
                        loadingScreen.style.transition = 'opacity 0.5s';
                        loadingScreen.style.opacity = '0';
                        setTimeout(() => {
                            loadingScreen.style.display = 'none';
                        }, 500);
                    }
                }, 300);
            }

            progressBar.style.width = progress + '%';
            percentText.textContent = Math.floor(progress) + '%';
        }, 200);
    });

    // Emergency fallback: force hide loader after 5 seconds
    setTimeout(() => {
        const loadingScreen = document.getElementById('loading-screen');
        if (loadingScreen && loadingScreen.style.display !== 'none') {
            console.warn('Loader forced to hide after timeout');
            loadingScreen.style.display = 'none';
        }
    }, 5000);
</script>