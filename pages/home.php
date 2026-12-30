<link rel="stylesheet" href="assets/css/home.css">

<!-- =====================================
     FUSION ENGINEERING HERO SECTION
====================================== -->

<section class="fusion-hero">

    <div class="engineering-grid"></div>
    <div class="hero-light"></div>

    <div class="hero-container">

        <!-- LEFT SIDE CONTENT -->

        <div class="hero-content">

            <div class="hero-tag">

                <span></span>

                PRECISION
                <b>|</b>
                FABRICATION
                <b>|</b>
                MANUFACTURING

            </div>

            <h1 class="hero-title">

                <span class="metal-text">
                    FUSION
                </span>

                <span class="engineering-text">
                    ENGINEERING
                </span>

            </h1>

            <div class="hero-line"></div>

            <p class="hero-description">

                Integrated laser cutting, CNC bending,
                welding and fabrication solutions for
                diverse industrial requirements.

            </p>

            <a href="index.php?page=products"
               class="hero-button">

                <span>Explore Products</span>

                <span class="button-arrow">→</span>

            </a>

        </div>

        <!-- RIGHT SIDE MACHINE IMAGE -->

        <div class="hero-visual">

            <div class="technical-ring ring-one"></div>

            <div class="technical-ring ring-two"></div>

            <div class="technical-ring ring-three"></div>

            <div class="machine-frame">

                <div class="machine-image">

                    <img
                        src="assets/images/laser-cutting.png"
                        alt="Fusion Engineering Precision Laser Cutting"
                    >

                    <div class="image-shine"></div>

                </div>

            </div>

        </div>

    </div>

    <!-- METALLIC ANIMATED WAVES -->

    <div class="hero-waves" aria-hidden="true">

        <svg viewBox="0 0 1440 180"
             preserveAspectRatio="none">

            <defs>

                <linearGradient
                    id="fusionSilver"
                    x1="0%"
                    y1="0%"
                    x2="100%"
                    y2="100%">

                    <stop offset="0%"
                          stop-color="#64798c"/>

                    <stop offset="25%"
                          stop-color="#ffffff"/>

                    <stop offset="50%"
                          stop-color="#aabac9"/>

                    <stop offset="75%"
                          stop-color="#ffffff"/>

                    <stop offset="100%"
                          stop-color="#64798c"/>

                </linearGradient>

                <linearGradient id="fusionBlue">

                    <stop offset="0%"
                          stop-color="#032b58"/>

                    <stop offset="35%"
                          stop-color="#00bfff"/>

                    <stop offset="65%"
                          stop-color="#0059ac"/>

                    <stop offset="100%"
                          stop-color="#032b58"/>

                </linearGradient>

            </defs>

            <path
                class="wave-silver"
                fill="url(#fusionSilver)"
                d="M-100,80 C250,-30 500,210 850,100
                   S1200,10 1540,65 V180 H-100 Z"
            />

            <path
                class="wave-blue"
                fill="url(#fusionBlue)"
                d="M-100,100 C300,-20 500,240 900,120
                   S1250,30 1540,95 V180 H-100 Z"
            />

            <path
                class="wave-front"
                fill="#03172d"
                d="M-100,125 C300,20 500,260 900,145
                   S1250,60 1540,125 V180 H-100 Z"
            />

        </svg>

    </div>

</section>


<!-- =====================================
     FUSION AI ROBOT ASSISTANT
====================================== -->

<div class="fusion-assistant">

    <!-- ASSISTANT POPUP -->

    <div class="assistant-popup"
         id="assistantPopup"
         role="region"
         aria-label="Fusion Assistant"
         hidden>

        <!-- POPUP HEADER -->

        <div class="assistant-header">

            <div class="assistant-header-info">

                <h3>Fusion Assistant</h3>

                <span>Virtual Voice Assistant</span>

            </div>

            <button
                type="button"
                id="closeAssistant"
                aria-label="Close assistant">

                &times;

            </button>

        </div>

        <!-- POPUP BODY -->

        <div class="assistant-body">

            <!-- ANIMATED ROBOT -->

            <div class="robot-avatar"
                 id="robotAvatar"
                 aria-hidden="true">

                <div class="robot-antenna"></div>

                <div class="robot-head">

                    <div class="robot-ear robot-ear-left">
                    </div>

                    <div class="robot-ear robot-ear-right">
                    </div>

                    <div class="robot-face">

                        <div class="robot-eyes">

                            <span></span>

                            <span></span>

                        </div>

                        <div class="robot-mouth"></div>

                    </div>

                </div>

                <div class="robot-neck"></div>

            </div>

            <!-- WELCOME MESSAGE -->

            <h3 class="assistant-welcome">

                Hello! Welcome to Fusion Engineering.

            </h3>

            <p class="assistant-description">

                Your trusted partner in precision
                manufacturing and sheet metal fabrication.

            </p>

            <!-- ANIMATED VOICE WAVES -->

            <div class="voice-wave"
                 id="voiceWave"
                 aria-hidden="true">

                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>

            </div>

            <!-- VOICE STATUS -->

            <div class="voice-status"
                 id="voiceStatus"
                 aria-live="polite">

                Welcome to Fusion

            </div>

            <!-- REPLAY VOICE BUTTON -->

            <button
                type="button"
                id="replayVoice"
                class="replay-voice">

                Replay Welcome

            </button>

        </div>

        <!-- POPUP FOOTER -->

        <div class="assistant-footer">

            Fusion Engineering | Virtual Assistant

        </div>

    </div>


    <!-- FLOATING ROBOT ICON -->

    <button
        type="button"
        class="assistant-toggle"
        id="assistantToggle"
        aria-label="Open Fusion Assistant"
        aria-expanded="false"
        aria-controls="assistantPopup"
        title="Fusion Assistant">

        <svg
            viewBox="0 0 64 64"
            width="42"
            height="42"
            aria-hidden="true">

            <!-- ANTENNA -->

            <path
                d="M32 5V15"
                stroke="#ffffff"
                stroke-width="4"
            />

            <circle
                cx="32"
                cy="5"
                r="4"
                fill="#00d5ff"
            />

            <!-- LEFT EAR -->

            <rect
                x="3"
                y="26"
                width="8"
                height="18"
                rx="4"
                fill="#a8c8df"
            />

            <!-- RIGHT EAR -->

            <rect
                x="53"
                y="26"
                width="8"
                height="18"
                rx="4"
                fill="#a8c8df"
            />

            <!-- ROBOT HEAD -->

            <rect
                x="10"
                y="15"
                width="44"
                height="40"
                rx="15"
                fill="#ffffff"
            />

            <!-- ROBOT FACE -->

            <rect
                x="15"
                y="23"
                width="34"
                height="25"
                rx="10"
                fill="#062c49"
            />

            <!-- LEFT EYE -->

            <circle
                cx="24"
                cy="33"
                r="4"
                fill="#00cfff"
            />

            <!-- RIGHT EYE -->

            <circle
                cx="40"
                cy="33"
                r="4"
                fill="#00cfff"
            />

            <!-- ROBOT SMILE -->

            <path
                d="M27 41 Q32 46 37 41"
                stroke="#00cfff"
                stroke-width="2"
                fill="none"
            />

        </svg>

    </button>

</div>


<!-- HOME PAGE JAVASCRIPT -->

<script src="assets/js/home.js" defer></script>