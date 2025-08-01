function MenuDropped() {
    // alert('ca fonctionne')
    // document.addEventListener('DOMContentLoaded', () => {
        console.log('ca fonctionne');
        const userCircle = document.querySelector('.user-circle.dropdown-toggle');
        const dropdown = document.querySelector('.dropdown-menu');
            
        if (userCircle && dropdown) {
            userCircle.addEventListener('click', () => {
            dropdown.classList.toggle('show');
        });
                
        // Ferme le menu si on clique ailleurs
        document.addEventListener('click', (e) => {
        if (!userCircle.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.remove('show');
        }
    });
}}

fetch('/user_connected', {
    methode : 'GET',
    credentials: 'include',
    cache : 'no-store'
})
    .then(response => response.json())
    .then(data => {
        console.log(data);
        if (data.connected) {
            showLoggedInUI(data.username);
        } else {
            showLoggedOutUI();
        }
    })
    .catch(err => {
        console.log("Erreur réseau :", err);
        showLoggedOutUI();
    });

    function showLoggedOutUI() {
        const header = document.querySelector('.header-auth');
        header.innerHTML = `
            <button class="btn_header login-btn">Connexion</button>
            <button class="btn_header register-btn">Inscription</button>
            `;
            
            document.querySelector('.login-btn').addEventListener('click', () => {
                window.location.href = '/login';
            });
            
            document.querySelector('.register-btn').addEventListener('click', () => {
                window.location.href = '/register';
            });
    }
    
// function showLoggedInUI(username) {
//     const header = document.querySelector('.header-auth');
//     header.innerHTML = `
//         <a href="/profil" class="btn_header btn-profil">Profil</a>
//         <div class="user-circle">${username[0].toUpperCase()}</div>
//         <button class="btn_header logout-btn">Déconnexion</button>
//     `;
//     MenuDropped();
    
//     document.querySelector('.logout-btn').addEventListener('click', () => {
//         const csrfToken = document
//         .querySelector('meta[name="csrf-token"]')
//         .getAttribute('content');
        
//         const form = document.createElement('form');
//         form.method = 'POST';
//         form.action = '/logout';
        
//         const tokenInput = document.createElement('input');
//         tokenInput.type = 'hidden';
//         tokenInput.name = '_csrf_token';
//         tokenInput.value = csrfToken;
        
//         form.appendChild(tokenInput);
//         document.body.appendChild(form);
//         form.submit();
//     });
    
// }


function showLoggedInUI(username) {
    MenuDropped();
    const logoutBtn = document.querySelector('.logout-btn');
    if (logoutBtn) {
        document.querySelector('.logout-btn').addEventListener('click', () => {
            e.preventDefault();

            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content');

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/logout';

            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_csrf_token';
            tokenInput.value = csrfToken;

            form.appendChild(tokenInput);
            document.body.appendChild(form);
            form.submit();
        });
    }
}




