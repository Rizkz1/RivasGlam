
function mostrarSeccion(seccionId) {
  let secciones = document.querySelectorAll("main > section");
  secciones.forEach(sec => {
    sec.style.display = "none";
  });

  let activa = document.getElementById(seccionId);
  if (activa) {
    activa.style.display = "block";
  }
}



  let color = [
    {
        titulo: "Raíces o baño de luz",
    precio: "46k",
    imagen: "./img/servicios/color/RaicesOBañosDeLuz_rubia.jpeg",
    descripcion: "El retoque de raíces se enfoca en mantener la uniformidad del color corrigiendo el crecimiento natural, el baño de luz actúa como un tratamiento de renovación que potencia el brillo y frescura del cabello."
    }
    ,
    {
        titulo: "Raices con baño de luz",
        precio: "50k",
        imagen: "./img/servicios/color/RaicesOBañosDeLuz_castañoOsc.jpeg",
        descripcion: "El servicio de raíces con baño de luz lo que hace es cubrir el crecimiento natural del cabello con color para que no se note la diferencia de tono, y al mismo tiempo revitaliza el resto del pelo con un baño de luz que aporta brillo, suavidad y frescura en el color."
        }
    ,
    {
        titulo: "Decoloracion mas color",
        precio: "126k",
        imagen: "./img/servicios/color/DecolorMasColor_RubioCeniza.jpeg",
        descripcion: "Aclara el cabello para preparar una base más clara y luego aplica el tono elegido, logrando colores más intensos, luminosos y personalizados."
    }
    ,
    {
        titulo: "Color completo",
        precio: "90k 100k 115k",
        imagen: "./img/servicios/color/ColorCompleto_rojoInt.jpeg",
        descripcion: "Se aplica un solo tono en todo el cabello para lograr un color uniforme, intenso y duradero, ideal para cubrir canas o cambiar de look completamente."
    }
    ,
     {
        titulo: "Decoloracion mas color",
        precio: "126k",
        imagen: "./img/servicios/color/DecolorMasColor_RubioCeniza.jpeg",
        descripcion: "Aclara el cabello para preparar una base más clara y luego aplica el tono elegido, logrando colores más intensos, luminosos y personalizados."
    }
    ,
     {
        titulo: "Balajage",
        precio: "120k 160k",
        imagen: "./img/servicios/color/Balayage_castañoClaro.jpeg",
        descripcion: "Técnica que aclara de medios a puntas en forma degradada, creando un efecto natural y luminoso, con fácil mantenimiento y acabado moderno."
     }
    ,
     {
        titulo: "Mechas y/o iluminacion",
        precio: "100k 140k",
        imagen: "./img/servicios/color/DecolorMasColor_RubioCeniza.jpeg",
        descripcion: "Aclara mechones en distintas zonas del cabello para dar brillo, contraste y luz al rostro, adaptándose a estilos sutiles o más marcados."
    }
];

  const contenedorProductos = document.getElementById("contenedor-productos");

  function cargarColor() {
    contenedorProductos.innerHTML = "";

    let html = "";
    color.forEach((producto, index) => {
      html += `
        <div class="producto-item" data-index="${index}">
          <div class="servicio--titulo ribbon">
            <h3>${producto.titulo}</h3>
            <h4>${producto.precio}</h4>
          </div>

          <div class="img-wrapper">
            <img src="${producto.imagen}" alt="${producto.titulo}">
            <div class="acciones dropdown">
              <button class="editar"
                      type="button"
                      data-bs-toggle="dropdown"
                      data-bs-display="static"
                      aria-expanded="false">
                <span class="material-symbols-outlined">edit</span>
              </button>

              <button class="btn-danger eliminar"
                      type="button"
                      data-bs-toggle="modal"
                      data-bs-target="#modalEliminar"
                      data-index="${index}">
                <span class="material-symbols-outlined">delete</span>
              </button>

              <div class="dropdown-menu p-3">
                <h4 class="dropdown-header">Modificar</h4>

                <div class="formulario">
                  <label class="form-label">Título</label>
                  <input type="text" class="form-control form-control-sm titulo-input" value="${producto.titulo}">
                </div>

                <div class="formulario">
                  <label class="form-label">Descripción</label>
                  <textarea class="form-control form-control-sm desc-input" rows="2">${producto.descripcion}</textarea>
                </div>

                <div class="formulario">
                  <label class="form-label">Precio</label>
                  <input type="text" class="form-control form-control-sm precio-input" value="${producto.precio}">
                </div>

                <button class="guardar-btn Guardar">Guardar</button>
              </div>
            </div>
          </div>

          <p class="formulario descripcion-text">${producto.descripcion}</p>
        </div>
      `;
    });

    contenedorProductos.innerHTML = html;


    const botonesGuardar = contenedorProductos.querySelectorAll(".guardar-btn");
    botonesGuardar.forEach((btn) => {
      btn.addEventListener("click", () => {
        const item = btn.closest(".producto-item");
        const index = parseInt(item.getAttribute("data-index"));

        const tituloInput = item.querySelector(".titulo-input");
        const descInput = item.querySelector(".desc-input");
        const precioInput = item.querySelector(".precio-input");


        if (!tituloInput.value.trim()) return alert("El título no puede estar vacío");
        if (!precioInput.value.trim()) return alert("El precio no puede estar vacío");


        color[index].titulo = tituloInput.value.trim();
        color[index].descripcion = descInput.value.trim();
        color[index].precio = precioInput.value.trim();



        item.querySelector(".servicio--titulo h3").textContent = color[index].titulo;
        item.querySelector(".servicio--titulo h4").textContent = color[index].precio;
        item.querySelector(".descripcion-text").textContent = color[index].descripcion;

        alert("Cambios guardados");
      });
    });
    };
  cargarColor();



