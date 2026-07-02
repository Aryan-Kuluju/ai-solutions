// AI-Solutions Main JavaScript

// Mobile Menu Toggle
function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobileMenu');
    mobileMenu.classList.toggle('active');
}

// Lightbox Gallery
let currentGalleryIndex = 0;
let galleryImages = [];

function initGallery() {
    galleryImages = Array.from(document.querySelectorAll('.gallery-item'));
    galleryImages.forEach((item, index) => {
        item.addEventListener('click', () => openLightbox(index));
    });
}

function openLightbox(index) {
    currentGalleryIndex = index;
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const img = galleryImages[index].querySelector('img');

    lightboxImg.src = img.src;
    lightboxImg.alt = img.alt;
    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.remove('active');
    document.body.style.overflow = '';
}

function nextImage() {
    currentGalleryIndex = (currentGalleryIndex + 1) % galleryImages.length;
    const img = galleryImages[currentGalleryIndex].querySelector('img');
    document.getElementById('lightboxImg').src = img.src;
}

function prevImage() {
    currentGalleryIndex = (currentGalleryIndex - 1 + galleryImages.length) % galleryImages.length;
    const img = galleryImages[currentGalleryIndex].querySelector('img');
    document.getElementById('lightboxImg').src = img.src;
}

// Gallery Filter
function filterGallery(category, button) {
    const items = document.querySelectorAll('.gallery-item');
    const buttons = document.querySelectorAll('.filter-btn');

    buttons.forEach(btn => btn.classList.remove('active'));
    if (button) {
        button.classList.add('active');
    }

    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Smooth Scroll
function smoothScroll(target) {
    const element = document.querySelector(target);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth' });
    }
}

// Form Validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
            input.classList.add('error');
        } else {
            input.classList.remove('error');
        }

        if (input.type === 'email' && !validateEmail(input.value)) {
            isValid = false;
            input.classList.add('error');
        }
    });

    return isValid;
}

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Chatbot
let chatbotOpen = false;

function toggleChatbot() {
    const window = document.getElementById('chatbotWindow');
    chatbotOpen = !chatbotOpen;

    if (chatbotOpen) {
        window.classList.add('active');
    } else {
        window.classList.remove('active');
    }
}

function sendChatMessage() {
    const input = document.getElementById('chatInput');
    const message = input.value.trim();

    if (!message) return;

    addMessage(message, 'user');
    input.value = '';

    // Simulate bot response
    setTimeout(() => {
        const response = getBotResponse(message);
        addMessage(response, 'bot');
    }, 500);
}

function addMessage(text, sender) {
    const messagesContainer = document.getElementById('chatbotMessages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `chat-message ${sender}`;

    messageDiv.innerHTML = `
        <div class="message-avatar">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                ${sender === 'bot' ? '<path d="M12 8V4H8"/><rect width="16" height="12" x="4" y="8" rx="2"/><path d="M2 14h2"/><path d="M20 14h2"/><path d="M15 13v2"/><path d="M9 13v2"/>' : '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>'}
            </svg>
        </div>
        <div class="message-text">${text}</div>
    `;

    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function getBotResponse(message) {
    const lowerMessage = message.toLowerCase();

    if (lowerMessage.includes('service') || lowerMessage.includes('offer')) {
        return "We offer comprehensive software solutions including Custom Software Development, Web Applications, Mobile Apps, AI & Machine Learning, and Cloud Services. Would you like more details on any specific service?";
    }

    if (lowerMessage.includes('contact') || lowerMessage.includes('reach') || lowerMessage.includes('phone') || lowerMessage.includes('email')) {
        return "You can reach us at:\nPhone: +1 (555) 123-4567\nEmail: info@ai-solutions.com\nOr use our contact form for a quick response!";
    }

    if (lowerMessage.includes('price') || lowerMessage.includes('cost') || lowerMessage.includes('how much')) {
        return "Our pricing varies based on project scope. We offer free initial consultations and competitive project-based pricing. Contact us for a personalized quote!";
    }

    if (lowerMessage.includes('about') || lowerMessage.includes('company')) {
        return "AI-Solutions is a leading software development company specializing in innovative digital solutions. We help businesses transform ideas into powerful software products with our experienced team.";
    }

    if (lowerMessage.includes('hello') || lowerMessage.includes('hi') || lowerMessage.includes('hey')) {
        return "Hello! Welcome to AI-Solutions. How can I help you today?";
    }

    if (lowerMessage.includes('thank')) {
        return "You're welcome! Is there anything else I can help you with?";
    }

    return "Thank you for your message! I'd be happy to help you learn about our services, pricing, or company. You can also use our contact form for detailed inquiries. What would you like to know?";
}

function handleChatKeypress(event) {
    if (event.key === 'Enter') {
        sendChatMessage();
    }
}

// Quick Reply
function sendQuickReply(text) {
    document.getElementById('chatInput').value = text;
    sendChatMessage();
}

// Initialize on DOM load
document.addEventListener('DOMContentLoaded', function() {
    // Init gallery if on gallery page
    if (document.querySelector('.gallery-grid')) {
        initGallery();
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = this.getAttribute('href');
            if (target !== '#') {
                smoothScroll(target);
            }
        });
    });

    // Close chatbot on outside click
    document.addEventListener('click', function(e) {
        const chatbot = document.getElementById('chatbotWindow');
        const toggle = document.querySelector('.chatbot-toggle');
        if (chatbotOpen && !chatbot.contains(e.target) && !toggle.contains(e.target)) {
            toggleChatbot();
        }
    });

    // Lightbox keyboard navigation
    document.addEventListener('keydown', function(e) {
        const lightbox = document.getElementById('lightbox');
        if (lightbox && lightbox.classList.contains('active')) {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowRight') nextImage();
            if (e.key === 'ArrowLeft') prevImage();
        }
    });
});

// Header scroll effect
window.addEventListener('scroll', function() {
    const header = document.querySelector('.main-header');
    if (window.scrollY > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});
