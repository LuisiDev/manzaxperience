// src/js/splash.js
export function initSplashScreen() {
    const splashScreen = document.getElementById("splash-screen");
    const splashLogo = document.getElementById("splash-logo");
    const splashTextWrapper = document.getElementById("splash-text-wrapper");
    const splashText = document.getElementById("splash-text");
    const mainContent = document.getElementById("main-content");
    const body = document.body;

    if (!splashScreen || !splashLogo || !splashTextWrapper || !splashText || !mainContent) return;

    // 1. Mostrar el logo desde abajo (centrado porque el texto mide 0)
    requestAnimationFrame(() => {
        setTimeout(() => {
            splashLogo.classList.remove("opacity-0", "translate-y-8");
            splashLogo.classList.add("opacity-100", "translate-y-0");
        }, 100);
    });

    // 2. Expandir el contenedor al ancho exacto del SVG para empujar el logo sin recortar letras
    setTimeout(() => {
        const targetWidth = Math.ceil(splashText.getBoundingClientRect().width);

        splashTextWrapper.classList.remove("max-w-0", "opacity-0");
        splashTextWrapper.style.maxWidth = `${targetWidth}px`;
        splashTextWrapper.classList.add("opacity-100");

        splashText.classList.remove("-translate-x-8");
        splashText.classList.add("translate-x-0");
    }, 1000);

    // 3. Desvanecer y mostrar la app
    setTimeout(() => {
        splashScreen.classList.remove("opacity-100");
        splashScreen.classList.add("opacity-0");

        setTimeout(() => {
            splashScreen.classList.add("hidden");
            body.classList.remove("no-scroll");
            mainContent.classList.add("visible");
        }, 1000);
    }, 3200);
}