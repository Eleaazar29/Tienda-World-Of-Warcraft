// Recupero el carrito del localStorage
// JSON.parse convierte el texto guardado en un array de objetos
// Esto "|| []" crea un array vacio si no hay nada guardado
let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

// Función para guardar el estado actual del carrito en LocalStorage
// JSON.stringify convierte el array de objetos a texto
function guardarCarrito() {
    localStorage.setItem("carrito", JSON.stringify(carrito));
}

// Función para detectar el idioma seleccionado
function getIdioma() {
    if (document.cookie.includes("idioma=en")) {
        return "en";
    }
    return "es";
}

// Espera a que cargue la página para buscar los botones y darle funcionalidad
document.addEventListener("DOMContentLoaded", function() {
    
    // Escucho los clicks de todo el body para los botones de favoritos 
    document.body.addEventListener('click', function(event) {
        // Buscamos si lo que se clickó (o su padre) es un botón comprar
        const boton = event.target.closest('.btn-comprar');
        
        // Si encuentra el boton
        if (boton) {
            // Obtengo el ID del producto y lo convierto a número
            let id = parseInt(boton.dataset.id);
            // Verifico que la variable 'productos' este cargada
            if (typeof productos !== 'undefined') {
                // Busco dentro del array el id que coincida con el que se ha hecho click 
                let producto = productos.find(p => p.id === id);
                // Si encuentra el producto lo añade al carrito
                if (producto) {
                    añadirAlCarrito(producto);
                }
            }
        }
    });

    // Y actualiza el carrito con la función creada anteriormente (para tusCompras.php)
    actualizarCarrito();
    // Inicializo el carrito lateral
    renderizarCarritoLateral();
});

// FUNCIÓN PARA AÑADIR AL CARRITO
function añadirAlCarrito(producto) {

    // Busco por el id si ya existe en el carrito este producto
    let item = carrito.find(p => p.id === producto.id);

    // Calculo el precio incluso si tiene descuento aplicado
    let precioFinal = producto.precio;

    // Si el producto tiene descuento usa este if sino no 
    if (producto.descuento) {
        precioFinal = producto.precio - (producto.precio * producto.descuento / 100);
    } 

    // Si el producto ya existe en el carrito sumo 1 sino lo añado al array con sus especificaciones
    if (item) {
        item.cantidad++; 
    } else {
        carrito.push({   
            id: producto.id,
            nombre: producto.nombre,
            precio: precioFinal,
            cantidad: 1,
            imagen: producto.imagen
        });
    }

    // Uso la función creada anteriormente para guardar el carrito
    guardarCarrito();
    //Actualizo también el menú lateral y lo abro ---
    renderizarCarritoLateral();
    // Esto abre el desplegable automáticamente al comprar
    toggleCart(); 
    
    let titulo = getIdioma() === "en" ? "Added!" : "¡Añadido!";
    Swal.fire({
        position: 'top-end',
        icon: 'success',
        title: titulo,
        showConfirmButton: false,
        timer: 1500,
        toast: true
    });
}

// Creo una función para que los datos del array se muestren como un HTML visible
// (Esta función es la que se usa en la página "Tus Compras")
function actualizarCarrito() {

    // Busco en el HTML donde vamos a mostrar los productos del carrito
    const contenedor = document.getElementById("carrito");
    const totalElement = document.getElementById("total");

    // Verifico si existen en tusCompras.php para que sino es asi no genere nada 
    if (!contenedor || !totalElement) return;

    // Limpio la pantalla para no duplicar productos
    contenedor.innerHTML = "";
    let total = 0;
    let idioma = getIdioma();

    // Traducciones
    let txtEliminar = idioma === "en" ? "Remove" : "Eliminar";
    let txtPrecio = idioma === "en" ? "Price" : "Precio";
    let txtCant = idioma === "en" ? "Quantity" : "Cantidad";

    // Si el carrito esta vacío muestro un mensaje que te avisa
    if (carrito.length === 0) {
        let txtVacio = idioma === "en" ? "Your cart is empty." : "Tu carrito está vacío.";
        contenedor.innerHTML = `<p style="text-align:center; width:100%; grid-column:1/-1;">${txtVacio}</p>`;
        totalElement.textContent = "0.00 €";
        return;
    }

    // Recorro el carrito para crear el HTML
    carrito.forEach(function(item) {

        // Calculo el subtotal del producto (Precio x Cantidad)
        let subtotal = item.precio * item.cantidad;
        total += subtotal;

        // Preparo el nombre del producto por si hay que traducirlo como las suscripciones
        let nombre = item.nombre;

        if (typeof nombresTraducidos !== 'undefined' && nombresTraducidos[idioma][item.id]) {
            nombre = nombresTraducidos[idioma][item.id];
        }

        // Creo el HTML de los productos que se muestran en la lista de deseados
        contenedor.innerHTML += `
            <div class="product-card">
                <img src="${item.imagen}" alt="${nombre}">
                <h3>${nombre}</h3>
                <p>${txtPrecio}: ${item.precio.toFixed(2)} €</p>
                
                <div style="margin: 10px 0;">
                    <label>${txtCant}:</label>
                    <input type="number" min="1" value="${item.cantidad}" 
                           onchange="cambiarCantidad(${item.id}, this.value)"
                           style="width: 50px; text-align: center;">
                </div>
                
                <p><strong>Total: ${subtotal.toFixed(2)} €</strong></p>
                
                <button onclick="eliminarDelCarrito(${item.id})" 
                        style="background:#dc3545; color:white; border:none; padding:5px 10px; border-radius:5px; cursor:pointer;">
                    ${txtEliminar}
                </button>
            </div>
        `;
    });

    // Actualizo el precio total de la compra entera
    totalElement.textContent = total.toFixed(2) + " €";
}

