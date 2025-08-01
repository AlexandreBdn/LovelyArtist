import React from 'react';
import { createRoot } from 'react-dom/client';
import LikeButton from './likeButton';

document.querySelectorAll('.react-like').forEach((element) => {
    const initialLikes = parseInt(element.dataset.likes, 10) || 0;
    const initialLiked = element.dataset.liked || '0';
    const oeuvreId = element.dataset.id;

    const root = createRoot(element);
    root.render(
        <LikeButton 
            oeuvreId={oeuvreId}
            initialLikes={initialLikes}
            initialLiked={initialLiked}
        />
    );
});
