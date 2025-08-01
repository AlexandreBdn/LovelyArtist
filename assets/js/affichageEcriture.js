
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('ecritureModal');
        const modalTitre = document.getElementById('modalTitre');
        const modalTexte = document.getElementById('modalTexte');
        const modalImage = document.getElementById('modalImage');
        const modalUser = document.getElementById('modalUser');
        const closeBtn = document.querySelector('.modal .close');

        document.querySelectorAll('.btn-lire').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                modalTitre.textContent = this.dataset.titre;
                modalTexte.innerHTML = this.dataset.texte;
                modalUser.textContent = "Par " + this.dataset.user;

                if (this.dataset.image) {
                    modalImage.src = this.dataset.image;
                    modalImage.style.display = 'block';
                } else {
                    modalImage.style.display = 'none';
                }

                modal.style.display = 'block';
            });
        });

        closeBtn.onclick = function() {
            modal.style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    });

