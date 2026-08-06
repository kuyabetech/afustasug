// ======================================
// AFUSTA SUG Portal
// File: gallery.js
// ======================================
// =====================================================
// AFUSTA SUG PORTAL - Gallery
// =====================================================

document.addEventListener('DOMContentLoaded', function() {
    // ---------- Gallery Filter ----------
    const filterButtons = document.querySelectorAll('.gallery-filter');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    if (filterButtons.length > 0 && galleryItems.length > 0) {
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Update active button
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                const filter = this.dataset.filter;
                
                galleryItems.forEach(item => {
                    if (filter === 'all' || item.dataset.category === filter) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'scale(1)';
                        }, 50);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.8)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
    }

    // ---------- Lightbox ----------
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const lightboxClose = document.getElementById('lightbox-close');
    
    if (lightbox && lightboxImg) {
        // Open lightbox
        document.querySelectorAll('.gallery-item img, .lightbox-trigger').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const imgSrc = this.dataset.src || this.src;
                const caption = this.dataset.caption || this.alt || '';
                
                lightboxImg.src = imgSrc;
                if (lightboxCaption) {
                    lightboxCaption.textContent = caption;
                }
                lightbox.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });
        });

        // Close lightbox
        function closeLightbox() {
            lightbox.classList.add('hidden');
            document.body.style.overflow = '';
        }

        if (lightboxClose) {
            lightboxClose.addEventListener('click', closeLightbox);
        }

        lightbox.addEventListener('click', function(e) {
            if (e.target === this) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) {
                closeLightbox();
            }
        });
    }

    // ---------- Infinite Scroll Gallery ----------
    const galleryGrid = document.getElementById('gallery-grid');
    const loadMoreBtn = document.getElementById('load-more');
    
    if (loadMoreBtn && galleryGrid) {
        let page = 1;
        const perPage = 12;
        
        loadMoreBtn.addEventListener('click', function() {
            page++;
            const category = document.querySelector('.gallery-filter.active')?.dataset?.filter || 'all';
            
            fetch(`/api/gallery.php?page=${page}&per_page=${perPage}&category=${category}`)
                .then(response => response.json())
                .then(data => {
                    if (data.items && data.items.length > 0) {
                        data.items.forEach(item => {
                            const div = document.createElement('div');
                            div.className = 'gallery-item';
                            div.dataset.category = item.category;
                            div.innerHTML = `
                                <img src="${item.image}" alt="${item.title}" 
                                     class="w-full h-48 object-cover rounded-lg cursor-pointer"
                                     data-src="${item.image}"
                                     data-caption="${item.title}">
                            `;
                            galleryGrid.appendChild(div);
                        });
                        
                        if (!data.has_more) {
                            loadMoreBtn.style.display = 'none';
                        }
                    } else {
                        loadMoreBtn.style.display = 'none';
                    }
                })
                .catch(error => console.error('Error loading gallery:', error));
        });
    }
});