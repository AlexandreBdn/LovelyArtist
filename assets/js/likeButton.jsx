import React, { useState } from 'react';
import '../styles/like.css';

export default function LikeButton({ oeuvreId, initialLikes, initialLiked }) {
    const [likeCount, setLikeCount] = useState(initialLikes);
    const [liked, setLiked] = useState(initialLiked === '1');


  const toggleDisplay = () => {
    const newLiked = !liked;

    fetch(`/like/${oeuvreId}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ liked: newLiked }),
    })
      .then(response => response.json())
      .then(data => {
        setLikeCount(data.likes);
        setLiked(newLiked);
      });
  };

 return (
  <div className="heart-bg">
    <div className="like-container">
      <button
        className={`heart-icon ${liked ? 'liked' : ''}`}
        onClick={toggleDisplay}
        aria-label="Like"
      ></button>
      <div className="likes-amount">{likeCount}</div>
    </div>
  </div>
);

}