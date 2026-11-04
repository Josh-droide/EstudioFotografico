// ==========================================
// LÓGICA DE REGISTRO CONECTADA A PHP/MYSQL
// ==========================================

document.addEventListener("DOMContentLoaded", () => {
    const formRegistro = document.getElementById("formRegistro");

    if (formRegistro) {
        formRegistro.addEventListener("submit", function(e) {
            e.preventDefault(); // Evita que la página se recargue

            // Empaquetamos los datos del formulario
            const formData = new FormData(this);

            // Enviamos los datos al archivo PHP
            fetch('registrar.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text()) // Recibimos la respuesta del PHP
            .then(data => {
                alert(data); // Muestra "Registro exitoso" o el error
                
                if (data === "Registro exitoso") {
                    // Si todo sale bien, redirigimos al login
                    window.location.href = "login.html"; 
                }
            })
            .catch(error => {
                console.error("Error al conectar con el servidor:", error);
                alert("Error de conexión con el servidor.");
            });
        });
    }
});