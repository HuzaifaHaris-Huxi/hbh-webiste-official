/* 
   HBH Properties - Property Detail Page Interactive Logic
*/

document.addEventListener('DOMContentLoaded', () => {
    initLightbox();
    initSimilarSlider();
});

// 2. WhatsApp-Style Lightbox
function initLightbox() {
    const lightbox = document.getElementById('propertyLightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const lightboxThumbs = document.getElementById('lightboxThumbs');
    const closeBtn = document.querySelector('.lightbox-close');
    const prevBtn = document.querySelector('.prev-lightbox');
    const nextBtn = document.querySelector('.next-lightbox');
    
    // Get all gallery images
    const galleryItems = document.querySelectorAll('.detail-gallery-grid img');
    const images = Array.from(galleryItems).map(img => img.src);
    let currentIndex = 0;

    // Build thumbnails
    images.forEach((src, idx) => {
        const thumb = document.createElement('img');
        thumb.src = src;
        thumb.alt = `Thumbnail ${idx + 1}`;
        thumb.addEventListener('click', (e) => {
            e.stopPropagation();
            updateLightbox(idx);
        });
        lightboxThumbs.appendChild(thumb);
    });

    function updateLightbox(index) {
        currentIndex = index;
        lightboxImg.src = images[index];
        
        // Highlight active thumbnail
        const thumbs = lightboxThumbs.querySelectorAll('img');
        thumbs.forEach((t, i) => {
            t.classList.toggle('active', i === index);
        });
        
        // Scroll thumbnail into view
        const activeThumb = thumbs[index];
        if (activeThumb) {
            activeThumb.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
    }

    // Open lightbox
    galleryItems.forEach((img, idx) => {
        img.addEventListener('click', () => {
            currentIndex = idx;
            updateLightbox(currentIndex);
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevent background scroll
        });
    });

    // Close lightbox
    const closeLightbox = () => {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
    };

    closeBtn.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox || e.target.classList.contains('lightbox-content')) {
            closeLightbox();
        }
    });

    // Navigation
    prevBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        updateLightbox(currentIndex);
    });

    nextBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        currentIndex = (currentIndex + 1) % images.length;
        updateLightbox(currentIndex);
    });

    // Keyboard support
    document.addEventListener('keydown', (e) => {
        if (!lightbox.classList.contains('active')) return;
        if (e.key === 'ArrowRight') nextBtn.click();
        if (e.key === 'ArrowLeft') prevBtn.click();
        if (e.key === 'Escape') closeLightbox();
    });
}

// 3. Similar Properties Slider
function initSimilarSlider() {
    const slider = document.querySelector('.similar-slider');
    const prevBtn = document.querySelector('.similar-prev');
    const nextBtn = document.querySelector('.similar-next');
    
    if (!slider || !prevBtn || !nextBtn) return;

    const scrollAmount = 350;

    nextBtn.addEventListener('click', () => {
        slider.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    });

    prevBtn.addEventListener('click', () => {
        slider.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
    });
}
