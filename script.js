document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contactForm');
    const responseMessage = document.getElementById('responseMessage');
    const submitBtn = document.getElementById('submitBtn');

    const API_URL = 'http://localhost/Examen_2_php/api/contacto.php'; 

    function mostrarMensaje(message, type, resetForm = false) {
        responseMessage.classList.remove('success', 'error');
        responseMessage.style.display = 'block';
        responseMessage.textContent = message;

        if (type === 'success') {
            responseMessage.classList.add('success');
            if (resetForm) {
                form.reset(); 
            }
        } else {
            responseMessage.classList.add('error');
        }
    }

    form.addEventListener('submit', function(event) {
        event.preventDefault(); 

        submitBtn.disabled = true;
        submitBtn.textContent = 'Enviando...';
        mostrarMensaje('Enviando...', 'loading');
        const formData = new FormData(form);
        const datosAEnviar = {};
        
        datosAEnviar['nombre'] = formData.get('name');      
        datosAEnviar['correo'] = formData.get('email'); 
        datosAEnviar['asunto'] = formData.get('subject');    
        datosAEnviar['mensaje'] = formData.get('message');  
        datosAEnviar['categoria'] = formData.get('category');
        
        fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(datosAEnviar)
        })
        .then(async response => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Enviar Contacto';

        
            const resultado = await response.json();
            
            if (!response.ok) {
                mostrarMensaje(resultado.message || `Error HTTP ${response.status}: Intente de nuevo.`, 'error');
                return;
            }

            if (resultado.success) {
                mostrarMensaje(resultado.message, 'success', true); 
            } else {
                mostrarMensaje(resultado.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error en la petición fetch:', error);
            
            submitBtn.disabled = false;
            submitBtn.textContent = 'Enviar Contacto';

            mostrarMensaje('No se pudo conectar con el servidor. Verifica la URL de la API.', 'error');
        });
    });
});