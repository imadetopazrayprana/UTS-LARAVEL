import './bootstrap';
import * as bootstrap from 'bootstrap';
document.addEventListener("DOMContentLoaded", () => {
    const menuBtn = document.querySelector("#menu-button");
    const menu = document.querySelector("#menu");

    if (menuBtn && menu) {
        menuBtn.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });
    }
});
// =======================================================
// 2. SCRIPT PREVIEW GAMBAR ANDA (YANG SEBELUMNYA)
// =======================================================
const gambarInput = document.getElementById('gambarInput');
const imagePreview = document.getElementById('imagePreview');

// Jika kedua elemen (input & preview) ada di halaman ini...
if (gambarInput && imagePreview) {
    
    // ... baru kita tambahkan event listener
    gambarInput.addEventListener('change', function() {
        const file = this.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function(e) {
                imagePreview.setAttribute('src', e.target.result);
            }

            reader.readAsDataURL(file);
        }
    });
}