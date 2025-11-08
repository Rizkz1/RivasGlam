document.addEventListener('DOMContentLoaded', () => {
  const storageKey = 'novedadesArray';

  const tituloInput = document.getElementById('tituloagrnovedad');
  const descInput = document.getElementById('descpagrnovedad');
  const tipoSelect = document.getElementById('tipo');
  const btnGuardar = document.getElementById('btnGuardarNovedad');
  const carouselInner = document.querySelector('.carousel-inner');
  const modificarList = document.querySelector('.modificar-novedades ul.list-unstyled');

  let novedades = JSON.parse(localStorage.getItem(storageKey)) || [
    {
      titulo: '¡ESTRENAMOS ZONA DE MANICURA!🌸',
      descripcion: 'En nuestra peluquería ahora no solo cuidamos tu cabello, ¡también mimamos tus uñas! Descubrí nuestro nuevo rincón de belleza donde podrás disfrutar de esmaltes vibrantes , diseños únicos y tratamientos para que tus manos luzcan suaves y perfectas .',
      tipo: 'novedad'
    },
    {
      titulo: 'Un gesto, un descuento 💇‍♀️💅',
      descripcion: 'Compartí este reel en tus historias, etiquetanos… y listo! 🔥 Tenés un 10% OFF en todos los servicios del salón y manicura 💖',
      tipo: 'promocion'
    }
  ];

btnGuardar.addEventListener('click', () => {
  const titulo = tituloInput.value.trim();
  const descripcion = descInput.value.trim();
  const tipo = tipoSelect.value;

  if (!titulo || !descripcion) {
    alert('Por favor completa todos los campos.');
    return;
  }

  novedades.push({ titulo, descripcion, tipo });
  saveToStorage();
  renderCarousel();
  renderModificarList();

  tituloInput.value = '';
  descInput.value = '';
  tipoSelect.value = 'promocion';
});

  function renderCarousel() {
    carouselInner.innerHTML = '';
    novedades.forEach((item, index) => {
      const div = document.createElement('div');
      div.classList.add('carousel-item');
      if(index === 0) div.classList.add('active');

      div.innerHTML = `
        <h2>${item.tipo.toUpperCase()}</h2>
        <h3>${item.titulo}</h3>
        <p>${item.descripcion}</p>
      `;
      carouselInner.appendChild(div);
    });
  }

  function renderModificarList() {
    modificarList.innerHTML = '';
    novedades.forEach((item, index) => {
      const li = document.createElement('li');
      li.innerHTML = `
        <h2 class="d-flex justify-content-between align-items-center">
          ${item.titulo}
          <span class="material-symbols-outlined" 
              data-bs-toggle="collapse" 
              data-bs-target="#collapse${index}" 
              aria-expanded="false" 
              aria-controls="collapse${index}"
              style="cursor: pointer;">
              arrow_forward_ios
          </span>
        </h2>
        <div class="collapse mt-2" id="collapse${index}">
          <form data-index="${index}">
            <input type="text" class="form-control titulo-mod" value="${item.titulo}">
            <label class="form-label">Descripción</label>
            <textarea class="form-control desc-mod" rows="3">${item.descripcion}</textarea>
            <label class="form-label mt-2">Tipo</label>
            <select class="tipo-mod form-select mb-2">
              <option value="promocion" ${item.tipo === 'promocion' ? 'selected' : ''}>Promoción</option>
              <option value="evento" ${item.tipo === 'evento' ? 'selected' : ''}>Evento</option>
              <option value="novedad" ${item.tipo === 'novedad' ? 'selected' : ''}>Novedad</option>
            </select>
            <button type="button" class="btn btn-primary mt-3 btn-save-mod">Guardar cambios</button>
            <button type="button" class="btn btn-danger mt-3 btn-delete-mod ms-2">Eliminar</button>
          </form>
        </div>
      `;
      modificarList.appendChild(li);
    });
  }

  function saveToStorage() {
    localStorage.setItem(storageKey, JSON.stringify(novedades));
  }

  btnGuardar.addEventListener('click', () => {
    const titulo = tituloInput.value.trim();
    const descripcion = descInput.value.trim();
    const tipo = tipoSelect.value;

    if (!titulo || !descripcion) {
      alert('Novedad Agregada correctamente');
      return;
    }

    novedades.push({ titulo, descripcion, tipo });
    saveToStorage();
    renderCarousel();
    renderModificarList();

    tituloInput.value = '';
    descInput.value = '';
    tipoSelect.value = 'promocion';
  });

  modificarList.addEventListener('click', (e) => {
    const target = e.target;
    if(target.classList.contains('btn-save-mod')) {
      const form = target.closest('form');
      const idx = form.getAttribute('data-index');
      const nuevoTitulo = form.querySelector('.titulo-mod').value.trim();
      const nuevaDesc = form.querySelector('.desc-mod').value.trim();
      const nuevoTipo = form.querySelector('.tipo-mod').value;

      if(!nuevoTitulo || !nuevaDesc) {
        alert('Completa todos los campos para modificar.');
        return;
      }

      novedades[idx] = {
        titulo: nuevoTitulo,
        descripcion: nuevaDesc,
        tipo: nuevoTipo
      };

      saveToStorage();
      renderCarousel();
      renderModificarList();
    }

    if(target.classList.contains('btn-delete-mod')) {
      const form = target.closest('form');
      const idx = form.getAttribute('data-index');
      if(confirm('¿Estás seguro de eliminar esta novedad?')) {
        novedades.splice(idx, 1);
        saveToStorage();
        renderCarousel();
        renderModificarList();
      }
    }
  });

  renderCarousel();
  renderModificarList();
});
