'use strict';

function crearConsulta(titulo, mensaje) {
    return new Promise((resolver, rechazar) => {
        const dial = document.createElement("dialog");
        dial.className = "mi-modal consulta";
        dial.ariaLive = "assertive";

        const div = document.createElement("div");

        const tituloModal = document.createElement("h2");
        tituloModal.textContent = titulo;
        div.append(tituloModal);

        const texto = document.createElement("p");
        texto.textContent = mensaje;
        div.append(texto);

        const footer = document.createElement("footer");

        const cancelBtn = document.createElement("button");
        cancelBtn.type = "button";
        cancelBtn.textContent = "Cancelar";
        cancelBtn.className = "btn-cancelar";

        cancelBtn.addEventListener("click", () => {
            dial.close();
            dial.remove();
            resolver(false);
        });

        footer.append(cancelBtn);

        const ConfirmarBtn = document.createElement("button");
        ConfirmarBtn.textContent = "Aceptar";
        ConfirmarBtn.className = "btn-confirmar";
        footer.append(ConfirmarBtn);

        ConfirmarBtn.addEventListener("click", () => {
            dial.close();
            dial.remove();
            resolver(true);
        });

        div.append(footer);
        dial.append(div);

        dial.addEventListener("close", () => {
            dial.remove();
            resolver(false);
        });

        document.body.append(dial);
        dial.showModal();
    });
}

async function consulta(event, titulo, mensaje) {
    event.preventDefault();

    const destino = event.currentTarget.href;

    const respuesta = await crearConsulta(titulo, mensaje);

    if (respuesta) {
        window.location.href = destino;
    }
}