document.addEventListener('DOMContentLoaded', () => {
    const formFiltros = document.getElementById('form-filtros');
    
    if (formFiltros) {
        formFiltros.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const tipo = document.getElementById('filtro-tipo').value;
            const escala = document.getElementById('filtro-escala').value;
            
            // Filtrado sin recargar (alternativa: window.location.href = `?tipo=${tipo}&escala=${escala}`)
            document.querySelectorAll('.producto').forEach(producto => {
                const cumpleTipo = !tipo || producto.dataset.tipo === tipo;
                const cumpleEscala = !escala || producto.dataset.escala === escala;
                
                producto.style.display = cumpleTipo && cumpleEscala ? 'block' : 'none';
            });
        });
    }
});