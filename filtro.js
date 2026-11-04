document.addEventListener("DOMContentLoaded", () => {

            const filtros = document.querySelectorAll(".filtro");

            const fotografias =
                document.querySelectorAll(".foto-portafolio");

            filtros.forEach((boton) => {

                boton.addEventListener("click", () => {

                    const categoria = boton.dataset.categoria;

                    // Actualizar el filtro seleccionado

                    filtros.forEach((filtro) => {

                        filtro.classList.remove("activo");
                        filtro.setAttribute("aria-pressed", "false");

                    });

                    boton.classList.add("activo");
                    boton.setAttribute("aria-pressed", "true");


                    // Mostrar las fotografías de la categoría

                    fotografias.forEach((foto) => {

                        const coincide =
                            categoria === "todos" ||
                            foto.dataset.categoria === categoria;

                        foto.classList.toggle("oculta", !coincide);

                    });

                });

            });

        });