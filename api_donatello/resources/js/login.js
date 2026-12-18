import { api } from './api.js';

const formulario = document.getElementById('formLogin');

formulario.addEventListener('submit', async function(event) {

    event.preventDefault();

    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    try {

        const datos = await api('/login', {
            method: 'POST',
            body: JSON.stringify({
                email: email,
                password: password
            })
        });

        console.log(datos);

        window.location.href = '/usuarios';

    } catch (error) {

        document.getElementById('mensaje').textContent =
            'Email o contraseña incorrectos';

    }
});