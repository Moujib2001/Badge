/**
 * ============================================
 * RefrigAir Expo 2026 - Visitor Welcome Email
 * JavaScript File
 * ============================================
 */

// ============================================
// CONFIGURATION
// ============================================
const CONFIG = {
    eventDate: new Date('2027-04-10T09:00:00'),
    eventDetails: {
        title: 'RefrigAir Expo 2026',
        description: 'Salon international du froid et de la climatisation',
        location: 'Parc d\'Expositions de Casablanca, Boulevard de la Corniche, Aïn Diab',
        startDate: '20270410T090000Z',
        endDate: '20270413T180000Z'
    },
    animationDelay: 100
};

// ============================================
// COUNTDOWN TIMER
// ============================================
class CountdownTimer {
    constructor(targetDate) {
        this.targetDate = targetDate;
        this.elements = {
            days: document.getElementById('days'),
            hours: document.getElementById('hours'),
            minutes: document.getElementById('minutes'),
            seconds: document.getElementById('seconds'),
            container: document.getElementById('countdown')
        };
        this.interval = null;
    }

    /**
     * Initialize countdown timer
     */
    init() {
        if (!this.elements.container) {
            console.error('Countdown container not found');
            return;
        }

        // Update immediately
        this.update();

        // Update every second
        this.interval = setInterval(() => this.update(), 1000);
    }

    /**
     * Update countdown display
     */
    update() {
        const now = new Date().getTime();
        const distance = this.targetDate - now;

        // Check if event has started
        if (distance < 0) {
            this.showEventStarted();
            return;
        }

        // Calculate time units
        const timeUnits = this.calculateTimeUnits(distance);

        // Update display
        this.updateDisplay(timeUnits);
    }

    /**
     * Calculate time units from distance
     */
    calculateTimeUnits(distance) {
        return {
            days: Math.floor(distance / (1000 * 60 * 60 * 24)),
            hours: Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)),
            minutes: Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)),
            seconds: Math.floor((distance % (1000 * 60)) / 1000)
        };
    }

    /**
     * Update display with calculated values
     */
    updateDisplay(timeUnits) {
        if (this.elements.days) {
            this.elements.days.textContent = this.padZero(timeUnits.days);
        }
        if (this.elements.hours) {
            this.elements.hours.textContent = this.padZero(timeUnits.hours);
        }
        if (this.elements.minutes) {
            this.elements.minutes.textContent = this.padZero(timeUnits.minutes);
        }
        if (this.elements.seconds) {
            this.elements.seconds.textContent = this.padZero(timeUnits.seconds);
        }
    }

    /**
     * Show message when event has started
     */
    showEventStarted() {
        if (this.interval) {
            clearInterval(this.interval);
        }

        if (this.elements.container) {
            this.elements.container.innerHTML = `
                <div style="font-size: 24px; color: white; padding: 20px;">
                    🎉 L'événement a commencé ! 🎉
                </div>
            `;
        }
    }

    /**
     * Add leading zero to single digit numbers
     */
    padZero(number) {
        return String(number).padStart(2, '0');
    }

    /**
     * Destroy timer
     */
    destroy() {
        if (this.interval) {
            clearInterval(this.interval);
        }
    }
}

// ============================================
// CALENDAR INTEGRATION
// ============================================
class CalendarIntegration {
    constructor(eventDetails) {
        this.eventDetails = eventDetails;
        this.button = document.getElementById('addToCalendar');
    }

    /**
     * Initialize calendar button
     */
    init() {
        if (this.button) {
            this.button.addEventListener('click', (e) => {
                e.preventDefault();
                this.generateICS();
            });
        }
    }

    /**
     * Generate ICS calendar file
     */
    generateICS() {
        const icsContent = this.createICSContent();
        this.downloadFile(icsContent, 'refrigair-expo-2026.ics', 'text/calendar');
    }

    /**
     * Create ICS file content
     */
    createICSContent() {
        const lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//RefrigAir Expo//NONSGML Event//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            `UID:${this.generateUID()}`,
            `DTSTAMP:${this.formatDate(new Date())}`,
            `DTSTART:${this.eventDetails.startDate}`,
            `DTEND:${this.eventDetails.endDate}`,
            `SUMMARY:${this.eventDetails.title}`,
            `DESCRIPTION:${this.eventDetails.description}`,
            `LOCATION:${this.eventDetails.location}`,
            'STATUS:CONFIRMED',
            'SEQUENCE:0',
            'BEGIN:VALARM',
            'TRIGGER:-P1D',
            'ACTION:DISPLAY',
            'DESCRIPTION:Rappel: RefrigAir Expo demain!',
            'END:VALARM',
            'END:VEVENT',
            'END:VCALENDAR'
        ];

