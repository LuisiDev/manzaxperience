// src/index.js
import 'flowbite';
import 'flowbite/dist/flowbite.min.css';
import './styles/input.css'; 
import './styles/main.css';
import './styles/splash.css';
import { initSplashScreen } from './js/splash.js';

// Ejecutar splash screen cuando el DOM cargue
document.addEventListener("DOMContentLoaded", () => {
    initSplashScreen();
});

// Cargar fuente
const playballFont = document.createElement('link');
playballFont.rel = 'stylesheet';
playballFont.href = 'https://fonts.googleapis.com/css2?family=Playball&display=swap';
document.head.appendChild(playballFont);