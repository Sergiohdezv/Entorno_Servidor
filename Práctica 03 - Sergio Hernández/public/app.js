let paginaActual = 1;
let totalPaginas = 1;
const LIMITE = 6;

function actualizarBotones() {
  document.querySelector('#anterior').disabled = paginaActual <= 1;
  document.querySelector('#siguiente').disabled = paginaActual >= totalPaginas;
}

async function cargarMuebles(pagina = paginaActual) {
  const formulario = document.querySelector('#filtros');
  const params = new URLSearchParams();

  // Solo mando los filtros que tengan algo escrito
  const titulo = formulario.elements['title'].value.trim();
  const empresa = formulario.elements['company'].value.trim();
  const precio = formulario.elements['price'].value.trim();

  if (titulo !== '') params.set('title', titulo);
  if (empresa !== '') params.set('company', empresa);
  if (precio !== '') params.set('price', precio);
  params.set('page', pagina);
  params.set('limit', LIMITE);

  // Evito dobles clics mientras carga
  document.querySelector('#anterior').disabled = true;
  document.querySelector('#siguiente').disabled = true;

  try {
    const respuesta = await fetch(`../muebles_api.php?${params.toString()}`);

    // Miro antes de nada si viene JSON: si el PHP falla puede llegar HTML
    // y json() daría un error raro
    const tieneJson = respuesta.headers.get('content-type')?.includes('application/json');
    if (!tieneJson) {
      throw new Error('La API no ha devuelto JSON');
    }

    const json = await respuesta.json();

    if (!respuesta.ok) {
      throw new Error(json.error?.message ?? 'Error en la API');
    }

    // Solo cambio de página si la petición ha ido bien
    paginaActual = json.pagination.page;
    totalPaginas = json.pagination.pages;

    pintar(json.data);
    document.querySelector('#info').textContent =
      `Página ${json.pagination.page} de ${totalPaginas || 1} (${json.pagination.total} muebles)`;
  } catch (e) {
    document.querySelector('#catalogo').textContent = e.message;
  } finally {
    actualizarBotones();
  }
}

function pintar(muebles) {
  const contenedor = document.querySelector('#catalogo');
  contenedor.innerHTML = '';

  if (muebles.length === 0) {
    contenedor.textContent = 'Sin resultados';
    return;
  }

  muebles.forEach(m => {
    const art = document.createElement('article');

    const img = document.createElement('img');
    img.src = m.image;
    img.alt = m.title;

    const h3 = document.createElement('h3');
    h3.textContent = m.title;

    const p = document.createElement('p');
    p.textContent = m.company;

    const precio = document.createElement('strong');
    precio.textContent = m.price.toFixed(2) + ' €';

    art.append(img, h3, p, precio);
    contenedor.appendChild(art);
  });
}

// Al filtrar vuelvo a la página 1
document.querySelector('#filtros').addEventListener('submit', e => {
  e.preventDefault();
  cargarMuebles(1);
});
document.querySelector('#anterior').addEventListener('click', () => cargarMuebles(paginaActual - 1));
document.querySelector('#siguiente').addEventListener('click', () => cargarMuebles(paginaActual + 1));

cargarMuebles(1);