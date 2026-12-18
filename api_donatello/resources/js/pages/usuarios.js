import { api } from '../api.js';

async function cargarUsuarios() {
    try {
        const usuarios = await api('/api/usuarios');

        const tabla = document.getElementById('tablaUsuarios');

        usuarios.forEach(usuario => {
            const fila = document.createElement('tr');

            fila.innerHTML = `
                <td>${usuario.id}</td>
                <td>${usuario.nombre}</td>
                <td>${usuario.email}</td>
            `;

            tabla.appendChild(fila);
        });

    } catch (error) {
        console.error(error);
    }
}

cargarUsuarios();