        return lines.join('\r\n');
    }

    /**
     * Generate unique ID for calendar event
     */
    generateUID() {
        return `refrigair-expo-2026-${Date.now()}@refrigairexpo.com`;
    }

    /**
     * Format date for ICS file
     */
    formatDate(date) {
        const year = date.getUTCFullYear();
        const month = String(date.getUTCMonth() + 1).padStart(2, '0');
        const day = String(date.getUTCDate()).padStart(2, '0');
        const hours = String(date.getUTCHours()).padStart(2, '0');
        const minutes = String(date.getUTCMinutes()).padStart(2, '0');
        const seconds = String(date.getUTCSeconds()).padStart(2, '0');
        return `${year}${month}${day}T${hours}${minutes}${seconds}Z`;
    }

    /**
     * Download file
     */
    downloadFile(content, filename, mimeType) {
        const blob = new Blob([content], { type: mimeType + ';charset=utf-8' });
        const link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        window.URL.revokeObjectURL(link.href);

        // Show success message
        this.showSuccessMessage('Événement ajouté à votre calendrier !');
    }

    /**
     * Show success message
     */
    showSuccessMessage(message) {
        const messageDiv = document.createElement('div');
        messageDiv.textContent = message;
        messageDiv.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #0c8854 0%, #8cc14f 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            z-index: 10000;
            animation: slideInRight 0.5s ease-out;
        `;

        document.body.appendChild(messageDiv);

        setTimeout(() => {
            messageDiv.style.animation = 'fadeOut 0.5s ease-out';
            setTimeout(() => {
                document.body.removeChild(messageDiv);
            }, 500);
        }, 3000);
    }
}

// ============================================
// SCROLL ANIMATIONS
// ============================================
class ScrollAnimations {
    constructor() {
        this.elements = [];
        this.observer = null;
    }

    /**
     * Initialize scroll animations
     */
    init() {
        // Select elements to animate
        this.elements = [
            ...document.querySelectorAll('.detail-item'),
            ...document.querySelectorAll('.tip-item')
        ];

        if (!this.elements.length) {
            return;
        }

        // Create intersection observer
        this.observer = new IntersectionObserver(
            (entries) => this.handleIntersection(entries),
            {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            }
        );

        // Observe each element
        this.elements.forEach((element, index) => {
            element.style.opacity = '0';
            element.style.transform = 'translateX(-20px)';
            element.style.transition = 'all 0.5s ease';
            element.dataset.index = index;
            this.observer.observe(element);
        });
    }

    /**
     * Handle intersection
     */
    handleIntersection(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const index = parseInt(entry.target.dataset.index);
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateX(0)';
                }, index * CONFIG.animationDelay);
            }
        });
    }

    /**
     * Destroy observer
     */
    destroy() {
        if (this.observer) {
            this.observer.disconnect();
        }
    }
}

// ============================================
// QR CODE DOWNLOAD
// ============================================
class QRCodeDownload {
    constructor() {
        this.button = document.getElementById('downloadQR');
    }

    /**
     * Initialize download button
     */
    init() {
        if (this.button) {
            this.button.addEventListener('click', (e) => {
                e.preventDefault();
                this.showDownloadMessage();
            });
        }
    }

    /**
     * Show download message
     */
    showDownloadMessage() {
        const message = document.createElement('div');
        message.innerHTML = `
            <strong>📎 QR Code en pièce jointe</strong><br>
            Veuillez télécharger le fichier <strong>qrcode.png</strong> joint à cet email.
        `;
        message.style.cssText = `
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            z-index: 10000;
            text-align: center;
            max-width: 90%;
            animation: fadeIn 0.3s ease-out;
        `;

        const overlay = document.createElement('div');
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            animation: fadeIn 0.3s ease-out;
        `;

        document.body.appendChild(overlay);
        document.body.appendChild(message);

        const closeHandler = () => {
            message.style.animation = 'fadeOut 0.3s ease-out';
            overlay.style.animation = 'fadeOut 0.3s ease-out';
            setTimeout(() => {
                document.body.removeChild(message);
                document.body.removeChild(overlay);
            }, 300);
        };

        overlay.addEventListener('click', closeHandler);
        setTimeout(closeHandler, 5000);
    }
}

