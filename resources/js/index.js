
// --- Dark Mode Logic ---
const darkModeToggles = document.querySelectorAll('.dark-mode-toggle');
const html = document.documentElement;

// Function to update the state of all toggles
function updateToggles(isChecked) {
    darkModeToggles.forEach(toggle => {
        toggle.checked = isChecked;
    });
}

// Check for saved dark mode preference on page load
if (localStorage.getItem('darkMode') === 'enabled') {
    html.classList.add('dark');
    updateToggles(true);
} else {
    updateToggles(false);
}

// Add event listeners to all toggles
darkModeToggles.forEach(toggle => {
    toggle.addEventListener('change', () => {
        if (toggle.checked) {
            html.classList.add('dark');
            localStorage.setItem('darkMode', 'enabled');
            updateToggles(true);
        } else {
            html.classList.remove('dark');
            localStorage.setItem('darkMode', 'disabled');
            updateToggles(false);
        }
    });
});


// Initialize Lucide Icons
lucide.createIcons();

// Initialize Hero Swiper
var heroSwiper = new Swiper('.hero-swiper', {
    loop: true,
    autoplay: {
        delay: 3000,
        disableOnInteraction: false,
    },
    pagination: {
        el: '.hero-swiper .swiper-pagination',
        clickable: true,
    },
});

// Initialize Best Sellers Swiper
var bestSellersSwiper = new Swiper('.best-sellers-swiper', {
    slidesPerView: 2.2,
    spaceBetween: 16,
    freeMode: true,
    mousewheel: {
        forceToAxis: true,
    },
    breakpoints: {
        640: {
            slidesPerView: 2.7, // when ≥640px
        },
        768: {
            slidesPerView: 3.2,   // when ≥768px
        },
        1024: {
            slidesPerView: 4.7,   // when ≥1024px
        },
    },
});

// Initialize Featured Products Swiper
var featuredSwiper = new Swiper('.featured-products-swiper', {
    slidesPerView: 2.2,
    spaceBetween: 16,
    freeMode: true,
    mousewheel: {
        forceToAxis: true,
    },
    breakpoints: {
        640: {
            slidesPerView: 2.7, // when ≥640px
        },
        768: {
            slidesPerView: 3.2,   // when ≥768px
        },
        1024: {
            slidesPerView: 4.7,   // when ≥1024px
        },
    },
});

new Swiper('.categories-swiper', {
    slidesPerView: 4.6, // show ~3 and a half on mobile
    spaceBetween: 16,
    freeMode: true,
    mousewheel: {
        forceToAxis: true,
    },
    breakpoints: {
        640: { slidesPerView: 4.8 },
        768: { slidesPerView: 5 },
        1024: { slidesPerView: 6 },
        1280: { slidesPerView: 12 },
    },
});


// --- Popups & Country Selector Logic ---

// --- Elements ---
const menuBtn = document.getElementById('menu-btn');
const sideMenu = document.getElementById('side-menu');
const overlay = document.getElementById('overlay');
const closeMenuBtn = document.getElementById('close-menu-btn');

// --- Updated Country Selector Elements ---
// Make sure you've added these IDs to your buttons in the HTML
const mobileCountryBtn = document.getElementById('mobile-country-btn');
const desktopCountryBtn = document.getElementById('desktop-country-btn');

const countryModal = document.getElementById('country-modal');
const closeCountryModalBtn = document.getElementById('close-country-modal-btn');
const countryItems = document.querySelectorAll('.country-item');
const headerFlag = document.getElementById('header-flag');
const countrySearchInput = document.getElementById('country-search-input');


// --- Functions for Modals & Overlays ---
function openMenu() {
    sideMenu.classList.remove('-translate-x-full');
    overlay.classList.remove('hidden');
    document.body.classList.add('no-scroll');
}

function closeMenu() {
    sideMenu.classList.add('-translate-x-full');
    // Only hide overlay if the country modal is also closed
    if (countryModal.classList.contains('translate-y-full')) {
        overlay.classList.add('hidden');
        document.body.classList.remove('no-scroll');
    }
}

function openCountryModal() {
    countryModal.classList.remove('translate-y-full');
    overlay.classList.remove('hidden');
    document.body.classList.add('no-scroll');
}

function closeCountryModal() {
    countryModal.classList.add('translate-y-full');
    // Only hide overlay if the side menu is also closed
    if (sideMenu.classList.contains('-translate-x-full')) {
        overlay.classList.add('hidden');
        document.body.classList.remove('no-scroll');
    }
}

