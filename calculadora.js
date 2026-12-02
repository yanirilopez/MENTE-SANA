
function calculaIMC() {

    const peso = parseFloat(document.getElementById('peso').value);
    const estatura = parseFloat(document.getElementById('estatura').value);
    const contenedorResultado = document.getElementById('resultado-texto');

    if (isNaN(peso) || isNaN(estatura) || peso <= 0 || estatura <= 0) {
        contenedorResultado.innerHTML = "Por favor, ingresa un peso y una estatura válidos.";
        contenedorResultado.className = "";
        return;
    }

    const imc = peso / (estatura * estatura);

    let clasificacion = "";
    let consejo = "";

    
if (imc < 18.5) {

    clasificacion = "Bajo peso";
    consejo = "¡Come bien y cuida de ti! Procura tener una alimentación completa y suficiente para que tu cuerpo tenga la energía que necesita.";
    contenedorResultado.className = "bajo-peso";

} else if (imc < 25) {

    clasificacion = "Peso saludable";
    consejo = "¡Vas muy bien! Sigue comiendo variado, mantente activo y descansa lo suficiente.";
    contenedorResultado.className = "peso-saludable";

} else if (imc < 30) {

    clasificacion = "Sobrepeso";
    consejo = "¡Cuida tu salud! Procura comer de forma equilibrada, moderar los alimentos con mucha azúcar y mantenerte activo.";
    contenedorResultado.className = "sobrepeso";

} else {

    clasificacion = "Obesidad";
    consejo = "Tu salud es importante. Intenta mantener hábitos saludables y busca orientación de un profesional de salud que pueda ayudarte.";
    contenedorResultado.className = "obesidad";
}

    contenedorResultado.innerHTML = `
        Tu IMC es: <strong>${imc.toFixed(1)}</strong><br>
        Categoría: <strong>${clasificacion}</strong>
    `;

    // Ventana emergente con consejo
    alert("Consejo de salud\n\n" + consejo);
}