// ============================================
// SMOOTH SCROLL
// ============================================
class SmoothScroll {
    /**
     * Initialize smooth scroll for anchor links
     */
    init() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', (e) => {
                e.preventDefault();
                const target = document.querySelector(anchor.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }
}

// ============================================
// INTERACTIVE EFFECTS
// ============================================
class InteractiveEffects {
    /**
     * Initialize interactive effects
     */
    init() {
        this.addHoverEffects();
        this.addClickEffects();
    }

    /**
     * Add hover effects to cards
     */
    addHoverEffects() {
        const cards = document.querySelectorAll('.detail-item, .tip-item, .time-unit');
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transition = 'transform 0.3s ease, box-shadow 0.3s ease';
            });
        });
    }

    /**
     * Add click effects to buttons
     */
    addClickEffects() {
        const buttons = document.querySelectorAll('.btn');
        buttons.forEach(button => {
            button.addEventListener('click', function(e) {
                // Create ripple effect
                const ripple = document.createElement('span');
                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.6);
                    width: 100px;
                    height: 100px;
                    margin-top: -50px;
                    margin-left: -50px;
                    animation: ripple 0.6s;
                    pointer-events: none;
                `;

                const rect = this.getBoundingClientRect();
                ripple.style.left = (e.clientX - rect.left) + 'px';
                ripple.style.top = (e.clientY - rect.top) + 'px';

                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);

                setTimeout(() => ripple.remove(), 600);
            });
        });
    }
}

// ============================================
// EMAIL ANALYTICS (Optional)
// ============================================
class EmailAnalytics {
    /**
     * Track email opens and interactions
     */
    track(eventName, data = {}) {
        console.log(`Analytics: ${eventName}`, data);
        // Add your analytics tracking code here
        // Example: Google Analytics, Mixpanel, etc.
    }

    /**
     * Initialize tracking
     */
    init() {
        this.track('email_opened');

        // Track button clicks
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('click', () => {
                this.track('button_clicked', {
                    button: btn.textContent.trim()
                });
            });
        });
    }
}

// ============================================
// MAIN APPLICATION
// ============================================
class VisitorWelcomeApp {
    constructor() {
        this.countdown = null;
        this.calendar = null;
        this.animations = null;
        this.qrDownload = null;
        this.smoothScroll = null;
        this.effects = null;
        this.analytics = null;
    }

    /**
     * Initialize application
     */
    init() {
        console.log('🎉 RefrigAir Expo 2026 - Initializing...');

        // Initialize countdown timer
        this.countdown = new CountdownTimer(CONFIG.eventDate);
        this.countdown.init();

        // Initialize calendar integration
        this.calendar = new CalendarIntegration(CONFIG.eventDetails);
        this.calendar.init();

        // Initialize scroll animations
        this.animations = new ScrollAnimations();
        this.animations.init();

        // Initialize QR code download
        this.qrDownload = new QRCodeDownload();
        this.qrDownload.init();

        // Initialize smooth scroll
        this.smoothScroll = new SmoothScroll();
        this.smoothScroll.init();

        // Initialize interactive effects
        this.effects = new InteractiveEffects();
        this.effects.init();

        // Initialize analytics (optional)
        this.analytics = new EmailAnalytics();
        this.analytics.init();

        console.log('✅ Application initialized successfully!');
    }

    /**
     * Destroy application and cleanup
     */
    destroy() {
        if (this.countdown) this.countdown.destroy();
        if (this.animations) this.animations.destroy();
        console.log('Application destroyed');
    }
}

// ============================================
// INITIALIZE ON DOM READY
// ============================================
function initializeApp() {
    const app = new VisitorWelcomeApp();
    app.init();

    // Make app available globally for debugging
    window.VisitorWelcomeApp = app;
}

// Check if DOM is already loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeApp);
} else {
    initializeApp();
}

// ============================================
// CSS ANIMATIONS (Add to CSS if not already present)
// ============================================
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        from {
            opacity: 1;
            transform: scale(0);
        }
        to {
            opacity: 0;
            transform: scale(4);
        }
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
        }
        to {
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// ============================================
// EXPORT FOR MODULE USAGE (Optional)
// ============================================
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        VisitorWelcomeApp,
        CountdownTimer,
        CalendarIntegration,
        ScrollAnimations
    };
}