
export async function api(endpoint, opciones = {}) {
    try {
        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.content;

        const respuesta = await fetch(endpoint, {
            ...opciones,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                ...opciones.headers
            }
        });
        
        const datos = respuesta.status === 204
            ? null
            : await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(datos?.message || 'Error en la petición');
        }

        return datos;

    } catch (error) {
        console.error('Error en la API:', error);
        throw error;
    }
}