// --- Event Listeners ---

// Side Menu
menuBtn.addEventListener('click', openMenu);
closeMenuBtn.addEventListener('click', closeMenu);

// Country Modal Buttons
mobileCountryBtn.addEventListener('click', openCountryModal);
desktopCountryBtn.addEventListener('click', openCountryModal);
closeCountryModalBtn.addEventListener('click', closeCountryModal);

// Overlay to close any open modal
overlay.addEventListener('click', () => {
    closeMenu();
    closeCountryModal();
});

// Logic to handle selecting a country
countryItems.forEach(item => {
    item.addEventListener('click', (e) => {
        e.preventDefault();

        const flagImg = item.querySelector('img');

        // This handles items that have an <img> tag for the flag.
        if (flagImg) {
            const flagSrc = flagImg.getAttribute('src');
            const flagAlt = flagImg.getAttribute('alt');

            // Update the flag icon on both mobile and desktop buttons
            mobileCountryBtn.innerHTML = `<img class="h-7 w-7 rounded-full ml-1" src="${flagSrc}" alt="${flagAlt}">`;
            desktopCountryBtn.innerHTML = `<img class="h-7 w-7 rounded-full" src="${flagSrc}" alt="${flagAlt}">`;

        } else {
            // This part handles the flags that are just text emojis (like 🇺🇸)
            const flagEmoji = item.querySelector('span').textContent;


            // Update the buttons with the emoji
            mobileCountryBtn.innerHTML = `<span class="text-xl">${flagEmoji}</span>`;
            desktopCountryBtn.innerHTML = `<span class="text-2xl">${flagEmoji}</span>`;
        }

        closeCountryModal();
    });
});

// Country Search Filter Logic
countrySearchInput.addEventListener('input', (e) => {
    const searchTerm = e.target.value.toLowerCase();
    const allCountries = document.querySelectorAll('#country-list .country-item');

    allCountries.forEach(item => {
        // .textContent gets all text, including the country name and the emoji/alt text
        const countryName = item.textContent.toLowerCase();
        if (countryName.includes(searchTerm)) {
            item.style.display = 'flex'; // Show matching items
        } else {
            item.style.display = 'none'; // Hide non-matching items
        }
    });
});

//ordering options 
const orderBtns = document.querySelectorAll('.orderbtn');
const orderingOptionsModal = document.getElementById('ordering-options-modal');
const closeOrderingOptionsBtn = document.getElementById('close-ordering-options');
const addToCartBtns = document.querySelectorAll('.addtocartbtn');
const toast = document.getElementById('toast');
let lastClickedCard = null;

function createClone(el) {
    const r = el.getBoundingClientRect();
    const clone = el.cloneNode(true);
    clone.style.position = 'fixed';
    clone.style.left = r.left + 'px';
    clone.style.top = r.top + 'px';
    clone.style.width = r.width + 'px';
    clone.style.height = r.height + 'px';
    clone.style.margin = '0';
    clone.style.zIndex = '99999';
    clone.classList.add('expanding-clone');
    document.body.appendChild(clone);
    return { clone, rect: r };
}

function openAnimatedModal(card) {
    lastClickedCard = card;

    const modalContent = orderingOptionsModal.querySelector(':scope > div');

    // 1. Temporarily show modal to measure it
    orderingOptionsModal.classList.remove("hidden");
    orderingOptionsModal.style.visibility = "hidden"; // hide visually
    const modalRect = modalContent.getBoundingClientRect();
    orderingOptionsModal.classList.add("hidden");
    orderingOptionsModal.style.visibility = "";

    // 2. Create clone starting at card rect
    const cardRect = card.getBoundingClientRect();
    const clone = modalContent.cloneNode(true);
    Object.assign(clone.style, {
        position: "fixed",
        left: cardRect.left + "px",
        top: cardRect.top + "px",
        width: cardRect.width + "px",
        height: cardRect.height + "px",
        margin: "0",
        zIndex: "99999",
        borderRadius: "16px",
        overflow: "hidden",
        transition: "all 320ms cubic-bezier(.2,.8,.2,1)"
    });
    document.body.appendChild(clone);

    // 3. Animate to modal’s real position
    requestAnimationFrame(() => {
        clone.style.left = modalRect.left + "px";
        clone.style.top = modalRect.top + "px";
        clone.style.width = modalRect.width + "px";
        clone.style.height = modalRect.height + "px";
    });

    clone.addEventListener("transitionend", () => {
        clone.remove();
        orderingOptionsModal.classList.remove("hidden");
        document.body.classList.add("no-scroll");
    }, { once: true });
}


