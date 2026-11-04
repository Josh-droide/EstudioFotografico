// ==========================================
// LÓGICA DE LOGIN CON ROLES
// ==========================================

document.addEventListener("DOMContentLoaded", () => {
    const formLogin = document.getElementById("formLogin");

    if (formLogin) {
        formLogin.addEventListener("submit", function(e) {
            e.preventDefault(); // Evita recargar la página

            const formData = new FormData(this);

            fetch('login.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                console.log("Respuesta del servidor:", data); // Para ver qué está llegando en la consola

                // Buscamos si la respuesta contiene la palabra clave
                if (data.includes("Login exitoso:usuario")) {
                    window.location.href = "panel_usuario.php"; 
                } 
                else if (data.includes("Login exitoso:admin")) {
                    window.location.href = "panel_admin.php"; 
                } 
                else {
                    // Si no es ninguna de las dos, mostramos la alerta limpia
                    alert(data.trim()); 
                }
            })
            .catch(error => {
                console.error("Error al conectar con el servidor:", error);
                alert("Error de conexión con el servidor.");
            });
        });
    }
});