document.addEventListener("DOMContentLoaded", () => {
    const btnSubir = document.getElementById("btnSubir");
    if (btnSubir) {
        window.addEventListener("scroll", () => {
            btnSubir.style.display = window.scrollY > 250 ? "block" : "none";
        });
        btnSubir.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }

    const txtMensaje = document.getElementById("mensaje");
    const contadorMensaje = document.getElementById("contadorMensaje");
    if (txtMensaje && contadorMensaje) {
        txtMensaje.addEventListener("input", () => {
            const actual = txtMensaje.value.length;
            contadorMensaje.textContent = `${actual} / 500 caracteres`;
            contadorMensaje.style.color = actual >= 450 ? "#b8425a" : "#6b4e73";
        });
    }

    const checkAnonimo = document.getElementById("anonimo");
    const inputNombre = document.getElementById("nombre");
    const contadorNombre = document.getElementById("contadorNombre");

    if (checkAnonimo && inputNombre) {
        const actualizarEstadoAnonimo = () => {
            if (checkAnonimo.checked) {
                inputNombre.value = "Anónimo";
                inputNombre.readOnly = true;
                inputNombre.style.opacity = "0.75";
                if (contadorNombre) {
                    contadorNombre.textContent = "Modo anónimo activado";
                }
            } else {
                if (inputNombre.value === "Anónimo") {
                    inputNombre.value = "";
                }
                inputNombre.readOnly = false;
                inputNombre.style.opacity = "1";
                if (contadorNombre) {
                    contadorNombre.textContent = `${inputNombre.value.length} / 50 caracteres`;
                }
            }
        };

        checkAnonimo.addEventListener("change", actualizarEstadoAnonimo);

        inputNombre.addEventListener("input", () => {
            if (inputNombre.value.length > 50) {
                inputNombre.value = inputNombre.value.slice(0, 50);
            }
            if (contadorNombre && !checkAnonimo.checked) {
                contadorNombre.textContent = `${inputNombre.value.length} / 50 caracteres`;
            }
        });

        actualizarEstadoAnonimo();
    }

    const inputCorreo = document.getElementById("correo");
    const contadorCorreo = document.getElementById("contadorCorreo");
    if (inputCorreo && contadorCorreo) {
        inputCorreo.addEventListener("input", () => {
            if (inputCorreo.value.length > 60) {
                inputCorreo.value = inputCorreo.value.slice(0, 60);
            }
            const actual = inputCorreo.value.length;
            contadorCorreo.textContent = `${actual} / 60 caracteres`;
            contadorCorreo.style.color = actual >= 55 ? "#b8425a" : "#6b4e73";
        });
    }

    const formBullying = document.getElementById("formBullying");
    const barraProgreso = document.getElementById("barraProgreso");
    const textoProgreso = document.getElementById("textoProgreso");

    if (formBullying && textoProgreso) {
        const actualizarProgreso = () => {
            const grupos = new Set();
            const marcados = formBullying.querySelectorAll('input[type="radio"]:checked');
            marcados.forEach(radio => grupos.add(radio.name));

            const total = 26;
            const porcentaje = Math.round((grupos.size / total) * 100);
            if (barraProgreso) barraProgreso.style.width = porcentaje + "%";
            textoProgreso.textContent = `Has contestado ${grupos.size} de ${total} preguntas`;
            const falta = document.getElementById("mensaje-falta");
            if (falta) falta.textContent = grupos.size < total ? `Te faltan ${total - grupos.size} por contestar` : "¡Ya contestaste todo! Ya puedes enviar.";
        };

        formBullying.addEventListener("change", actualizarProgreso);
        actualizarProgreso();
    }
});