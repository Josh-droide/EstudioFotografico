// ==========================================
// CODIGO  DEL CARRUSEL 
// ==========================================

document.addEventListener("DOMContentLoaded", () => {
    
    const slides = document.querySelectorAll(".carousel-item");
    let currentIndex = 0;
    const intervalTime = 3000; // Cambia de imagen cada 3 segundos (3000 ms)

    // Función para mostrar la imagen actual y ocultar las demás
    function showSlide(index) {
        slides.forEach((slide, i) => {
            if (i === index) {
                slide.classList.add("active");
            } else {
                slide.classList.remove("active");
            }
        });
    }

    // Función para pasar a la siguiente imagens
    function nextSlide() {
        currentIndex++;
        // Si llega al final, vuelve a empezar
        if (currentIndex >= slides.length) {
            currentIndex = 0;
        }
        showSlide(currentIndex);
    }

    // Iniciar el intervalo automático
    setInterval(nextSlide, intervalTime);
});