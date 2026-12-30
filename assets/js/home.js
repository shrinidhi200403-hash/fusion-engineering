document.addEventListener("DOMContentLoaded", () => {

    /* =====================================
       HERO IMAGE MOVEMENT
    ===================================== */

    const hero = document.querySelector(".fusion-hero");

    const visual = document.querySelector(
        ".fusion-hero .hero-visual"
    );

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    );

    const finePointer = window.matchMedia(
        "(pointer: fine)"
    );

    let targetX = 0;
    let targetY = 0;

    let currentX = 0;
    let currentY = 0;

    let animationFrame = null;

    function animateMovement() {

        if (reducedMotion.matches) {

            visual.style.translate = "0px 0px";

            currentX = targetX = 0;
            currentY = targetY = 0;

            animationFrame = null;

            return;
        }

        currentX += (targetX - currentX) * 0.08;
        currentY += (targetY - currentY) * 0.08;

        visual.style.translate =
            `${currentX}px ${currentY}px`;

        if (
            Math.abs(targetX - currentX) > 0.05 ||
            Math.abs(targetY - currentY) > 0.05
        ) {

            animationFrame = requestAnimationFrame(
                animateMovement
            );

        } else {

            animationFrame = null;

        }
    }

    function startAnimation() {

        if (animationFrame === null) {

            animationFrame = requestAnimationFrame(
                animateMovement
            );

        }
    }

    if (hero && visual) {

        hero.addEventListener("mousemove", (event) => {

            if (
                reducedMotion.matches ||
                !finePointer.matches
            ) return;

            const rect = hero.getBoundingClientRect();

            const mouseX =
                (event.clientX - rect.left) / rect.width;

            const mouseY =
                (event.clientY - rect.top) / rect.height;

            targetX = (mouseX - 0.5) * 20;
            targetY = (mouseY - 0.5) * 16;

            startAnimation();

        });

        hero.addEventListener("mouseleave", () => {

            targetX = 0;
            targetY = 0;

            startAnimation();

        });

        reducedMotion.addEventListener("change", () => {

            targetX = 0;
            targetY = 0;

            startAnimation();

        });

    }


    /* =====================================
       FUSION ROBOT ASSISTANT
    ===================================== */

    const assistantToggle = document.getElementById(
        "assistantToggle"
    );

    const assistantPopup = document.getElementById(
        "assistantPopup"
    );

    const closeAssistant = document.getElementById(
        "closeAssistant"
    );

    const robotAvatar = document.getElementById(
        "robotAvatar"
    );

    const voiceWave = document.getElementById(
        "voiceWave"
    );

    const voiceStatus = document.getElementById(
        "voiceStatus"
    );

    const replayVoice = document.getElementById(
        "replayVoice"
    );

    if (
        !assistantToggle ||
        !assistantPopup ||
        !closeAssistant ||
        !robotAvatar ||
        !voiceWave ||
        !voiceStatus ||
        !replayVoice
    ) return;


    /* WELCOME MESSAGE */

    const welcomeMessage =
        "Hello! Welcome to Fusion Engineering. " +
        "Your trusted partner in precision manufacturing " +
        "and sheet metal fabrication. " +
        "Explore our products and manufacturing capabilities. " +
        "Thank you for visiting Fusion Engineering.";


    let currentSpeech = null;

    const speechSupported =
        "speechSynthesis" in window &&
        "SpeechSynthesisUtterance" in window;


    /* =====================================
       ROBOT SPEAKING ANIMATION
    ===================================== */

    function startSpeaking() {

        robotAvatar.classList.add("speaking");

        voiceWave.classList.add("active");

        voiceStatus.textContent = "Speaking...";

    }


    function stopSpeaking() {

        robotAvatar.classList.remove("speaking");

        voiceWave.classList.remove("active");

        voiceStatus.textContent = "Welcome to Fusion";

    }


    /* =====================================
       STOP VOICE
    ===================================== */

    function stopVoice() {

        currentSpeech = null;

        if (speechSupported) {

            window.speechSynthesis.cancel();

        }

        stopSpeaking();

    }


    /* =====================================
       WELCOME VOICE
    ===================================== */

    function speakWelcome() {

        if (!speechSupported) {

            voiceStatus.textContent =
                "Voice is not supported in this browser.";

            return;

        }

        stopVoice();

        const speech = new SpeechSynthesisUtterance(
            welcomeMessage
        );

        currentSpeech = speech;

        speech.lang = "en-IN";

        speech.rate = 0.9;

        speech.pitch = 1.05;

        speech.volume = 0.9;


        /* SELECT ENGLISH VOICE */

        const voices = window.speechSynthesis.getVoices();

        const selectedVoice =

            voices.find(
                voice => voice.lang === "en-IN"
            ) ||

            voices.find(
                voice => voice.lang === "en-GB"
            ) ||

            voices.find(
                voice => voice.lang === "en-US"
            ) ||

            voices.find(
                voice => voice.lang.startsWith("en")
            );

        if (selectedVoice) {

            speech.voice = selectedVoice;

            speech.lang = selectedVoice.lang;

        }


        /* WHEN VOICE STARTS */

        speech.onstart = function () {

            if (currentSpeech !== speech) return;

            startSpeaking();

        };


        /* WHEN VOICE ENDS */

        speech.onend = function () {

            if (currentSpeech !== speech) return;

            currentSpeech = null;

            stopSpeaking();

            voiceStatus.textContent =
                "Thank you for visiting!";

        };


        /* HANDLE VOICE ERRORS */

        speech.onerror = function () {

            if (currentSpeech !== speech) return;

            currentSpeech = null;

            stopSpeaking();

            voiceStatus.textContent =
                "Voice unavailable. Try Replay Welcome.";

        };


        /* START VOICE */

        voiceStatus.textContent = "Preparing voice...";

        window.speechSynthesis.speak(speech);

    }


    /* =====================================
       OPEN ASSISTANT POPUP
    ===================================== */

    function openPopup() {

        assistantPopup.hidden = false;

        assistantToggle.setAttribute(
            "aria-expanded",
            "true"
        );

        assistantToggle.setAttribute(
            "aria-label",
            "Close Fusion Assistant"
        );

        closeAssistant.focus();

        speakWelcome();

    }


    /* =====================================
       CLOSE ASSISTANT POPUP
    ===================================== */

    function closePopup() {

        assistantPopup.hidden = true;

        assistantToggle.setAttribute(
            "aria-expanded",
            "false"
        );

        assistantToggle.setAttribute(
            "aria-label",
            "Open Fusion Assistant"
        );

        stopVoice();

        assistantToggle.focus();

    }


    /* ROBOT ICON CLICK */

    assistantToggle.addEventListener("click", () => {

        if (assistantPopup.hidden) {

            openPopup();

        } else {

            closePopup();

        }

    });


    /* CLOSE BUTTON CLICK */

    closeAssistant.addEventListener("click", () => {

        closePopup();

    });


    /* REPLAY WELCOME VOICE */

    replayVoice.addEventListener("click", () => {

        speakWelcome();

    });


    /* ESCAPE KEY CLOSE */

    document.addEventListener("keydown", (event) => {

        if (
            event.key === "Escape" &&
            !assistantPopup.hidden
        ) {

            closePopup();

        }

    });


    /* STOP VOICE WHEN LEAVING PAGE */

    window.addEventListener("pagehide", () => {

        stopVoice();

    });

});