let tratamientos = [
     {
        titulo: "Alisado",
        precio: "60k 70k 80k",
        imagen: "./img/servicios/tratamientos/Alisado.jpeg",
        descripcion: "Tratamiento que controla el frizz y deja el cabello liso, suave y con un acabado brillante de larga duración."
    }
    ,
     {
        titulo: "Queratina",
        precio: "50k",
        imagen: "./img/servicios/tratamientos/Queratina_CastañoOsc.jpeg",
        descripcion: "Repara y fortalece la fibra capilar, reduciendo el frizz y aportando un liso natural con más elasticidad."
    }
    ,
     {
        titulo: "Nutricion plex",
        precio: "45k",
        imagen: "./img/servicios/tratamientos/NutricionPlex.jpeg",
        descripcion: "Fórmula intensiva que protege y regenera el cabello desde el interior, devolviéndole fuerza y resistencia."
    }
     ,
     {
        titulo: "Vitamin shock",
        precio: "40k",
        imagen: "./img/servicios/tratamientos/VitaminShock.jpeg",
        descripcion: "Tratamiento revitalizante que nutre profundamente, aportando brillo, suavidad y vitalidad inmediata."
    }
    ,
     {
        titulo: "Nutri sola",
        precio: "30k",
        imagen: "./img/servicios/tratamientos/NutriSola.jpeg",
        descripcion: "Hidratación ligera que recupera la suavidad y el movimiento del cabello en una sesión rápida y efectiva."
    }
     ,
     {
        titulo: "Brushing/plancha/ondas más lavado",
        precio: "25k",
        imagen: "./img/servicios/tratamientos/Brushing-Planchas-OndasMasLavado.jpeg",
        descripcion: "Servicio de estilizado que define la forma del cabello, logrando un acabado pulido o con ondas naturales."
    }
    ,
     {
        titulo: "Peinado de fiesta",
        precio: "48k",
        imagen: "./img/servicios/tratamientos/PeinadoDeFiesta_recogidoConOndasMarc.jpeg",
        descripcion: "Propuesta personalizada para eventos, con peinados sofisticados y duraderos que realzan tu estilo."
    }
];
const contenedortratamientos = document.getElementById("contenedor-tratamientos");

function cargartratamientos() {
  contenedortratamientos.innerHTML = "";

  let html = "";
  tratamientos.forEach((producto, index) => {
    html += `
      <div class="producto-item" data-index="${index}">
        <div class="servicio--titulo ribbon">
          <h3>${producto.titulo}</h3>
          <h4>${producto.precio}</h4>
        </div>

        <div class="img-wrapper">
          <img src="${producto.imagen}" alt="${producto.titulo}">
          <div class="acciones dropdown">
            <button class="editar"
                    type="button"
                    data-bs-toggle="dropdown"
                    data-bs-display="static"
                    aria-expanded="false">
              <span class="material-symbols-outlined">edit</span>
            </button>

            <button class="btn-danger eliminar"
                    type="button"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEliminar"
                    data-index="${index}">
              <span class="material-symbols-outlined">delete</span>
            </button>

            <div class="dropdown-menu p-3">
              <h4 class="dropdown-header">Modificar</h4>

              <div class="formulario">
                <label class="form-label">Título</label>
                <input type="text" class="form-control form-control-sm titulo-input" value="${producto.titulo}">
              </div>

              <div class="formulario">
                <label class="form-label">Descripción</label>
                <textarea class="form-control form-control-sm desc-input" rows="2">${producto.descripcion}</textarea>
              </div>

              <div class="formulario">
                <label class="form-label">Precio</label>
                <input type="text" class="form-control form-control-sm precio-input" value="${producto.precio}">
              </div>

              <button class="guardar-btn Guardar">Guardar</button>
            </div>
          </div>
        </div>

        <p class="formulario descripcion-text">${producto.descripcion}</p>
      </div>
    `;
  });

  contenedortratamientos.innerHTML = html;

    const botonesGuardar = contenedortratamientos.querySelectorAll(".guardar-btn");
    botonesGuardar.forEach((btn) => {
      btn.addEventListener("click", () => {
        const item = btn.closest(".producto-item");
        const index = parseInt(item.getAttribute("data-index"));

        const tituloInput = item.querySelector(".titulo-input");
        const descInput = item.querySelector(".desc-input");
        const precioInput = item.querySelector(".precio-input");


        if (!tituloInput.value.trim()) return alert("El título no puede estar vacío");
        if (!precioInput.value.trim()) return alert("El precio no puede estar vacío");


        color[index].titulo = tituloInput.value.trim();
        color[index].descripcion = descInput.value.trim();
        color[index].precio = precioInput.value.trim();



        item.querySelector(".servicio--titulo h3").textContent = color[index].titulo;
        item.querySelector(".servicio--titulo h4").textContent = color[index].precio;
        item.querySelector(".descripcion-text").textContent = color[index].descripcion;

        alert("Cambios guardados");
      });
    });
    };

