// affichage des projets automatiser
document.addEventListener('DOMContentLoaded', async () => {
    const container = document.getElementById('projets-container');
    if (!container) return;

    try {
        const response = await fetch('/projets', {
            credentials: 'include',
        });
        const projets = await response.json();

        projets.slice(0, 6).forEach(projet => {
            const article = document.createElement('article');
            article.innerHTML = `
                <h3>${projet.titre}</h3>
                <p>${projet.description}</p>
                <p><em>Statut : ${projet.status}</em></p>
                <p><small>Créé le : ${new Date(projet.dateCreation).toLocaleString()}</small></p>
            `;
            container.appendChild(article);
        });

        if (projets.length === 0) {
            container.innerHTML = "<p>Aucun projet pour le moment.</p>";
        }

    } catch (error) {
        container.innerHTML = "<p>Erreur lors du chargement des projets.</p>";
        console.error(error);
    }
});