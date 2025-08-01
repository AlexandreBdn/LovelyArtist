
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('#register-form');
    if (!form) {
        // On n'est pas sur la page d'inscription
        return;
    }
document.querySelector('form').addEventListener('submit', async (e) => {
    e.preventDefault();

    const data = {
        username: document.getElementById('username').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        role: document.getElementById('role').value
    };

    const errorContainer = document.getElementById('error-message');
    errorContainer.innerText = ''; // Reset l'erreur

    try {
        const response = await fetch('/register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            credentials: 'include',
            body: JSON.stringify(data),
        });

        const result = await response.json();

        if (!response.ok) {
            errorContainer.innerText = result.error || 'Une erreur est survenue.';
        } else {
            alert(result.message); // ou redirige, selon ton cas
            window.location.href = '/login';
        }

    } catch (err) {
        errorContainer.innerText = 'Erreur réseau';
    }
});
});
