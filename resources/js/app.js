// Holy Petshop - Interactive UI Logic

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuIconOpen = document.getElementById('menu-icon-open');
    const mobileMenuIconClose = document.getElementById('menu-icon-close');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isExpanded = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
            mobileMenuBtn.setAttribute('aria-expanded', !isExpanded);
            mobileMenu.classList.toggle('hidden');
            
            // Toggle icons
            if (mobileMenuIconOpen && mobileMenuIconClose) {
                mobileMenuIconOpen.classList.toggle('hidden');
                mobileMenuIconClose.classList.toggle('hidden');
            }
        });

        // Close menu when clicking a link
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                if (mobileMenuIconOpen && mobileMenuIconClose) {
                    mobileMenuIconOpen.classList.remove('hidden');
                    mobileMenuIconClose.classList.add('hidden');
                }
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // 2. Active Navigation link highlights on scroll
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('nav a[href^="#"]');

    function highlightNavigation() {
        const scrollY = window.pageYOffset;

        sections.forEach(current => {
            const sectionHeight = current.offsetHeight;
            const sectionTop = current.offsetTop - 120;
            const sectionId = current.getAttribute('id');

            if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                navLinks.forEach(link => {
                    if (link.getAttribute('href') === `#${sectionId}`) {
                        link.classList.add('text-brand-orange', 'font-semibold');
                        link.classList.remove('text-brand-dark-light');
                    } else {
                        link.classList.remove('text-brand-orange', 'font-semibold');
                        link.classList.add('text-brand-dark-light');
                    }
                });
            }
        });
    }
    window.addEventListener('scroll', highlightNavigation);

    // 3. Adoption Modal Controller
    const petModals = {
        milo: {
            name: "Milo",
            breed: "Golden Retriever Puppy",
            age: "3 Months",
            gender: "Male",
            size: "Medium (Growing)",
            description: "Milo is a bundle of joy! He loves playing fetch, chasing butterflies, and cuddling after a long day of adventure. He is fully vaccinated, microchipped, and loves children and other animals.",
            image: "/images/adoption_milo.png",
            personality: ["Energetic", "Friendly", "Cuddly", "Smart"]
        },
        luna: {
            name: "Luna",
            breed: "Calico Kitten",
            age: "2 Months",
            gender: "Female",
            size: "Small",
            description: "Luna is a gentle soul who loves exploring sunny spots in the house. She has a soft purr that will melt your heart and gets along great with dogs. She is litter trained and vaccinated.",
            image: "/images/hero_pets.png", // fallback or other image
            personality: ["Playful", "Quiet", "Gentle", "Independent"]
        },
        rocky: {
            name: "Rocky",
            breed: "Border Collie Mix",
            age: "1 Year",
            gender: "Male",
            size: "Large",
            description: "Rocky is highly intelligent, eager to learn, and energetic. He already knows commands like sit, stay, and shake! Ideal for active families who enjoy outdoor activities.",
            image: "/images/grooming_service.png", // fallback or other image
            personality: ["Very Intelligent", "Loyal", "Athletic", "Attentive"]
        }
    };

    const modalOverlay = document.getElementById('adoption-modal');
    const modalContent = document.getElementById('modal-card-content');
    const modalCloseBtn = document.getElementById('close-modal-btn');
    const openModalBtns = document.querySelectorAll('.open-adopt-modal');

    if (modalOverlay && modalCloseBtn) {
        // Open Modal
        openModalBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const petId = btn.getAttribute('data-pet-id');
                const pet = petModals[petId];
                
                if (pet) {
                    // Populate modal contents
                    let personalityBadges = pet.personality.map(p => 
                        `<span class="bg-brand-sage-light text-brand-sage text-xs font-semibold px-2.5 py-1 rounded-full">${p}</span>`
                    ).join('');

                    modalContent.innerHTML = `
                        <div class="flex flex-col md:flex-row gap-6">
                            <div class="md:w-1/2 rounded-2xl overflow-hidden shadow-sm h-64 md:h-auto">
                                <img src="${pet.image}" alt="${pet.name}" class="w-full h-full object-cover">
                            </div>
                            <div class="md:w-1/2 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="bg-brand-orange/10 text-brand-orange text-xs font-bold uppercase tracking-wider px-2 py-0.5 rounded">Adopt Me</span>
                                        <span class="text-gray-500 text-sm font-medium">${pet.breed}</span>
                                    </div>
                                    <h3 class="text-3xl font-extrabold text-brand-dark mb-3">${pet.name}</h3>
                                    
                                    <div class="grid grid-cols-3 gap-2 mb-4">
                                        <div class="bg-brand-cream p-2.5 rounded-xl text-center">
                                            <p class="text-[10px] text-brand-dark-light uppercase font-bold tracking-wider">Age</p>
                                            <p class="text-sm font-bold text-brand-dark">${pet.age}</p>
                                        </div>
                                        <div class="bg-brand-cream p-2.5 rounded-xl text-center">
                                            <p class="text-[10px] text-brand-dark-light uppercase font-bold tracking-wider">Gender</p>
                                            <p class="text-sm font-bold text-brand-dark">${pet.gender}</p>
                                        </div>
                                        <div class="bg-brand-cream p-2.5 rounded-xl text-center">
                                            <p class="text-[10px] text-brand-dark-light uppercase font-bold tracking-wider">Size</p>
                                            <p class="text-sm font-bold text-brand-dark">${pet.size}</p>
                                        </div>
                                    </div>

                                    <p class="text-brand-dark-light text-sm leading-relaxed mb-4">${pet.description}</p>
                                    
                                    <div class="flex flex-wrap gap-2 mb-6">
                                        ${personalityBadges}
                                    </div>
                                </div>

                                <form id="adopt-interest-form" class="mt-auto">
                                    <div class="flex gap-2">
                                        <input type="email" placeholder="Enter your email" required 
                                            class="flex-grow px-4 py-3 bg-brand-cream border border-brand-dark/10 rounded-xl text-sm focus:outline-none focus:border-brand-peach text-brand-dark placeholder-brand-dark/40">
                                        <button type="submit" 
                                            class="bg-brand-orange hover:bg-brand-peach text-white font-semibold text-sm px-6 py-3 rounded-xl shadow-sm transition-all duration-300 transform hover:-translate-y-0.5">
                                            Apply
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    `;

                    // Show Modal with animation
                    modalOverlay.classList.remove('hidden');
                    modalOverlay.classList.add('flex');
                    document.body.style.overflow = 'hidden'; // Lock background scroll

                    // Apply-adoption-interest form handler
                    const adoptForm = document.getElementById('adopt-interest-form');
                    if (adoptForm) {
                        adoptForm.addEventListener('submit', (ev) => {
                            ev.preventDefault();
                            const email = adoptForm.querySelector('input').value;
                            showToast(`Application sent! We will contact you at ${email} regarding ${pet.name}.`);
                            closeAdoptionModal();
                        });
                    }
                }
            });
        });

        // Close Modal function
        function closeAdoptionModal() {
            modalOverlay.classList.add('hidden');
            modalOverlay.classList.remove('flex');
            document.body.style.overflow = 'auto'; // Unlock scroll
        }

        modalCloseBtn.addEventListener('click', closeAdoptionModal);
        
        // Close on clicking outside container
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                closeAdoptionModal();
            }
        });
    }

    // 4. Toast Notifications
    const toastContainer = document.getElementById('toast-container');
    
    function showToast(message) {
        if (!toastContainer) return;

        const toast = document.createElement('div');
        toast.className = `flex items-center gap-3 bg-brand-dark text-brand-cream px-5 py-4 rounded-2xl shadow-xl border border-white/10 transition-all duration-500 translate-y-10 opacity-0 max-w-sm`;
        toast.innerHTML = `
            <svg class="w-5 h-5 text-brand-gold shrink-0 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="text-sm font-semibold text-brand-cream-light">${message}</span>
        `;
        
        toastContainer.appendChild(toast);
        
        // Trigger animation
        setTimeout(() => {
            toast.classList.remove('translate-y-10', 'opacity-0');
        }, 50);

        // Auto remove
        setTimeout(() => {
            toast.classList.add('translate-y-[-10px]', 'opacity-0');
            setTimeout(() => {
                toast.remove();
            }, 500);
        }, 4000);
    }

    // Attach shop Add-to-Cart handlers
    const addToCartBtns = document.querySelectorAll('.add-to-cart-btn');
    addToCartBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const productName = btn.getAttribute('data-product-name');
            showToast(`${productName} added to your cart! 🛒`);
        });
    });

    // 5. Booking Form Submission
    const bookingForm = document.getElementById('booking-form');
    if (bookingForm) {
        bookingForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const petName = document.getElementById('booking-pet-name').value;
            const service = document.getElementById('booking-service').value;
            const date = document.getElementById('booking-date').value;
            
            showToast(`Success! Appointment booked for ${petName} (${service}) on ${date}.`);
            bookingForm.reset();
        });
    }

    // 6. Newsletter Form Submission
    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const emailInput = newsletterForm.querySelector('input[type="email"]');
            showToast(`Welcome! You've joined the Holy Pet Club 🐾 check your email ${emailInput.value} for discounts.`);
            newsletterForm.reset();
        });
    }
});
