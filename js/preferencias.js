// Creo la funcion que se encarga de guardar las preferencias
function guardarPreferencias() {

    // Creo las variables idioma y tema que se encargan de buscar los tags "idioma" y "tema" 
    // para despues aplicarle el localStorage
    let idioma = document.querySelector("[name='idioma']").value;
    let tema = document.querySelector("[name='tema']").value;

    // Guardo los valores para que no se borren al salir
    localStorage.setItem("idioma", idioma);
    localStorage.setItem("tema", tema);
}