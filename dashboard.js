document.addEventListener('DOMContentLoaded', () => {
    const API_BASE = 'http://localhost/Examen_2_php/api/'; 
    const contactosBody = document.getElementById('contactosBody');
    const loadingMessage = document.getElementById('loadingMessage');
    const errorMessage = document.getElementById('errorMessage');
    const logoutBtn = document.getElementById('logoutBtn');
    
    const token = localStorage.getItem('adminToken');
    if (!token) {
        window.location.href = 'admin_auth.html'; 
        return;
    }

    logoutBtn.addEventListener('click', () => {
        localStorage.removeItem('adminToken');
        window.location.href = 'admin_auth.html';
    });

    async function fetchContactos() {
        loadingMessage.style.display = 'block';
        errorMessage.style.display = 'none';
        contactosBody.innerHTML = ''; 

        try {
            const response = await fetch(API_BASE + 'contactos.php', {
                method: 'GET',
                headers: {
                    'X-API-Key': token 
                }
            });

            if (response.status === 401) {
                localStorage.removeItem('adminToken');
                window.location.href = 'admin_auth.html';
                return;
            }

            const result = await response.json();
            
            if (result.success && result.data) {
                renderTable(result.data);
            } else {
                errorMessage.textContent = result.message || 'Error al cargar contactos.';
                errorMessage.style.display = 'block';
            }

        } catch (error) {
            errorMessage.textContent = 'Error de red o servidor caído.';
            errorMessage.style.display = 'block';
            console.error('Fetch error:', error);
        } finally {
            loadingMessage.style.display = 'none';
        }
    }

    function renderTable(contactos) {
        if (contactos.length === 0) {
            contactosBody.innerHTML = '<tr><td colspan="8">No hay contactos registrados.</td></tr>';
            return;
        }

        contactos.forEach(contacto => {
            const row = contactosBody.insertRow();
            row.id = `row-${contacto.id}`;
            
            if (!contacto.leido) {
                row.classList.add('unread-row');
            }

            row.insertCell().textContent = contacto.id;
            row.insertCell().textContent = contacto.nombre;
            row.insertCell().textContent = contacto.correo_electronico;
            row.insertCell().textContent = contacto.asunto;
            row.insertCell().textContent = contacto.mensaje.substring(0, 50) + '...'; 
            row.insertCell().textContent = contacto.categoria;
            row.insertCell().textContent = new Date(contacto.fecha_creacion).toLocaleDateString();
            const actionCell = row.insertCell();
            const actionButton = document.createElement('button');
            actionButton.textContent = contacto.leido ? 'Marcar No Leído' : 'Marcar Leído';
            actionButton.classList.add(contacto.leido ? 'btn-unmark' : 'btn-mark');
            actionButton.dataset.id = contacto.id;
            actionButton.dataset.leido = contacto.leido ? '1' : '0';

            actionButton.addEventListener('click', toggleLeido);
            actionCell.appendChild(actionButton);
        });
    }

    async function toggleLeido(event) {
        const button = event.target;
        const id = button.dataset.id;
        const newLeidoState = button.dataset.leido === '1' ? 0 : 1; 
        button.disabled = true;
        button.textContent = 'Actualizando...';

        try {
            const response = await fetch(API_BASE + 'contacto/marcar-leido.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-API-Key': token 
                },
                body: JSON.stringify({ id: id, leido: newLeidoState }) 
            });

            const result = await response.json();

            if (result.success) {
                button.dataset.leido = newLeidoState.toString();
                button.textContent = newLeidoState === 1 ? 'Marcar No Leído' : 'Marcar Leído';
                
                const row = document.getElementById(`row-${id}`);
                if (newLeidoState === 1) {
                    row.classList.remove('unread-row'); 
                } else {
                    row.classList.add('unread-row'); 
                }
            } else {
                alert('Error al actualizar: ' + result.message);
            }

        } catch (error) {
            alert('Error de red al actualizar estado.');
            console.error('Toggle error:', error);
        } finally {
            button.disabled = false;
        }
    }

    fetchContactos();
});