cargartratamientos();





let uñas = [
       {
        titulo: "Capping",
        precio: "25k",
        imagen: "./img/servicios/uñas/Caaping_blancas.jpeg",
        descripcion: "consiste en aplicar una capa protectora de acrílico o gel sobre la uña natural para fortalecerla, alargar su duración y protegerla de quiebres. Es ideal para quienes quieren mantener sus uñas naturales pero más resistentes."
    }
    ,
     {
        titulo: "Semipermanente",
        precio: "23k",
        imagen: "./img/servicios/uñas/Semipermanente_azul.jpeg",
        descripcion: "es un esmalte en gel que se aplica como un esmalte tradicional pero se seca con lámpara UV/LED. Dura más que el esmalte normal (2 a 3 semanas) sin descascararse y con brillo intenso."
    }
     ,
     {
        titulo: "Soft gel",
        precio: "30k",
        imagen: "./img/servicios/uñas/SoftGel_francesitasDeg.jpeg",
        descripcion: "incorpora extensiones suaves y flexibles que se adhieren con gel especial, logrando uñas más largas y ligeras de manera rápida y menos invasiva. Estas opciones combinan estética y cuidado, adaptándose a distintos estilos y necesidades."
    }
];
const contenedoruñas = document.getElementById("contenedor-uñas");

let indiceAEliminar = null; 

function cargaruñas() {
  contenedoruñas.innerHTML = "";
  uñas.forEach((producto, index) => {
    contenedoruñas.innerHTML += `
      <div class="producto-item" data-index="${index}">
        <div class="servicio--titulo ribbon">
            <h3>${producto.titulo}</h3>
            <h4>${producto.precio}</h4>
        </div>
        <div class="img-wrapper">
          <img src="${producto.imagen}" alt="${producto.titulo}">
          <div class="acciones dropdown">
            <button class="editar" 
                    type="button"
                    data-bs-toggle="dropdown"
                    data-bs-display="static"
                    aria-expanded="false">
              <span class="material-symbols-outlined">edit</span>
            </button>

            <button class="eliminar" 
                    type="button"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEliminar"
                    data-index="${index}">
              <span class="material-symbols-outlined">delete</span>
            </button>
            
            <div class="dropdown-menu p-3" >
              <h4 class="dropdown-header">Modificar</h4>

              <div class="formulario">
                <label class="form-label">Título</label>
                <input type="text" class="form-control form-control-sm titulo-input" value="${producto.titulo}">
              </div>

              <div class="formulario">
                <label class="form-label">Descripción</label>
                <textarea class="form-control form-control-sm desc-input" rows="2">${producto.descripcion}</textarea>
              </div>

              <div class="formulario">
                <label class="form-label">Precio</label>
                <input type="text" class="form-control form-control-sm precio-input" value="${producto.precio}">
              </div>

              <button class="guardar-btn Guardar" data-index="${index}">Guardar</button>
            </div>
          </div>
        </div>
        <p class="formulario descripcion-text">${producto.descripcion}</p>
      </div>
    `;
  });

  contenedoruñas.innerHTML = html;


  const botonesGuardar = contenedoruñas.querySelectorAll(".guardar-btn");
botonesGuardar.forEach((btn) => {
  btn.addEventListener("click", () => {
    const item = btn.closest(".producto-item");
    const index = parseInt(item.getAttribute("data-index"));

    const tituloInput = item.querySelector(".titulo-input");
    const descInput = item.querySelector(".desc-input");
    const precioInput = item.querySelector(".precio-input");

    if (!tituloInput.value.trim()) return alert("El título no puede estar vacío");
    if (!precioInput.value.trim()) return alert("El precio no puede estar vacío");

    uñas[index].titulo = tituloInput.value.trim();
    uñas[index].descripcion = descInput.value.trim();
    uñas[index].precio = precioInput.value.trim();

    item.querySelector(".servicio--titulo h3").textContent = uñas[index].titulo;
    item.querySelector(".servicio--titulo h4").textContent = uñas[index].precio;
    item.querySelector(".descripcion-text").textContent = uñas[index].descripcion;

    alert("Cambios guardados");
  });
});

    }
cargaruñas();
