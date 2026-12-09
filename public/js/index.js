function eliminarArticulo(url) {
    if (confirm('¿Estás seguro de eliminar este artículo?')) {
        fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}', // Asegúrate de incluir el token CSRF
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            if (response.ok) {
                // Si la respuesta es exitosa, recargar la página o eliminar la fila del artículo
                location.reload(); // O, puedes eliminar la fila correspondiente si deseas
            } else {
                alert('Error al eliminar el artículo.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error en la solicitud de eliminación.');
        });
    }
}
