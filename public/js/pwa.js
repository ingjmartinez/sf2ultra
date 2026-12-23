const workerUrl = document.currentScript.dataset.serviceWorker;
const standalone = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone;
const appleMobile = /iPhone|iPad|iPod/.test(navigator.userAgent)
    || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);

if (!standalone && appleMobile && window.isSecureContext) {
    document.querySelectorAll('[data-app-install]').forEach((instructions) => {
        instructions.hidden = false;
    });
}

if (window.isSecureContext && 'serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register(workerUrl).catch((error) => {
            console.warn('No se pudo activar el modo sin conexión de SF2.', error);
        });
    }, { once: true });
}