// Creo una función por si el usuario decide cambiar la cantidad del producto
function cambiarCantidad(id, cantidad) {

    // Busco el producto
    let item = carrito.find(p => p.id === id);

    if (item) {

        // Compruebo que es un número
        item.cantidad = parseInt(cantidad);

        // Y evito que pueda poner un número negativo
        if (item.cantidad < 1) item.cantidad = 1;

        // Guardo los cambios con la función creada anteriormente
        guardarCarrito();

        // Y actualizo el carrito con los nuevos productos
        actualizarCarrito();
        
        // NUEVO: También actualizo el sidebar por si estamos en index
        renderizarCarritoLateral();
    }
}

// Creo una función para eliminar productos del carrito
function eliminarDelCarrito(id) {

    // Filter crea un nuevo array para incluir los elementos menos el del id que quiero borrar
    carrito = carrito.filter(p => p.id !== id);

    // Guardo los cambios con la función creada anteriormente
    guardarCarrito();

    // Y actualizo el carrito con los nuevos productos
    actualizarCarrito();
    
    // NUEVO: También actualizo el sidebar
    renderizarCarritoLateral();
}

// Creo una función para finalizar la compra de los productos
function finalizarCompra() {
    let idioma = getIdioma();

    // Si el carrito esta vacío te muestra un mensaje diciendotelo
    if (carrito.length === 0) {
        Swal.fire("Ops", idioma === "en" ? "Cart is empty" : "El carrito está vacío", "warning");
        return;
    }

    if (typeof usuarioLogueado !== 'undefined' && usuarioLogueado === false) {
        Swal.fire({
            icon: 'error',
            title: idioma === "en" ? "Login Required" : "Inicia Sesión",
            text: idioma === "en" ? "You must be logged in to checkout." : "Debes iniciar sesión para finalizar la compra.",
            footer: '<a href="login.php">Ir a Iniciar Sesión</a>'
        });
        return;
    }

    let fecha = new Date().toLocaleString();
    
    // Guardo la fecha de la compra
    localStorage.setItem("ultimaCompra", fecha);

    // Vacio el array de los productos seleccionados
    carrito = [];

    // Guardo los cambios con la función creada anteriormente
    guardarCarrito();

    // Y actualizo el carrito con los nuevos productos
    actualizarCarrito();
    renderizarCarritoLateral();

    Swal.fire({
        icon: 'success',
        title: idioma === "en" ? "Success!" : "¡Compra realizada!",
        text: (idioma === "en" ? "Date: " : "Fecha: ") + fecha,
    });
}

// Función para abrir y cerrar el menú desplegable
function toggleCart() {
    const sidebar = document.getElementById('cart-sidebar');
    const overlay = document.getElementById('cart-overlay');
    
    if (sidebar && overlay) {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
        
        // Si se abre, nos aseguramos de que esté actualizado
        if (sidebar.classList.contains('active')) {
            renderizarCarritoLateral();
        }
    }
}

// Función para dibujar los productos dentro del menú lateral
function renderizarCarritoLateral() {
    const contenedorItems = document.getElementById('cart-items');
    const totalSidebar = document.getElementById('cart-sidebar-total');
    const contadorFlotante = document.getElementById('cart-count');

    // Si no existen estos elementos paramos aquí
    if (!contenedorItems || !totalSidebar || !contadorFlotante) return;

    contenedorItems.innerHTML = "";
    let total = 0;
    let cantidadTotalProductos = 0;

    // Si el carrito está vacío muestro mensaje
    if (carrito.length === 0) {
        contenedorItems.innerHTML = "<p class='empty-msg' style='padding:20px; text-align:center'>El carrito está vacío</p>";
        contadorFlotante.textContent = "0";
        totalSidebar.textContent = "0.00 €";
        return;
    }

    // Recorro el carrito para pintar los productos pequeños
    carrito.forEach(item => {
        let subtotal = item.precio * item.cantidad;
        total += subtotal;
        cantidadTotalProductos += item.cantidad;

        contenedorItems.innerHTML += `
            <div class="cart-item-mini">
                <img src="${item.imagen}" alt="${item.nombre}">
                <div class="item-details">
                    <h4>${item.nombre}</h4>
                    <p>${item.precio.toFixed(2)} €</p>
                    <div class="item-controls">
                        <button class="btn-mini" onclick="cambiarCantidadLateral(${item.id}, -1)">-</button>
                        <span>${item.cantidad}</span>
                        <button class="btn-mini" onclick="cambiarCantidadLateral(${item.id}, 1)">+</button>
                    </div>
                </div>
                <button class="btn-remove" onclick="eliminarDelCarrito(${item.id})">×</button>
            </div>
        `;
    });

    // Actualizo totales del sidebar y el número del botón flotante
    totalSidebar.textContent = total.toFixed(2) + " €";
    contadorFlotante.textContent = cantidadTotalProductos;
}

// Función para cambiar cantidad (+ / -) desde el menú lateral
function cambiarCantidadLateral(id, cambio) {
    let item = carrito.find(p => p.id === id);
    if (item) {
        item.cantidad += cambio;
        
        // Evito que baje de 1
        if (item.cantidad < 1) item.cantidad = 1;
        
        guardarCarrito();
        renderizarCarritoLateral();
        actualizarCarrito();
    }
}

// Función para vaciar el carrito desde el menú lateral
function vaciarCarritoLateral() {
    carrito = [];
    guardarCarrito();
    renderizarCarritoLateral();
    actualizarCarrito();
}