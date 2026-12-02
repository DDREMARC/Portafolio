// spa.js - JavaScript visto en el proyecto del spa (curso de Interfaces):
// Scroll del header + boton subir, galeria con adelante()/atras()
// y cambio automatico con setInterval (seccion "Clientes").

// Script del Header y boton subir
const header = document.getElementById('navbar');
const subir = document.getElementById('subir');

function Scroll() {
    let posy = window.pageYOffset;
    header.classList.toggle('header-color', posy > 300);
    subir.classList.toggle('subir-visible', posy > 300);
}
window.addEventListener('scroll', Scroll);
Scroll();

// Script de Testimonios (como la galeria y los clientes del spa)
const lista = document.querySelector('.testimonials-grid');
const tarjetas = document.querySelectorAll('.testimonial');
const controles = document.getElementById('controlesTestimonios');
const contador = document.getElementById('contadorTestimonios');
const sinAnimacion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
let num = 0;
let reloj = null;

function Mostrar() {
    tarjetas.forEach((tarjeta, i) => tarjeta.classList.toggle('activa', i === num));
    contador.textContent = (num + 1) + ' / ' + tarjetas.length;
}

function adelante() {
    num++;
    if (num >= tarjetas.length) num = 0;
    Mostrar();
}

function atras() {
    num--;
    if (num < 0) num = tarjetas.length - 1;
    Mostrar();
}

function Detener() {
    clearInterval(reloj);
}

function Iniciar() {
    Detener();
    if (!sinAnimacion) reloj = setInterval(adelante, 4000);
}

if (lista && controles && tarjetas.length > 1) {
    lista.classList.add('carrusel'); // sin JS se ven las 3 tarjetas
    controles.hidden = false;
    document.getElementById('btnAtras').addEventListener('click', () => { atras(); Iniciar(); });
    document.getElementById('btnAdelante').addEventListener('click', () => { adelante(); Iniciar(); });

    // Pausa mientras se lee o se usan los botones
    const seccion = document.getElementById('testimonials');
    seccion.addEventListener('mouseenter', Detener);
    seccion.addEventListener('mouseleave', Iniciar);
    seccion.addEventListener('focusin', Detener);
    seccion.addEventListener('focusout', Iniciar);

    Mostrar();
    Iniciar();
}
