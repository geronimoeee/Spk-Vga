// Mengubah token warna CSS (oklch) menjadi angka yang dimengerti Three.js, Vanta, dan Lottie.
window.warnaToken = (function () {
    const k = document.createElement('canvas');
    k.width = k.height = 1;
    const c = k.getContext('2d', { willReadFrequently: true });
    return nama => {
        const css = getComputedStyle(document.documentElement).getPropertyValue(nama).trim();
        c.fillStyle = css;
        c.fillRect(0, 0, 1, 1);
        const [r, g, b] = c.getImageData(0, 0, 1, 1).data;
        return { css, angka: (r << 16) | (g << 8) | b, rgb: [r / 255, g / 255, b / 255] };
    };
})();
