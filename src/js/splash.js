// src/js/splash.js
export function initSplashScreen() {
    const splashScreen = document.getElementById("splash-screen");
    const splashLogo = document.getElementById("splash-logo");
    const splashTextWrapper = document.getElementById("splash-text-wrapper");
    const splashText = document.getElementById("splash-text");
    const mainContent = document.getElementById("main-content");
    const body = document.body;

    if (!splashScreen || !splashLogo || !splashTextWrapper || !splashText || !mainContent) return;

    // 1. Mostrar el logo desde abajo (Como el texto mide 0, el logo sale exactamente en el centro)
    requestAnimationFrame(() => {
        setTimeout(() => {
            splashLogo.classList.remove("opacity-0", "translate-y-8");
            splashLogo.classList.add("opacity-100", "translate-y-0");
        }, 100);
    });

    // 2. Expandir el espacio del texto (Esto empuja el logo a la izquierda suavemente)
    setTimeout(() => {
        // Hacemos crecer el contenedor del texto
        splashTextWrapper.classList.remove("max-w-0", "opacity-0");
        splashTextWrapper.classList.add("max-w-[500px]", "opacity-100");
        
        // Hacemos que el texto se deslice a su posición original
        splashText.classList.remove("-translate-x-8");
        splashText.classList.add("translate-x-0");
    }, 1000); // Esperamos 1 segundo para que el logo termine de subir

    // 3. Desvanecer y mostrar la app
    setTimeout(() => {
        splashScreen.classList.remove("opacity-100");
        splashScreen.classList.add("opacity-0");
        
        setTimeout(() => {
            splashScreen.classList.add("hidden");
            body.classList.remove("no-scroll");
            mainContent.classList.add("visible");
        }, 1000); 
    }, 3200); // Aumenté el tiempo total a 3.2 segundos para que la animación completa luzca bien
}