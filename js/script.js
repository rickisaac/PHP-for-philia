// Initialize GSAP & ScrollTrigger
gsap.registerPlugin(ScrollTrigger);

document.addEventListener("DOMContentLoaded", () => {

    // Page Transition Setup
    const transitionEl = document.createElement('div');
    transitionEl.classList.add('page-transition');
    document.body.appendChild(transitionEl);

    gsap.to(transitionEl, {
        duration: 0.8,
        yPercent: -100,
        ease: "power4.inOut",
        onComplete: () => transitionEl.remove()
    });

    // Handle internal link clicks for transitions
    document.querySelectorAll('a:not([target="_blank"]):not([href^="#"])').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = this.href;

            const exitEl = document.createElement('div');
            exitEl.classList.add('page-transition');
            exitEl.style.transform = 'translateY(100%)';
            document.body.appendChild(exitEl);

            gsap.to(exitEl, {
                duration: 0.6,
                yPercent: -100,
                ease: "power4.inOut",
                onComplete: () => {
                    window.location.href = target;
                }
            });
        });
    });

    // Hamburger Menu Logic
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const closeBtn = document.getElementById('close-menu-btn');

    if(menuBtn && mobileMenu && closeBtn) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.add('open');
            gsap.fromTo("#mobile-menu nav a",
                {y: 50, opacity: 0},
                {y: 0, opacity: 1, duration: 0.5, stagger: 0.1, delay: 0.2, ease: "back.out(1.7)"}
            );
        });

        closeBtn.addEventListener('click', () => {
            mobileMenu.classList.remove('open');
        });
    }

    // Scroll-triggered fade-ups (Global)
    gsap.utils.toArray('.fade-up').forEach(element => {
        gsap.fromTo(element,
            { y: 50, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 1,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: element,
                    start: "top 85%", // Trigger when element is 85% down the viewport
                    toggleActions: "play none none reverse"
                }
            }
        );
    });

    // Staggered reveals for grids
    gsap.utils.toArray('.stagger-grid').forEach(grid => {
        const items = grid.querySelectorAll('.stagger-item');
        if(items.length > 0) {
            gsap.fromTo(items,
                { y: 50, opacity: 0 },
                {
                    y: 0,
                    opacity: 1,
                    duration: 0.8,
                    stagger: 0.15,
                    ease: "power3.out",
                    scrollTrigger: {
                        trigger: grid,
                        start: "top 80%",
                    }
                }
            );
        }
    });

    // Magnetic Button Effect (Vanilla JS)
    const magneticButtons = document.querySelectorAll('.magnetic');

    magneticButtons.forEach(btn => {
        btn.addEventListener('mousemove', function(e) {
            const position = btn.getBoundingClientRect();
            const x = e.pageX - position.left - position.width / 2;
            const y = e.pageY - position.top - position.height / 2;

            btn.style.transform = `translate(${x * 0.3}px, ${y * 0.5}px)`;
        });

        btn.addEventListener('mouseout', function(e) {
            btn.style.transform = 'translate(0px, 0px)';
        });
    });

    // Parallax background effect
    gsap.utils.toArray('.parallax-bg').forEach(bg => {
        gsap.to(bg, {
            yPercent: 30,
            ease: "none",
            scrollTrigger: {
                trigger: bg.parentElement,
                start: "top bottom",
                end: "bottom top",
                scrub: true
            }
        });
    });

    // Services Page Scrollspy/Sticky Nav Highlighting
    const sections = document.querySelectorAll('.service-section');
    const navLinks = document.querySelectorAll('.service-nav-link');

    if (sections.length > 0 && navLinks.length > 0) {
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= (sectionTop - 200)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('text-purple-500', 'font-bold');
                if (link.getAttribute('href').includes(current)) {
                    link.classList.add('text-purple-500', 'font-bold');
                }
            });
        });
    }

    // Lightbox Logic for Portfolio
    const lightbox = document.getElementById("lightbox");
    const lightboxImg = document.getElementById("lightbox-img");
    const closeLightbox = document.querySelector(".lightbox-close");
    const galleryItems = document.querySelectorAll(".gallery-item img");

    if(lightbox && lightboxImg && closeLightbox && galleryItems.length > 0) {
        galleryItems.forEach(img => {
            img.parentElement.addEventListener("click", function(e) {
                e.preventDefault();
                lightbox.style.display = "block";
                lightboxImg.src = this.querySelector('img').src;
                // Basic GSAP pop
                gsap.fromTo(lightboxImg, {scale: 0.8, opacity: 0}, {scale: 1, opacity: 1, duration: 0.3, ease: "back.out(1.7)"});
            });
        });

        closeLightbox.addEventListener("click", () => {
            lightbox.style.display = "none";
        });

        lightbox.addEventListener("click", (e) => {
            if(e.target === lightbox) {
                lightbox.style.display = "none";
            }
        });
    }
});
