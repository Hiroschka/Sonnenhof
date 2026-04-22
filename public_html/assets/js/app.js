// Sonnenhof API Client

const API_URL = './api/api.php';

const apiClient = {
    getServices: async () => {
        return fetch(`${API_URL}?action=get_services`)
            .then(r => r.json());
    },
    
    getTestimonials: async () => {
        return fetch(`${API_URL}?action=get_testimonials`)
            .then(r => r.json());
    },
    
    getBlog: async () => {
        return fetch(`${API_URL}?action=get_blog`)
            .then(r => r.json());
    },
    
    getGallery: async () => {
        return fetch(`${API_URL}?action=get_gallery`)
            .then(r => r.json());
    },
    
    getSettings: async () => {
        return fetch(`${API_URL}?action=get_settings`)
            .then(r => r.json());
    },
    
    submitContact: async (data) => {
        const formData = new FormData();
        formData.append('action', 'submit_contact');
        formData.append('name', data.name);
        formData.append('email', data.email);
        formData.append('phone', data.phone);
        formData.append('subject', data.subject);
        formData.append('message', data.message);
        
        return fetch(API_URL, {
            method: 'POST',
            body: formData
        }).then(r => r.json());
    }
};

// Initialize page on load
document.addEventListener('DOMContentLoaded', async () => {
    // Load testimonials (carousel)
    const testimonialsRes = await apiClient.getTestimonials();
    if (testimonialsRes.success && testimonialsRes.data.length > 0) {
        initCarousel(testimonialsRes.data);
    }
    
    // Load site settings
    const settingsRes = await apiClient.getSettings();
    if (settingsRes.success) {
        updateSiteTitle(settingsRes.data);
    }
    
    // Setup contact form
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', handleContactSubmit);
    }
});

// Carousel functionality
let carouselIndex = 0;
let carouselData = [];

function initCarousel(testimonials) {
    carouselData = testimonials;
    const track = document.getElementById('carouselTrack');
    const dotsContainer = document.getElementById('dotsContainer');
    
    if (!track || !dotsContainer) return;
    
    // Render carousel slides
    track.innerHTML = testimonials.map((t, idx) => `
        <div class="carousel-slide" data-index="${idx}">
            <div class="carousel-slide-image">
                <img src="${t.image_url || 'https://via.placeholder.com/800x300?text=Testimonial'}" alt="${t.name}" onerror="this.src='https://via.placeholder.com/800x300?text=Testimonial'">
            </div>
            <div class="carousel-slide-content">
                <p class="carousel-slide-text">"${t.content}"</p>
                <p class="carousel-slide-author">— ${t.name}</p>
                ${t.role ? `<p style="font-size: 0.9rem; color: var(--text-light);">${t.role}</p>` : ''}
            </div>
        </div>
    `).join('');
    
    // Render dots
    dotsContainer.innerHTML = testimonials.map((_, idx) => `
        <div class="carousel-dot ${idx === 0 ? 'active' : ''}" data-index="${idx}"></div>
    `).join('');
    
    // Setup carousel controls
    document.getElementById('prevBtn').addEventListener('click', () => carouselPrev());
    document.getElementById('nextBtn').addEventListener('click', () => carouselNext());
    
    // Setup dot clicks
    document.querySelectorAll('.carousel-dot').forEach(dot => {
        dot.addEventListener('click', () => {
            carouselIndex = parseInt(dot.dataset.index);
            updateCarousel();
        });
    });
}

function carouselPrev() {
    carouselIndex = (carouselIndex - 1 + carouselData.length) % carouselData.length;
    updateCarousel();
}

function carouselNext() {
    carouselIndex = (carouselIndex + 1) % carouselData.length;
    updateCarousel();
}

function updateCarousel() {
    const track = document.getElementById('carouselTrack');
    const offset = -carouselIndex * 100;
    track.style.transform = `translateX(${offset}%)`;
    
    // Update active dot
    document.querySelectorAll('.carousel-dot').forEach((dot, idx) => {
        dot.classList.toggle('active', idx === carouselIndex);
    });
}

function renderServices(services) {
    const container = document.getElementById('servicesContainer');
    if (!container) return;
    
    container.innerHTML = services.map(service => `
        <div class="service-card">
            <div class="service-icon">🐴</div>
            <h3>${service.title}</h3>
            <p>${service.description}</p>
        </div>
    `).join('');
}

function renderTestimonials(testimonials) {
    // Deprecated - using carousel now
}

function updateSiteTitle(settings) {
    if (settings.site_name) {
        document.querySelector('.logo').textContent = settings.site_name;
        document.title = settings.site_name;
    }
}

async function handleContactSubmit(e) {
    e.preventDefault();
    
    const name = document.getElementById('contactName').value;
    const email = document.getElementById('contactEmail').value;
    const phone = document.getElementById('contactPhone').value;
    const subject = document.getElementById('contactSubject').value;
    const message = document.getElementById('contactMessage').value;
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Sending...';
    
    try {
        const result = await apiClient.submitContact({
            name, email, phone, subject, message
        });
        
        if (result.success) {
            showMessage('Message sent successfully!', 'success');
            e.target.reset();
        } else {
            showMessage('Error sending message: ' + result.error, 'error');
        }
    } catch (error) {
        showMessage('Error: ' + error.message, 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Send';
    }
}

function showMessage(text, type) {
    const container = document.getElementById('contactForm').parentElement;
    const messageEl = document.createElement('div');
    messageEl.className = type === 'success' ? 'success-message' : 'error-message';
    messageEl.textContent = text;
    
    container.insertBefore(messageEl, container.firstChild);
    
    setTimeout(() => messageEl.remove(), 5000);
}
