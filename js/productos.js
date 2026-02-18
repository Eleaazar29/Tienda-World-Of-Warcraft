// ===================
//  CLASE PRODUCTO
// ===================
class Producto {
    constructor(id, nombre, precio, imagen) {
        this.id = id;
        this.nombre = nombre;
        this.precio = precio;
        this.imagen = imagen;
    }
}

// ===========================================
//   CLASE PRODUCTO CON DESCUENTO (HERENCIA)
// ===========================================
class ProductoConDescuento extends Producto {
    constructor(id, nombre, precio, imagen, descuento) {
        super(id, nombre, precio, imagen);
        this.descuento = descuento;
    }

    // Creo un método para para calcular el precio real con el descuento incluido
    getPrecioFinal() {
        return this.precio - (this.precio * this.descuento / 100);
    }
}

// ====================
// FUNCIÓN BUSCADOR
// ====================
function filtrarProductos() {

    // Recibo lo que el usuario escribe y lo paso a minúsculas
    let input = document.getElementById("buscar").value.toLowerCase();

    // Recibo todas las product-card donde estan almacenados los productos
    let productos = document.getElementsByClassName("product-card");

    // Recorro todas las product-card
    for (let i = 0; i < productos.length; i++) {

        // Saco los h3 de cada producto
        let nombre = productos[i].getElementsByTagName("h3")[0].innerText.toLowerCase();

        // Compruebo si el nombre del producto incluye lo que escribió el usuario
        productos[i].style.display = nombre.includes(input) ? "" : "none";
    }
}

// ========================================
// LISTA DE PRODUCTOS CON Y SIN DESCUENTO
// ========================================
const productos = [
    new Producto(1,  "World of Warcraft", 14.99, "img/World of Warcraft.png"),
    new ProductoConDescuento(2,  "World of Warcraft The Burning Crusade", 19.99, "img/World of Warcraft The Burning Crusade.png", 10), // 10% DESCUENTO
    new ProductoConDescuento(3,  "World of Warcraft Wrath of the Lich King", 29.99, "img/World of Warcraft Wrath of the Lich King.jpg", 15), // 15% DESCUENTO
    new Producto(4,  "World of Warcraft Cataclysm", 39.99, "img/World of Warcraft Cataclysm.jpg"),
    new Producto(5,  "World of Warcraft Mists of Pandaria", 49.99, "img/World of Warcraft Mists of Pandaria.jpg"),
    new Producto(6,  "World of Warcraft Warlords of Draenor", 59.99, "img/World of Warcraft Warlords of Draenor.jpg"),
    new ProductoConDescuento(7,  "World of Warcraft Legion", 69.99, "img/World of Warcraft Legion.jpg", 10), // 10% DESCUENTO
    new Producto(8,  "World of Warcraft Battle for Azeroth", 64.99, "img/World of Warcraft Battle for Azeroth.jpg"),
    new ProductoConDescuento(9,  "World of Warcraft Shadowlands", 69.99, "img/World of Warcraft Shadowlands.jpg", 15), // 15% DESCUENTO
    new Producto(10, "World of Warcraft DragonFlight", 74.99, "img/World of Warcraft DragonFlight.png"),
    new Producto(11, "World of Warcraft The War Within", 79.99, "img/World of Warcraft The War Within.jpeg"),
    new Producto(12, "World of Warcraft Midnight", 84.99, "img/World of Warcraft Midnight.png"),
    new Producto(13, "World of Warcraft The Last Titan", 99.99, "img/World of Warcraft The Last Titan.png"),

    // =======================
    // PRODUCTOS SUSCRIPCIÓN
    // =======================
    new Producto(100, "1 Mes Suscripción", 12.99, "img/Suscripcion 1 mes.png"),
    new Producto(101, "6 Meses Suscripción", 64.99, "img/Suscripcion 6 mes.png"),
    new ProductoConDescuento(102, "12 Meses Suscripción", 129.99, "img/Suscripcion 12 mes.png", 25) // 25% DESCUENTO
];

// ===========================
//  DICCIONARIO DE TRADUCCIONES
// ===========================
const nombresTraducidos = {
    "es": {
        100: "1 Mes Suscripción",
        101: "6 Meses Suscripción",
        102: "12 Meses Suscripción"
    },
    "en": {
        100: "1 Month Subscription",
        101: "6 Months Subscription",
        102: "12 Months Subscription"
    }
};
