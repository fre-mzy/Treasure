
/* =========================================
   FREMZY TECH
   Main JavaScript
========================================= */

document.addEventListener("DOMContentLoaded", () => {

    /* =====================================
       1. MOBILE NAVIGATION
    ===================================== */

    const menuToggle = document.querySelector("[data-menu-toggle]");
    const navigation = document.querySelector("[data-navigation]");

    if (menuToggle && navigation) {

        const closeMenu = () => {
            navigation.classList.remove("is-open");

            menuToggle.setAttribute("aria-expanded", "false");
            menuToggle.setAttribute("aria-label", "Open navigation menu");
        };

        const openMenu = () => {
            navigation.classList.add("is-open");

            menuToggle.setAttribute("aria-expanded", "true");
            menuToggle.setAttribute("aria-label", "Close navigation menu");
        };

        menuToggle.addEventListener("click", () => {

            const isOpen =
                menuToggle.getAttribute("aria-expanded") === "true";

            if (isOpen) {
                closeMenu();
            } else {
                openMenu();
            }

        });

        // Close after selecting a navigation link
        navigation.querySelectorAll("a").forEach(link => {

            link.addEventListener("click", closeMenu);

        });

        // Close when clicking outside the navigation
        document.addEventListener("click", event => {

            const clickedInside =
                navigation.contains(event.target) ||
                menuToggle.contains(event.target);

            if (!clickedInside) {
                closeMenu();
            }

        });

        // Close when Escape is pressed
        document.addEventListener("keydown", event => {

            if (event.key === "Escape") {
                closeMenu();
                menuToggle.focus();
            }

        });

        // Close the mobile menu when returning to desktop width
        window.addEventListener("resize", () => {

            if (window.innerWidth > 760) {
                closeMenu();
            }

        });

    }


    /* =====================================
       2. SCROLL REVEAL ANIMATIONS
    ===================================== */

    const revealElements =
        document.querySelectorAll("[data-reveal]");

    const reducedMotion =
        window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (reducedMotion || !("IntersectionObserver" in window)) {

        revealElements.forEach(element => {
            element.classList.add("is-visible");
        });

    } else {

        const revealObserver = new IntersectionObserver(
            (entries, observer) => {

                entries.forEach(entry => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add("is-visible");

                        observer.unobserve(entry.target);

                    }

                });

            },
            {
                threshold: 0.12,
                rootMargin: "0px 0px -35px 0px"
            }
        );

        revealElements.forEach(element => {
            revealObserver.observe(element);
        });

    }


    /* =====================================
       3. ACTIVE NAVIGATION
    ===================================== */

    const currentPath =
        window.location.pathname.split("/").pop() || "index.php";

    document.querySelectorAll(".primary-nav .nav-link").forEach(link => {

        const linkPath = link.getAttribute("href");

        if (linkPath === currentPath) {

            link.classList.add("is-active");
            link.setAttribute("aria-current", "page");

        } else {

            link.classList.remove("is-active");
            link.removeAttribute("aria-current");

        }

    });


    /* =====================================
       4. CURRENT YEAR
    ===================================== */

    document.querySelectorAll("[data-year]").forEach(element => {

        element.textContent = new Date().getFullYear();

    });


    /* =====================================
       5. BUTTON INTERACTION FEEDBACK
    ===================================== */

    document.querySelectorAll("[data-button-feedback]").forEach(button => {

        button.addEventListener("click", () => {

            button.classList.add("is-clicked");

            window.setTimeout(() => {
                button.classList.remove("is-clicked");
            }, 250);

        });

    });


    /* =====================================
       6. PROJECT CARD INTERACTION
    ===================================== */

    document.querySelectorAll("[data-project-card]").forEach(card => {

        card.addEventListener("keydown", event => {

            if (
                event.key === "Enter" &&
                card.hasAttribute("data-project-url")
            ) {

                const url = card.getAttribute("data-project-url");

                if (url) {
                    window.location.href = url;
                }

            }

        });

    });


    /* =====================================
       7. CURRENT PAGE READY
    ===================================== */

    document.documentElement.classList.add("js-ready");

});


/* =========================================
   CONTACT FORM ENHANCEMENTS
========================================= */

document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.querySelector('.contact-form');

    if (!contactForm) return;

    const submitButton = contactForm.querySelector(
        'button[type="submit"]'
    );

    if (!submitButton) return;

    const originalButtonText = submitButton.innerHTML;

    contactForm.addEventListener('submit', (event) => {
        if (!contactForm.checkValidity()) {
            return;
        }

        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');
        submitButton.innerHTML = 'Sending message...';

        // The browser will now submit the form normally.
    });

    // Restore the button if the user returns to this page
    // using browser back/forward navigation.
    window.addEventListener('pageshow', () => {
        submitButton.disabled = false;
        submitButton.removeAttribute('aria-busy');
        submitButton.innerHTML = originalButtonText;
    });
});

/* =========================================
   ACCESSIBILITY: ESCAPE KEY
   Keep existing navigation Escape handling.
========================================= */

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;

    const openPopover = document.querySelector('[aria-expanded="true"]');

    if (openPopover && openPopover.classList.contains('menu-toggle')) {
        openPopover.click();
    }
});
