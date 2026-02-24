// assets/js/main.js

document.addEventListener("DOMContentLoaded", () => {
    // 1. Navbar Scroll Effect
    const navbar = document.getElementById("navbar");
    window.addEventListener("scroll", () => {
        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    });

    // 2. Intersection Observer for Animations
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.15
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Find all animation targets inside the section if it's a section
                if (entry.target.classList.contains('section-reveal')) {
                    const animatableElements = entry.target.querySelectorAll('.fade-in-up, .slide-in-left, .slide-in-right');
                    animatableElements.forEach(el => el.classList.add('active'));
                }
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.section-reveal').forEach(section => {
        observer.observe(section);
    });

    // Animate Hero tags immediately
    setTimeout(() => {
        document.querySelectorAll('.hero .fade-in-up').forEach(el => el.classList.add('active'));
    }, 100);

    // 3. Counter Animation
    const animateCounters = () => {
        const counters = document.querySelectorAll('.counter');
        const speed = 200;

        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.innerText.replace('+', '');
                const count = +counter.getAttribute('data-count') || 0;
                
                // Initialize target only once
                if(!counter.getAttribute('data-target')){
                    counter.setAttribute('data-target', target);
                    counter.innerText = '0+';
                }
                
                const finalTarget = +counter.getAttribute('data-target');
                const inc = finalTarget / speed;

                if (count < finalTarget) {
                    const newCount = Math.ceil(count + inc);
                    counter.setAttribute('data-count', newCount);
                    counter.innerText = newCount + '+';
                    setTimeout(updateCount, 15);
                } else {
                    counter.innerText = finalTarget + '+';
                }
            };

            // Only run if visible
            const blockObserver = new IntersectionObserver(entries => {
                if(entries[0].isIntersecting) {
                    updateCount();
                    blockObserver.disconnect();
                }
            });
            blockObserver.observe(counter);
        });
    };
    
    animateCounters();
});

// 4. Pre-fill Contact Form
function selectProgram(title) {
    const messageBox = document.getElementById('messageBox');
    messageBox.value = `أرغب بالتسجيل في برنامج: ${title}\nالرجاء تزويدي بالتفاصيل.`;
}