function closeAnimatedModal() {
    orderingOptionsModal.classList.add("hidden");
    document.body.classList.remove("no-scroll");
    lastClickedCard = null;
}


orderBtns.forEach(btn => {
    btn.addEventListener('click', () => openAnimatedModal(btn));
});

if (closeOrderingOptionsBtn) closeOrderingOptionsBtn.addEventListener('click', closeAnimatedModal);
if (orderingOptionsModal) {
    orderingOptionsModal.addEventListener('click', (e) => { if (e.target === orderingOptionsModal) closeAnimatedModal(); });
}

addToCartBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        orderingOptionsModal.classList.add('hidden');
        document.body.classList.remove('no-scroll');
        if (toast) {
            toast.classList.remove('opacity-0', 'pointer-events-none');
            toast.classList.add('opacity-100');
            setTimeout(() => {
                toast.classList.remove('opacity-100');
                toast.classList.add('opacity-0', 'pointer-events-none');
            }, 2000);
        }
    });
});


// Add to cart buttons
addToCartBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        orderingOptionsModal.classList.add('hidden');
        toast.classList.remove('opacity-0', 'pointer-events-none');
        toast.classList.add('opacity-100');

        setTimeout(() => {
            toast.classList.remove('opacity-100');
            toast.classList.add('opacity-0', 'pointer-events-none');
        }, 2000);
    });
});

// --- Filter Options Logic ---
const filterBtns = document.querySelectorAll('.filter-btn');
const filterModal = document.getElementById('filter-modal');
const closeFilterModalBtn = document.getElementById('close-filter-modal');
const filterOptionsContainer = document.getElementById('filter-options-container');
const applyFilterBtn = document.getElementById('apply-filter-btn');

let currentFilterTarget = null; // 'best-sellers' or 'featured'

const filterConfigs = {
    'best-sellers': {
        options: [
            { value: 'all', label: 'All', icon: 'list' },
            { value: 'factory', label: 'Factory', icon: 'factory' },
            { value: 'supplier', label: 'Supplier', icon: 'tag' }
        ],
        active: 'all'
    },
    'featured': {
        options: [
            { value: 'all', label: 'All', icon: 'list' },
            { value: 'recent', label: 'Recently Added', icon: 'clock' },
            { value: 'reviewed', label: 'Mostly Reviewed', icon: 'star' }
        ],
        active: 'all'
    }
};

function openFilterModal(target) {
    currentFilterTarget = target;
    const config = filterConfigs[target];
    
    // Generate HTML for options
    filterOptionsContainer.innerHTML = config.options.map(opt => `
        <label class="flex items-center p-3 border rounded-xl cursor-pointer hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700 transition-colors">
            <input type="radio" name="filter-option" value="${opt.value}" ${config.active === opt.value ? 'checked' : ''} 
                   class="w-5 h-5 text-rose-500 bg-gray-100 border-gray-300 focus:ring-rose-500 dark:focus:ring-rose-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
            <i data-lucide="${opt.icon}" class="w-5 h-5 ml-4 mr-3 text-gray-500 dark:text-gray-400"></i>
            <span class="text-gray-800 dark:text-gray-200 font-medium">${opt.label}</span>
        </label>
    `).join('');
    
    lucide.createIcons(); // Re-initialize icons for new elements
    
    // Show modal using animate classes
    filterModal.classList.remove('opacity-0', 'pointer-events-none');
    const modalContent = filterModal.querySelector(':scope > div');
    modalContent.classList.remove('scale-95');
    modalContent.classList.add('scale-100');
    overlay.classList.remove('hidden');
    document.body.classList.add('no-scroll');
}

function closeFilterModal() {
    filterModal.classList.add('opacity-0', 'pointer-events-none');
    const modalContent = filterModal.querySelector(':scope > div');
    modalContent.classList.remove('scale-100');
    modalContent.classList.add('scale-95');
    // Only hide overlay if no other modals are using it
    if (sideMenu.classList.contains('-translate-x-full') && countryModal.classList.contains('translate-y-full')) {
        overlay.classList.add('hidden');
        document.body.classList.remove('no-scroll');
    }
}

