// Countdown Timer Component
class CountdownTimer {
    constructor(targetDate, elementId) {
        this.targetDate = new Date(targetDate).getTime();
        this.element = document.getElementById(elementId);

        if (!this.element) return;

        this.update();
        this.interval = setInterval(() => this.update(), 1000);
    }

    update() {
        const now = new Date().getTime();
        const distance = this.targetDate - now;

        if (distance < 0) {
            clearInterval(this.interval);
            this.element.innerHTML = '<span class="text-neon">EVENT LIVE NOW!</span>';
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        this.element.innerHTML = `
            <div class="d-flex justify-content-center gap-3">
                <div class="countdown-unit text-center">
                    <div class="countdown-value text-neon display-4 fw-bold">${this.pad(days)}</div>
                    <div class="countdown-label text-white-50 small">DAYS</div>
                </div>
                <div class="countdown-separator text-neon display-4">:</div>
                <div class="countdown-unit text-center">
                    <div class="countdown-value text-neon display-4 fw-bold">${this.pad(hours)}</div>
                    <div class="countdown-label text-white-50 small">HOURS</div>
                </div>
                <div class="countdown-separator text-neon display-4">:</div>
                <div class="countdown-unit text-center">
                    <div class="countdown-value text-neon display-4 fw-bold">${this.pad(minutes)}</div>
                    <div class="countdown-label text-white-50 small">MINS</div>
                </div>
                <div class="countdown-separator text-neon display-4">:</div>
                <div class="countdown-unit text-center">
                    <div class="countdown-value text-neon display-4 fw-bold">${this.pad(seconds)}</div>
                    <div class="countdown-label text-white-50 small">SECS</div>
                </div>
            </div>
        `;
    }

    pad(num) {
        return num.toString().padStart(2, '0');
    }
}

// Auto-initialize countdown timers
document.addEventListener('DOMContentLoaded', () => {
    const countdownElement = document.getElementById('event-countdown');
    if (countdownElement && countdownElement.dataset.eventDate) {
        new CountdownTimer(countdownElement.dataset.eventDate, 'event-countdown');
    }
});
