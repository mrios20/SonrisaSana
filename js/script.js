// Clínica Dental Sonrisa Sana - Proyecto Final

// 1. Menú hamburguesa
const botonMenu = document.querySelector(".boton-menu");
const menuPrincipal = document.querySelector(".menu-principal");
if (botonMenu && menuPrincipal) {
  botonMenu.addEventListener("click", () => {
    const abierto = menuPrincipal.classList.toggle("abierto");
    botonMenu.classList.toggle("activo", abierto);
    botonMenu.setAttribute("aria-expanded", String(abierto));
    botonMenu.setAttribute("aria-label", abierto ? "Cerrar menú" : "Abrir menú");
  });
  menuPrincipal.querySelectorAll("a").forEach((enlace) => {
    enlace.addEventListener("click", () => {
      menuPrincipal.classList.remove("abierto");
      botonMenu.classList.remove("activo");
      botonMenu.setAttribute("aria-expanded", "false");
      botonMenu.setAttribute("aria-label", "Abrir menú");
    });
  });
}

// 2. Accordion: solo una pregunta abierta a la vez
document.querySelectorAll(".accordion-titulo").forEach((boton) => {
  boton.addEventListener("click", () => {
    const actual = boton.closest(".accordion-item");
    const estabaAbierto = actual.classList.contains("activo");
    document.querySelectorAll(".accordion-item").forEach((item) => {
      item.classList.remove("activo");
      const titulo = item.querySelector(".accordion-titulo");
      if (titulo) {
        titulo.setAttribute("aria-expanded", "false");
        const signo = titulo.querySelector("span");
        if (signo) signo.textContent = "+";
      }
    });
    if (!estabaAbierto) {
      actual.classList.add("activo");
      boton.setAttribute("aria-expanded", "true");
      const signo = boton.querySelector("span");
      if (signo) signo.textContent = "−";
    }
  });
});

// 3. Cards dinámicas: arreglo de objetos y función pintarCards()
const serviciosDentales = [
  {titulo:"Valoración dental", descripcion:"Revisión general del estado de dientes y encías.", imagen:"img/valoracion.svg", alt:"Ilustración de valoración dental"},
  {titulo:"Limpieza dental", descripcion:"Procedimiento profesional para mantener una buena higiene.", imagen:"img/limpieza.svg", alt:"Ilustración de limpieza dental"},
  {titulo:"Operatoria dental", descripcion:"Atención de caries y restauración según valoración.", imagen:"img/restauracion.svg", alt:"Ilustración de restauración dental"},
  {titulo:"Odontología preventiva", descripcion:"Recomendaciones para prevenir enfermedades bucales.", imagen:"img/prevencion.svg", alt:"Ilustración de prevención dental"},
  {titulo:"Ortodoncia", descripcion:"Orientación sobre tratamientos para corregir la posición dental.", imagen:"img/ortodoncia.svg", alt:"Ilustración de ortodoncia"},
  {titulo:"Atención infantil", descripcion:"Hábitos de higiene oral saludables desde la niñez.", imagen:"img/odontopediatria.svg", alt:"Ilustración de atención dental infantil"}
];

function pintarCards() {
  const contenedor = document.querySelector("#contenedor-cards");
  if (!contenedor) return;
  contenedor.innerHTML = "";
  serviciosDentales.forEach((servicio) => {
    const card = document.createElement("article");
    card.className = "card";
    const imagen = document.createElement("img");
    imagen.src = servicio.imagen;
    imagen.alt = servicio.alt;
    const contenido = document.createElement("div");
    contenido.className = "card-contenido";
    const titulo = document.createElement("h3");
    titulo.textContent = servicio.titulo;
    const descripcion = document.createElement("p");
    descripcion.textContent = servicio.descripcion;
    const enlace = document.createElement("a");
    enlace.className = "boton boton-secundario";
    enlace.href = "contacto.php";
    enlace.textContent = "Consultar";
    contenido.append(titulo, descripcion, enlace);
    card.append(imagen, contenido);
    contenedor.appendChild(card);
  });
}
pintarCards();

// 4. Validación del formulario en el navegador
const formulario = document.querySelector("#formulario-contacto");
if (formulario) {
  formulario.addEventListener("submit", (evento) => {
    const nombre = formulario.elements["nombre"].value.trim();
    const correo = formulario.elements["correo"].value.trim();
    const mensaje = formulario.elements["mensaje"].value.trim();
    const errores = [];

    if (nombre.length < 2) errores.push("Escribe tu nombre completo (mínimo 2 caracteres).");
    const patronCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!patronCorreo.test(correo)) errores.push("Escribe un correo electrónico válido.");
    if (mensaje.length < 10) errores.push("El mensaje debe tener al menos 10 caracteres.");

    const contenedorErrores = document.querySelector("#errores-formulario");
    contenedorErrores.innerHTML = "";
    if (errores.length > 0) {
      evento.preventDefault();
      const lista = document.createElement("ul");
      errores.forEach((texto) => {
        const item = document.createElement("li");
        item.textContent = texto;
        lista.appendChild(item);
      });
      contenedorErrores.appendChild(lista);
    }
   
  });
}

// 5. Funcionalidad nueva: modo claro/oscuro con localStorage investigada
const botonTema = document.querySelector("#boton-tema");
const iconoTema = document.querySelector(".icono-tema");
const temaGuardado = localStorage.getItem("temaSonrisaSana");

if (temaGuardado === "oscuro") document.body.classList.add("tema-oscuro");
if (iconoTema) iconoTema.textContent = document.body.classList.contains("tema-oscuro") ? "☀️" : "🌙"; //iconcos

if (botonTema) {
  botonTema.addEventListener("click", () => {
    const oscuro = document.body.classList.toggle("tema-oscuro");
    localStorage.setItem("temaSonrisaSana", oscuro ? "oscuro" : "claro");
    if (iconoTema) iconoTema.textContent = oscuro ? "☀️" : "🌙";
    botonTema.setAttribute("aria-label", oscuro ? "Activar modo claro" : "Activar modo oscuro");
  });
}
