const API_BASE = 'http://localhost/Examen_2_php/api/'; 

async function enviarDatosAuth(endpoint, formData, messageElement) {
    const data = {};
    formData.forEach((value, key) => data[key] = value);

    messageElement.textContent = 'Procesando...';
    
    try {
        const response = await fetch(API_BASE + endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        const result = await response.json();
        
        if (response.ok && result.success) {
            messageElement.textContent = result.message;
            messageElement.style.color = 'green';
            return result; 
        } else {
            const msg = result.message || `Error: ${response.statusText}`;
            messageElement.textContent = msg;
            messageElement.style.color = 'red';
            return null;
        }

    } catch (error) {
        messageElement.textContent = 'Error de conexión con el servidor.';
        messageElement.style.color = 'red';
        console.error('Error:', error);
        return null;
    }
}

document.getElementById('registerForm').addEventListener('submit', async function(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    const result = await enviarDatosAuth('registro.php', formData, document.getElementById('registerMessage'));
    if (result) {
        event.target.reset();
    }
});

document.getElementById('loginForm').addEventListener('submit', async function(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    const result = await enviarDatosAuth('login.php', formData, document.getElementById('loginMessage'));

    if (result && result.data && result.data.token) {
      
        localStorage.setItem('adminToken', result.data.token);
        
        
        window.location.href = 'dashboard.html'; 
    }
});