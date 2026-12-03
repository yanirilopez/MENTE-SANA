/**
 * Calculadora de IMC (Mente Sana AYAX)
 *
 * Calcula el Índice de Masa Corporal (IMC) con el peso y la estatura que el
 * usuario escribe en la página Salud_Fisica.html. Muestra el resultado y la
 * categoría en la página, cambia la clase del resultado para que tenga el
 * color de su categoría y abre una ventana con un consejo de salud.
 *
 * Nombres: la función y las variables de más de una palabra van en camelCase
 * (primera palabra en minúscula y las siguientes con mayúscula inicial),
 * por ejemplo calculaIMC y contenedorResultado.
 *
 * @author  Liz Yaniri Lopez Martinez
 * @version 1.0
 */

/**
 * Calcula el IMC y lo muestra en la página.
 *
 * Lee el peso (en kilogramos) y la estatura (en metros) de los campos "peso"
 * y "estatura". Si alguno no es un número válido o es menor o igual a cero,
 * muestra un aviso y termina. Si son válidos, calcula el IMC con la fórmula
 * peso / (estatura * estatura) y lo clasifica así:
 * - Menor de 18.5: Bajo peso (clase "bajo-peso")
 * - De 18.5 a 24.9: Peso saludable (clase "peso-saludable")
 * - De 25 a 29.9: Sobrepeso (clase "sobrepeso")
 * - De 30 en adelante: Obesidad (clase "obesidad")
 *
 * @param {number} peso: Peso en kilogramos que escribió el usuario
 * @param {number} estatura: Estatura en metros que escribió el usuario
 * @param {HTMLElement} contenedorResultado (camelCase): Texto de la página
 *        donde se muestra el resultado
 * @param {number} imc: Valor del IMC calculado
 * @param {string} clasificacion: Nombre de la categoría del IMC
 * @param {string} consejo: Mensaje que se muestra en la ventana emergente
 * @return void: No devuelve ningún valor
 */
function calculaIMC() {

    const peso = parseFloat(document.getElementById('peso').value);
    const estatura = parseFloat(document.getElementById('estatura').value);
    const contenedorResultado = document.getElementById('resultado-texto');

    // Si los datos no son válidos, se avisa al usuario y no se calcula nada
    if (isNaN(peso) || isNaN(estatura) || peso <= 0 || estatura <= 0) {
        contenedorResultado.innerHTML =
            "Por favor, ingresa un peso y una estatura válidos.";
        contenedorResultado.className = "";
        return;
    }

    const imc = peso / (estatura * estatura);

    let clasificacion = "";
    let consejo = "";

    // Se elige la categoría, el consejo y la clase de color según el IMC
    if (imc < 18.5) {

        clasificacion = "Bajo peso";
        consejo =
            "¡Come bien y cuida de ti! Procura tener una alimentación " +
            "completa y suficiente para que tu cuerpo tenga la energía " +
            "que necesita.";
        contenedorResultado.className = "bajo-peso";

    } else if (imc < 25) {

        clasificacion = "Peso saludable";
        consejo =
            "¡Vas muy bien! Sigue comiendo variado, mantente activo y " +
            "descansa lo suficiente.";
        contenedorResultado.className = "peso-saludable";

    } else if (imc < 30) {

        clasificacion = "Sobrepeso";
        consejo =
            "¡Cuida tu salud! Procura comer de forma equilibrada, " +
            "moderar los alimentos con mucha azúcar y mantenerte activo.";
        contenedorResultado.className = "sobrepeso";

    } else {

        clasificacion = "Obesidad";
        consejo =
            "Tu salud es importante. Intenta mantener hábitos saludables " +
            "y busca orientación de un profesional de salud que pueda " +
            "ayudarte.";
        contenedorResultado.className = "obesidad";
    }

    // Se muestra el IMC con un decimal y su categoría
    contenedorResultado.innerHTML = `
        Tu IMC es: <strong>${imc.toFixed(1)}</strong><br>
        Categoría: <strong>${clasificacion}</strong>
    `;

    // Ventana emergente con consejo
    alert("Consejo de salud\n\n" + consejo);
}
