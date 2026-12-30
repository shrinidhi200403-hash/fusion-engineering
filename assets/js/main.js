// =================================
// PREMIUM HERO MOUSE INTERACTION
// =================================

document.addEventListener("DOMContentLoaded", function () {

    const visual = document.querySelector(".hero-visual");
    const frame = document.querySelector(".hero-frame");

    if (!visual || !frame) return;

    const allowMotion = window.matchMedia(
        "(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)"
    );

    visual.addEventListener("pointermove", function (event) {

        if (!allowMotion.matches) return;

        const rect = visual.getBoundingClientRect();

        const x = (event.clientX - rect.left) / rect.width;
        const y = (event.clientY - rect.top) / rect.height;

        const rotateX = (0.5 - y) * 7;
        const rotateY = (x - 0.5) * 7;

        frame.style.setProperty("--rx", rotateX + "deg");
        frame.style.setProperty("--ry", rotateY + "deg");

        frame.style.setProperty("--mx", x * 100 + "%");
        frame.style.setProperty("--my", y * 100 + "%");

    });

    function resetFrame() {

        frame.style.setProperty("--rx", "0deg");
        frame.style.setProperty("--ry", "0deg");

        frame.style.setProperty("--mx", "50%");
        frame.style.setProperty("--my", "50%");

    }

    visual.addEventListener("pointerleave", resetFrame);

    window.addEventListener("blur", resetFrame);

});