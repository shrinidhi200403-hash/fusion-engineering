document.addEventListener("DOMContentLoaded", function () {

    const voiceButton = document.getElementById("voiceGuidance");
    const stopButton = document.getElementById("stopNavigationVoice");
    const language = document.getElementById("navigationLanguage");
    const wave = document.getElementById("navigationVoiceWave");
    const status = document.getElementById("navigationStatus");
    const directions = document.getElementById("getDirections");

    // Tamil MP3 Audio

    const tamilAudio = new Audio(
        "assets/audio/tamil-location.mp3"
    );

    tamilAudio.preload = "auto";
    tamilAudio.volume = 1;

    let currentSpeech = null;
    let playbackId = 0;

    const supported =
        "speechSynthesis" in window &&
        "SpeechSynthesisUtterance" in window;

    function showStatus(message) {
        if (status) {
            status.textContent = message;
        }
    }

    // Default Tamil Language

    if (language) {
        language.value = "ta-IN";
    }

    showStatus(
        "தமிழில் கேட்க Voice Guidance பட்டனை அழுத்தவும்."
    );

    // Start Animation

    function startAnimation() {

        wave?.classList.add("active");

        if (stopButton) {
            stopButton.hidden = false;
        }
    }

    // Stop Animation

    function stopAnimation() {

        wave?.classList.remove("active");

        if (stopButton) {
            stopButton.hidden = true;
        }
    }

    // Stop Voice

    function stopVoice() {

        playbackId++;

        tamilAudio.pause();
        tamilAudio.currentTime = 0;

        currentSpeech = null;

        if (supported) {
            window.speechSynthesis.cancel();
        }

        stopAnimation();
    }

    // Play Tamil Audio

    async function playTamilVoice() {

        const id = playbackId;

        try {

            await tamilAudio.play();

            if (id !== playbackId) return;

            startAnimation();

            showStatus(
                "தமிழில் வழிகாட்டுதல் நடைபெறுகிறது..."
            );

        } catch (error) {

            if (id !== playbackId) return;

            stopAnimation();

            showStatus(
                "Tamil audio could not be played."
            );

            console.error("Tamil audio error:", error);
        }
    }

    // Tamil Audio Completed

    tamilAudio.addEventListener("ended", function () {

        stopAnimation();

        showStatus(
            "நன்றி! பாதுகாப்பாக பயணம் செய்யுங்கள்."
        );
    });

    // English Voice

    function playEnglishVoice() {

        if (!supported) {

            showStatus(
                "English voice is not supported."
            );

            return;
        }

        const message =
            "Welcome to Fusion Engineering. " +
            "Our company is located at 124 A, " +
            "Bharathy Street, Arunachalagounder Thottam, " +
            "Chinnavedampatti, Coimbatore, Tamil Nadu. " +
            "Click Get Directions to navigate to our company. " +
            "Thank you. Have a safe journey.";

        const speech = new SpeechSynthesisUtterance(
            message
        );

        currentSpeech = speech;

        speech.lang = "en-IN";
        speech.rate = 0.9;
        speech.pitch = 1;
        speech.volume = 1;

        const voices =
            window.speechSynthesis.getVoices();

        const englishVoice =
            voices.find(v => v.lang === "en-IN") ||
            voices.find(v => v.lang.startsWith("en"));

        if (englishVoice) {
            speech.voice = englishVoice;
            speech.lang = englishVoice.lang;
        }

        speech.onstart = function () {

            if (currentSpeech !== speech) return;

            startAnimation();

            showStatus(
                "Voice guidance is speaking..."
            );
        };

        speech.onend = function () {

            if (currentSpeech !== speech) return;

            currentSpeech = null;

            stopAnimation();

            showStatus(
                "Thank you. Have a safe journey!"
            );
        };

        speech.onerror = function () {

            if (currentSpeech !== speech) return;

            currentSpeech = null;

            stopAnimation();

            showStatus(
                "Unable to play English voice."
            );
        };

        window.speechSynthesis.speak(speech);
    }

    // Voice Guidance Button

    voiceButton?.addEventListener("click", function () {

        stopVoice();

        const selectedLanguage =
            language?.value || "ta-IN";

        if (selectedLanguage === "ta-IN") {

            playTamilVoice();

        } else {

            playEnglishVoice();
        }
    });

    // Stop Voice Button

    stopButton?.addEventListener("click", function () {

        stopVoice();

        showStatus(
            language?.value === "ta-IN"
                ? "குரல் வழிகாட்டுதல் நிறுத்தப்பட்டது."
                : "Voice guidance stopped."
        );
    });

    // Change Language

    language?.addEventListener("change", function () {

        stopVoice();

        showStatus(
            language.value === "ta-IN"
                ? "தமிழில் கேட்க Voice Guidance பட்டனை அழுத்தவும்."
                : "Click Voice Guidance to hear our location."
        );
    });

    // Google Maps Directions

    directions?.addEventListener("click", function () {

        stopVoice();

        showStatus(
            language?.value === "ta-IN"
                ? "கூகுள் மேப்ஸ் மூலம் வழியை அறிந்து கொள்ளலாம்."
                : "Opening Google Maps directions."
        );
    });

    // Customer Star Rating

    const stars = document.querySelectorAll(
        "#starRating button"
    );

    const ratingValue = document.getElementById(
        "ratingValue"
    );

    const ratingText = document.getElementById(
        "ratingText"
    );

    let selectedRating = 0;

    const ratings = [
        "Select your rating",
        "Poor",
        "Fair",
        "Good",
        "Very Good",
        "Excellent"
    ];

    function updateStars(rating) {

        stars.forEach(star => {

            star.classList.toggle(
                "active",
                Number(star.dataset.rating) <= rating
            );
        });
    }

    stars.forEach(star => {

        star.addEventListener("click", function () {

            selectedRating = Number(
                star.dataset.rating
            );

            if (ratingValue) {
                ratingValue.value = selectedRating;
            }

            if (ratingText) {
                ratingText.textContent =
                    selectedRating + "/5 - " +
                    ratings[selectedRating];
            }

            updateStars(selectedRating);

            stars.forEach(button => {

                button.setAttribute(
                    "aria-pressed",
                    String(
                        Number(button.dataset.rating) ===
                        selectedRating
                    )
                );
            });
        });

        star.addEventListener("mouseenter", function () {

            updateStars(Number(star.dataset.rating));
        });

        star.addEventListener("mouseleave", function () {

            updateStars(selectedRating);
        });
    });

    // Review Validation

    document.getElementById("reviewForm")
        ?.addEventListener("submit", function (event) {

            if (selectedRating < 1 || selectedRating > 5) {

                event.preventDefault();

                const reviewStatus =
                    document.getElementById("reviewStatus");

                if (reviewStatus) {

                    reviewStatus.textContent =
                        "Please select a star rating.";
                }
            }
        });

    // Stop Voice When Leaving Page

    window.addEventListener("pagehide", stopVoice);

    console.log("Fusion Engineering MP3 Voice Ready");

});