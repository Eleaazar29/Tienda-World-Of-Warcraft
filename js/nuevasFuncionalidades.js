// Recupero los productos añadidos a favoritos guardados en localStorage o creo un array vacío
let favoritos = JSON.parse(localStorage.getItem("favoritos")) || [];

document.addEventListener("DOMContentLoaded", () => {
    
    // Inicializo el carrusel
    if (document.querySelector('.mySwiper')) {
        const swiper = new Swiper('.mySwiper', {
            loop: true,                 // Bucle infinito para que avance siempre
            centeredSlides: true,       // Centro la imagen
            autoplay: {                 // Cambia cada 3.5s
                delay: 3500,
                disableOnInteraction: false,
            },
            pagination: {               // Muestra los puntos para cambiar entre las imágenes
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {               // Flechas a los laterales 
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    }

    // Inicializo el mapa / geolocalización
    if (document.getElementById('mapa')) {
        cargarMapa();
    }

    // Genero la asincronía de las estrellas de valoración
    asignarValoraciones();

    // Marco de forma visual los productos en favoritos
    marcarFavoritosGuardados();
    
    // Si entras en favoritos.php te muestra los productos en favoritos
    if (window.location.pathname.includes("favoritos.php")) {
        cargarPaginaFavoritos();
    }
});

// Funcion para cargar el mapa
function cargarMapa() {
    // Coordenadas por defecto en Las Palmas de Gran Canaria por si falla
    let lat = 28.1248; 
    let lon = -15.4300;
    
    // Inicializo el mapa con Leaflet
    const map = L.map('mapa').setView([lat, lon], 6);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    // Verifico si la web soporta la geolocalización
    if("geolocation" in navigator) { 
        
        // Pregunto al usuario por su localización
        navigator.geolocation.getCurrentPosition(function(position) {
            
            // Si da permiso para ver ubicación, el mapa se moverá
            console.log("Ubicación encontrada:", position); 
            lat = position.coords.latitude; 
            lon = position.coords.longitude; 

            // Se actualiza el mapa visualmente
            map.setView([lat, lon], 13);
            L.marker([lat, lon]).addTo(map)
                .bindPopup("<b>¡Estás aquí!</b><br>Lat: " + lat + "<br>Lon: " + lon).openPopup();

            //Si el usuario niega permisos o hay fallo técnico
        }, function(error) {
            console.log("Error en geolocalización:", error); 
        });

    } else {
        // Muestro mensaje si el navegador es muy antiguo y no carga
        alert("¡Lo sentimos mucho! Tu navegador no soporta esta característica"); 
    }
}

// Funcion Async / Await para las estrellas
function esperar(ms) {
    // Le añado un retardo para que vayan saliendo poco a poco las estrellas
    return new Promise(resolve => setTimeout(resolve, ms));
}

// Simulo una petición a una API para obtener una nota aleatoria
async function obtenerValoracionAPI() {
    await esperar(1000); 
    return (Math.random() * (5 - 3) + 3).toFixed(1); 
}

// Recorre las estrellas una a una y le asigna la nota
async function asignarValoraciones() {
    const contenedores = document.querySelectorAll(".valoracion-stars");

    for (const div of contenedores) {
        try {
            // Muestra un mensaje de cargando ... mientras se cumple la función de esperar
            if(div.innerHTML.trim() === "" || div.innerHTML.includes("Cargando")) {
                 div.innerHTML = "<span style='font-size:12px; color:gray'>Cargando...</span>";
            }
            const puntuacionInicial = await obtenerValoracionAPI();
            dibujarEstrellas(div, Math.floor(puntuacionInicial)); 
        } catch (error) {
            console.error("Error valoraciones", error);
        }
    }
}

// Creo la función que dibuja las estrellas y te permite interactuar con ellas
function dibujarEstrellas(contenedor, puntuacion) {
    contenedor.innerHTML = ""; 
    for (let i = 1; i <= 5; i++) {
        const span = document.createElement("span");
        span.classList.add("estrella");
        span.textContent = i <= puntuacion ? "★" : "☆"; 
        span.onclick = () => {
            dibujarEstrellas(contenedor, i); // Actualiza al hacer click
        };
        contenedor.appendChild(span);
    }
}

// Creo la función que gestiona los productos favoritos
// Añade o quita el producto de favoritos al hacer click en el botón
function toggleFavorito(boton) {
    const id = parseInt(boton.dataset.id);
    if (!id) return; 

    // Cambia el color
    boton.classList.toggle("activo"); 

    if (boton.classList.contains("activo")) {
        // Añade ID si no existe
        if (!favoritos.includes(id)) {
            favoritos.push(id);
        }
    } else {
        // Elimina ID del array
        favoritos = favoritos.filter(favId => favId !== id);
        
        // Si estas en la página de favoritos.php, elimina la tarjeta visualmente 
        if (window.location.pathname.includes("favoritos.php")) {
            const card = boton.closest('.product-card');
            if(card) {
                card.style.transition = "opacity 0.5s";
                card.style.opacity = "0";
                setTimeout(() => { 
                    card.remove(); 
                    // Si se vacía la lista, muestra un mensaje
                    if(favoritos.length === 0) cargarPaginaFavoritos(); 
                }, 500);
            }
        }
    }
    // Guarda los cambios en localStorage
    localStorage.setItem("favoritos", JSON.stringify(favoritos));
}

// Creo una función para rellenar el corazón si el producto es añadido a favoritos
function marcarFavoritosGuardados() {
    const botones = document.querySelectorAll(".btn-favorito");
    botones.forEach(btn => {
        const id = parseInt(btn.dataset.id);
        if (favoritos.includes(id)) {
            btn.classList.add("activo");
        }
    });
}

// Genera la lista de favoritos en favoritos.php
function cargarPaginaFavoritos() {
    const contenedor = document.getElementById("lista-favoritos");
    if (!contenedor) return;

    contenedor.innerHTML = "";

    // Muestro un mensaje si no hay favoritos
    if (favoritos.length === 0) {
        contenedor.innerHTML = "<p style='grid-column: 1/-1; text-align:center; font-size: 1.2em; padding: 40px;'>No tienes productos favoritos todavía</p>";
        return;
    }

    // Recorro los IDs guardados y busco los datos en productos.js para rellenar cada tarjeta
    favoritos.forEach(id => {
        if (typeof productos !== 'undefined') {
            const producto = productos.find(p => p.id === id);
            
            if (producto) {
                // Inyecto el HTML del producto
                contenedor.innerHTML += `
                <div class="product-card">
                    <img src="${producto.imagen}" alt="${producto.nombre}">
                    <h3>${producto.nombre}</h3>
                    <div class="valoracion-stars"></div>
                    <p class="precio">${producto.precio} €</p>
                    <div class="acciones-producto">
                        <button class="btn-favorito activo" data-id="${producto.id}" onclick="toggleFavorito(this)">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </button>
                        <button class="btn-comprar" data-id="${producto.id}">
                             Añadir
                            <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/></svg>
                        </button>
                    </div>
                </div>`;
            }
        }
    });
    // Vuelvo a calcular las estrellas para los nuevos elementos
    asignarValoraciones();
}