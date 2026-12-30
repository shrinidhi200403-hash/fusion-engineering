document.addEventListener("DOMContentLoaded", () => {

    const aboutPage = document.querySelector(".fusion-about");

    if (!aboutPage) return;

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;


    /* =====================================
       1. AUTOMATIC INTERACTIVE IMAGE GALLERY
    ===================================== */

    const gallery = document.querySelector(".about-gallery");

    const images = document.querySelectorAll(".about-image");

    let activeIndex = 1;
    let sliderInterval = null;

    function activateImage(index) {

        images.forEach((image, i) => {

            image.classList.toggle("active", i === index);

        });

        activeIndex = index;
    }

    function stopSlider() {

        clearInterval(sliderInterval);
        sliderInterval = null;
    }

    function startSlider() {

        stopSlider();

        if (
            reducedMotion ||
            images.length < 2 ||
            document.hidden ||
            gallery?.matches(":hover") ||
            gallery?.contains(document.activeElement) ||
            document.querySelector(".about-lightbox[open]")
        ) return;

        sliderInterval = setInterval(() => {

            activeIndex = (activeIndex + 1) % images.length;

            activateImage(activeIndex);

        }, 4000);
    }

    if (images.length > 0) {

        activateImage(Math.min(1, images.length - 1));

        startSlider();

        images.forEach((image, index) => {

            image.addEventListener("mouseenter", () => {

                stopSlider();
                activateImage(index);

            });

            image.addEventListener("click", () => {

                activateImage(index);

            });

            image.addEventListener("focus", () => {

                stopSlider();
                activateImage(index);

            });

        });

        gallery?.addEventListener("mouseenter", stopSlider);

        gallery?.addEventListener("mouseleave", startSlider);

        gallery?.addEventListener("focusin", stopSlider);

        gallery?.addEventListener("focusout", (event) => {

            if (!gallery.contains(event.relatedTarget)) {

                setTimeout(startSlider, 0);

            }

        });

    }


    /* =====================================
       2. IMAGE POPUP / LIGHTBOX
    ===================================== */

    const lightbox = document.createElement("dialog");

    lightbox.className = "about-lightbox";

    lightbox.setAttribute(
        "aria-label",
        "Manufacturing image preview"
    );

    lightbox.innerHTML = `

        <button
            type="button"
            class="lightbox-close"
            aria-label="Close image"
        >
            &times;
        </button>

        <div class="lightbox-content">

            <img alt="">

            <h3></h3>

        </div>

    `;

    document.body.appendChild(lightbox);

    const popupImage = lightbox.querySelector("img");

    const popupTitle = lightbox.querySelector("h3");

    const closeButton = lightbox.querySelector(".lightbox-close");

    let previousFocus = null;

    function openLightbox(image, title, trigger) {

        if (lightbox.open) return;

        previousFocus = trigger;

        popupImage.src = image.currentSrc || image.src;

        popupImage.alt = image.alt;

        popupTitle.textContent = title;

        stopSlider();

        lightbox.showModal();

        document.body.classList.add("about-popup-open");

        closeButton.focus();
    }

    function closeLightbox() {

        if (lightbox.open) {

            lightbox.close();

        }

    }

    closeButton.addEventListener("click", closeLightbox);

    lightbox.addEventListener("click", (event) => {

        if (event.target === lightbox) {

            closeLightbox();

        }

    });

    lightbox.addEventListener("close", () => {

        document.body.classList.remove("about-popup-open");

        previousFocus?.focus();

        startSlider();

    });

    const clickableCards = document.querySelectorAll(
        ".about-image, .capability-card"
    );

    clickableCards.forEach((card) => {

        const image = card.querySelector("img");

        if (!image) return;

        const title =
            card.querySelector("h3, span")?.textContent
            || image.alt;

        card.setAttribute("tabindex", "0");

        card.setAttribute("role", "button");

        card.setAttribute("aria-label", `View ${title}`);

        card.addEventListener("click", () => {

            openLightbox(image, title, card);

        });

        card.addEventListener("keydown", (event) => {

            if (event.key === "Enter" || event.key === " ") {

                event.preventDefault();

                openLightbox(image, title, card);

            }

        });

    });


    /* =====================================
       3. INTERACTIVE 12+ EXPERIENCE COUNTER
    ===================================== */

    const experienceCard = document.querySelector(
        ".highlight-item:first-child"
    );

    const counter = experienceCard?.querySelector("h3");

    let animationId = null;

    function animateCounter() {

        if (!counter) return;

        cancelAnimationFrame(animationId);

        const target = 12;

        const duration = 1800;

        if (reducedMotion) {

            counter.textContent = "12+";

            return;

        }

        counter.textContent = "0+";

        const startTime = performance.now();

        function updateCounter(currentTime) {

            const progress = Math.min(
                (currentTime - startTime) / duration,
                1
            );

            const easedProgress =
                1 - Math.pow(1 - progress, 2);

            const value = Math.floor(
                easedProgress * target
            );

            counter.textContent = value + "+";

            if (progress < 1) {

                animationId =
                    requestAnimationFrame(updateCounter);

            } else {

                counter.textContent = "12+";

            }

        }

        animationId =
            requestAnimationFrame(updateCounter);

    }

    if (experienceCard && counter) {

        experienceCard.classList.add("experience-card");

        experienceCard.setAttribute("tabindex", "0");

        experienceCard.setAttribute("role", "button");

        experienceCard.setAttribute(
            "aria-label",
            "12 plus years of workforce experience. Replay animation"
        );

        if ("IntersectionObserver" in window) {

            const counterObserver = new IntersectionObserver(

                (entries) => {

                    entries.forEach((entry) => {

                        if (entry.isIntersecting) {

                            animateCounter();

                        } else {

                            cancelAnimationFrame(animationId);

                            counter.textContent = "12+";

                        }

                    });

                },

                { threshold: 0.5 }

            );

            counterObserver.observe(experienceCard);

        } else {

            animateCounter();

        }

        /* Restart on Mouse Hover */

        experienceCard.addEventListener(
            "mouseenter",
            animateCounter
        );

        /* Restart on Click */

        experienceCard.addEventListener(
            "click",
            animateCounter
        );

        /* Keyboard Accessibility */

        experienceCard.addEventListener(
            "keydown",
            (event) => {

                if (
                    event.key === "Enter" ||
                    event.key === " "
                ) {

                    event.preventDefault();

                    animateCounter();

                }

            }
        );

    }


    /* =====================================
       4. SCROLL REVEAL ANIMATION
    ===================================== */

    const revealElements = document.querySelectorAll(`

        .about-gallery,
        .about-overview-content,
        .about-highlights,
        .mv-card,
        .about-capabilities,
        .capability-card

    `);

    if (
        !reducedMotion &&
        "IntersectionObserver" in window
    ) {

        const revealObserver = new IntersectionObserver(

            (entries, observer) => {

                entries.forEach((entry) => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add("revealed");

                        observer.unobserve(entry.target);

                    }

                });

            },

            { threshold: 0.12 }

        );

        revealElements.forEach((element) => {

            element.classList.add("reveal-element");

            revealObserver.observe(element);

        });

    }


    /* =====================================
       5. BROWSER TAB VISIBILITY
    ===================================== */

    document.addEventListener("visibilitychange", () => {

        if (document.hidden) {

            stopSlider();

        } else {

            startSlider();

        }

    });

});