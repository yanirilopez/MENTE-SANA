
const formulario = document.getElementById("formTest");
const resultado = document.getElementById("resultadoTest");

formulario.addEventListener("submit", function(event) {
    event.preventDefault();

    let suma = 0;

    for (let i = 1; i <= 5; i++) {
        const respuesta = document.querySelector(
            `input[name="p${i}"]:checked`
        );

        suma += Number(respuesta.value);
    }

    // Puntaje bruto: de 0 a 25
    // Porcentaje: de 0 a 100
    const porcentaje = suma * 4;

    document.getElementById("puntaje").textContent = porcentaje;

    const titulo = document.getElementById("tituloResultado");
    const mensaje = document.getElementById("mensajeResultado");
    const recomendacion = document.getElementById("recomendacion");

    if (suma < 13) {
        titulo.textContent = "Tu bienestar podría necesitar atención";

        mensaje.textContent =
            "Tus respuestas indican un nivel de bienestar bajo durante " +
            "las últimas dos semanas. Esto no significa que tengas un " +
            "trastorno, pero sí puede ser útil hablar con alguien de confianza " +
            "o con un profesional de salud mental.";

        recomendacion.textContent =
            "Busca apoyo si te has sentido así, especialmente si esto " +
            "afecta tus actividades diarias. No tienes que afrontarlo solo.";
    } else {
        titulo.textContent = "Tu bienestar se encuentra en un rango favorable";

        mensaje.textContent =
            "Tus respuestas reflejan un nivel de bienestar favorable " +
            "en este cuestionario. Aun así, tus emociones pueden cambiar " +
            "y siempre merecen atención.";

        recomendacion.textContent =
            "Continúa cuidando tu descanso, tus relaciones, tus actividades " +
            "favoritas y tu salud emocional.";
    }

    resultado.hidden = false;
    resultado.scrollIntoView({
        behavior: "smooth",
        block: "start"
    });
});

document.getElementById("reiniciarTest").addEventListener("click", function() {
    formulario.reset();
    resultado.hidden = true;

    formulario.scrollIntoView({
        behavior: "smooth",
        block: "start"
    });
});
