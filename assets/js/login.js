document.addEventListener('DOMContentLoaded', () => {
  const loginForm = document.getElementById('login-form');

  if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      const data = {
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
      };

      try {
        const response = await fetch('/login', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          credentials: 'include',
          body: JSON.stringify(data),
        });

        const result = await response.json();

       if (response.ok) {
    if (result.role === 'illustrateur') {
        window.location.href = '/profil/illustrateur';
    } else if (result.role === 'auteur') {
        window.location.href = '/profil/auteur';
    }
}
      } catch (error) {
        console.error(error);
      }
    });
  }
});

