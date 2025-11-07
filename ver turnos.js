
const buscador = document.getElementById('buscador');
const tabla = document.getElementById('tablaTurnos');

buscador.addEventListener('input', function() {
    const filtro = this.value.toLowerCase();
    const filas = tabla.getElementsByTagName('tr');

    for (let fila of filas) {
        const cliente = fila.cells[0].textContent.toLowerCase();
        const servicio = fila.cells[1].textContent.toLowerCase();

        fila.style.display = (cliente.includes(filtro) || servicio.includes(filtro)) ? '' : 'none';
    }
});