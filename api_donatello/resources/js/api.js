const API_URL = '/api';

export async function api(endpoint, opciones = {}) {
    try {
        const respuesta = await fetch(API_URL + endpoint, {
            ...opciones,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                ...opciones.headers
            }
        });

        const datos = respuesta.status === 204
            ? null
            : await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(datos.message || 'Error en la petición');
        }

        return datos;

    } catch (error) {
        console.error('Error en la API:', error);
        throw error;
    }
}