function applyFilter() {
    if (!currentFilterTarget) return;
    
    const selectedOption = document.querySelector('input[name="filter-option"]:checked').value;
    filterConfigs[currentFilterTarget].active = selectedOption;
    
    // Filter the appropriate swiper
    if (currentFilterTarget === 'best-sellers') {
        const slides = document.querySelectorAll('.best-sellers-swiper .swiper-slide');
        slides.forEach(slide => {
            const priceType = slide.getAttribute('data-price-type');
            if (selectedOption === 'all' || priceType === 'both' || priceType === selectedOption) {
                slide.style.display = '';
            } else {
                slide.style.display = 'none';
            }
        });
        bestSellersSwiper.update();
    } else if (currentFilterTarget === 'featured') {
        const slides = document.querySelectorAll('.featured-products-swiper .swiper-slide');
        slides.forEach(slide => {
            const filterType = slide.getAttribute('data-filter-type');
            if (selectedOption === 'all' || filterType === selectedOption || !filterType) {
                slide.style.display = '';
            } else {
                slide.style.display = 'none';
            }
        });
        featuredSwiper.update();
    }
    
    closeFilterModal();
}

// Event Listeners for Filters
filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        openFilterModal(btn.getAttribute('data-target'));
    });
});

if (closeFilterModalBtn) closeFilterModalBtn.addEventListener('click', closeFilterModal);
if (applyFilterBtn) applyFilterBtn.addEventListener('click', applyFilter);

if (filterModal) {
    filterModal.addEventListener('click', (e) => {
        if (e.target === filterModal) closeFilterModal();
    });
}

// --- Dual Filtering Logic (Price Pills + Feature Modal) ---
const activeFilters = {
    'best-sellers': { price: 'all', feature: 'all' },
    'featured': { price: 'all', feature: 'all' }
};

function applyFilters(section) {
    const swiperInstance = section === 'best-sellers' ? bestSellersSwiper : featuredSwiper;
    if (!swiperInstance) return;

    const filters = activeFilters[section];
    const slides = swiperInstance.slides;
    
    slides.forEach(slide => {
        const priceType = slide.getAttribute('data-price-type') || 'both';
        const featureType = slide.getAttribute('data-feature-type') || 'both';
        
        const matchesPrice = filters.price === 'all' || priceType === 'both' || priceType === filters.price;
        const matchesFeature = filters.feature === 'all' || featureType === 'both' || featureType === filters.feature;
        
        if (matchesPrice && matchesFeature) {
            slide.style.display = '';
        } else {
            slide.style.display = 'none';
        }
    });

    swiperInstance.update();
}

function filterPriceType(section, type, btnElement) {
    // Update active pill styling
    const pillContainer = btnElement.closest('.flex');
    pillContainer.querySelectorAll('button').forEach(btn => {
        btn.classList.remove('active-pill', 'bg-white', 'shadow-sm', 'text-gray-900', 'dark:bg-gray-700', 'dark:text-white');
        btn.classList.add('text-gray-500', 'hover:text-gray-700', 'dark:text-gray-400', 'dark:hover:text-gray-300');
    });
    
    btnElement.classList.add('active-pill', 'bg-white', 'shadow-sm', 'text-gray-900', 'dark:bg-gray-700', 'dark:text-white');
    btnElement.classList.remove('text-gray-500', 'hover:text-gray-700', 'dark:text-gray-400', 'dark:hover:text-gray-300');
    
    // Update filter state and apply
    activeFilters[section].price = type;
    applyFilters(section);
}

function filterFeatureType(section, type) {
    activeFilters[section].feature = type;
    applyFilters(section);
    
    // Close modal
    document.getElementById(`${section}-filter-modal`).classList.add('hidden');
}

// Event Listeners for Filter Buttons Modals
const bestSellersBtn = document.getElementById('best-sellers-filter-btn');
const bestSellersModal = document.getElementById('best-sellers-filter-modal');
const featuredBtn = document.getElementById('featured-filter-btn');
const featuredModal = document.getElementById('featured-filter-modal');

if (bestSellersBtn && bestSellersModal) {
    bestSellersBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        bestSellersModal.classList.toggle('hidden');
        if (featuredModal) featuredModal.classList.add('hidden');
    });
}

if (featuredBtn && featuredModal) {
    featuredBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        featuredModal.classList.toggle('hidden');
        if (bestSellersModal) bestSellersModal.classList.add('hidden');
    });
}

// Close modals when clicking outside
document.addEventListener('click', (e) => {
    if (bestSellersModal && !bestSellersBtn.contains(e.target) && !bestSellersModal.contains(e.target)) {
        bestSellersModal.classList.add('hidden');
    }
    if (featuredModal && !featuredBtn.contains(e.target) && !featuredModal.contains(e.target)) {
        featuredModal.classList.add('hidden');
    }
});
