document.addEventListener("DOMContentLoaded", () => {
    const btnUsuario = document.getElementById("btnUsuario");
    const dropdownUsuario = document.getElementById("dropdownUsuario");

    if (btnUsuario && dropdownUsuario) {
        // Abrir/Cerrar al hacer clic en el ícono
        btnUsuario.addEventListener("click", (e) => {
            e.stopPropagation();
            dropdownUsuario.classList.toggle("mostrar");
        });

        // Cerrar si se hace clic fuera del menú
        document.addEventListener("click", (e) => {
            if (!dropdownUsuario.contains(e.target) && e.target !== btnUsuario) {
                dropdownUsuario.classList.remove("mostrar");
            }
        });
    }
});