// import './bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
*/
import './styles/login.css';
import './styles/like.css';
import './styles/formulaireEcriture.css';
import './styles/profile.css';
import './styles/register.css';
import './styles/header.css';
import './styles/app.css';
import './styles/ecriture.css';
import './styles/galerie.css';
import './styles/contact.css';
import'./js/like-widget.jsx';
import './js/projets.js';
import './js/register.js';
import './js/login.js';
import './js/request.js';
import './js/affichageEcriture.js';

import GLightbox from 'glightbox';
import 'glightbox/dist/css/glightbox.min.css';

const lightbox = GLightbox({
    selector: '.lightbox'
});

console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');
