/* ============================================
   SOLEMATE E-COMMERCE WEBSITE
   Main JavaScript File
   ============================================ */

// ============================================
// PRODUCT DATABASE
// ============================================

const products = [
    { id: 1, name: "Nike Air Max 270", brand: "Nike", price: 159.99, originalPrice: 199.99, rating: 4.8, reviews: 234, image: "assets/images/products/NK-AIRMAX-001.jpg", sale: true },
    { id: 2, name: "Adidas Ultraboost 22", brand: "Adidas", price: 179.99, originalPrice: null, rating: 4.9, reviews: 189, image: "assets/images/products/AD-ULTRA-001.jpg", sale: false },
    { id: 3, name: "Puma Suede Classic", brand: "Puma", price: 69.99, originalPrice: 89.99, rating: 4.7, reviews: 456, image: "assets/images/products/PUMA-SUEDE-001.jpg", sale: true },
    { id: 4, name: "New Balance 574", brand: "New Balance", price: 89.99, originalPrice: 109.99, rating: 4.8, reviews: 312, image: "assets/images/products/NB-574-001.jpg", sale: true },
    { id: 5, name: "Reebok Club C 85", brand: "Reebok", price: 79.99, originalPrice: null, rating: 4.6, reviews: 178, image: "assets/images/products/RB-CLUB-001.jpg", sale: false },
    { id: 6, name: "Skechers Memory Foam", brand: "Skechers", price: 74.99, originalPrice: 99.99, rating: 4.7, reviews: 267, image: "assets/images/products/SK-MEMORY-001.jpg", sale: true },
    { id: 7, name: "Timberland Earthkeepers", brand: "Timberland", price: 149.99, originalPrice: 189.99, rating: 4.8, reviews: 145, image: "assets/images/products/TB-EARTH-001.jpg", sale: true },
    { id: 8, name: "Clarks Desert Boot", brand: "Clarks", price: 129.99, originalPrice: null, rating: 4.7, reviews: 398, image: "assets/images/products/CLK-DESERT-001.jpg", sale: false },
    { id: 9, name: "Nike Air Force 1", brand: "Nike", price: 119.99, originalPrice: 139.99, rating: 4.9, reviews: 567, image: "assets/images/products/NK-AIRF-001.jpg", sale: true },
    { id: 10, name: "Adidas Stan Smith", brand: "Adidas", price: 89.99, originalPrice: 109.99, rating: 4.8, reviews: 423, image: "assets/images/products/AD-STAN-001.jpg", sale: true },
    { id: 11, name: "Puma RS-X", brand: "Puma", price: 99.99, originalPrice: 129.99, rating: 4.7, reviews: 234, image: "assets/images/products/PUMA-RSX-001.jpg", sale: true },
    { id: 12, name: "New Balance FuelCell", brand: "New Balance", price: 139.99, originalPrice: null, rating: 4.8, reviews: 189, image: "assets/images/products/NB-FUEL-001.jpg", sale: false },
    { id: 13, name: "Reebok Nano X2", brand: "Reebok", price: 129.99, originalPrice: 159.99, rating: 4.8, reviews: 156, image: "assets/images/products/RB-NANO-001.jpg", sale: true },
    { id: 14, name: "Skechers Go Walk", brand: "Skechers", price: 64.99, originalPrice: 84.99, rating: 4.6, reviews: 345, image: "assets/images/products/SK-GO-001.jpg", sale: true },
    { id: 15, name: "Timberland Premium", brand: "Timberland", price: 199.99, originalPrice: 249.99, rating: 4.9, reviews: 278, image: "assets/images/products/TB-PREMIUM-001.jpg", sale: true },
    { id: 16, name: "Clarks Originals", brand: "Clarks", price: 119.99, originalPrice: null, rating: 4.7, reviews: 167, image: "assets/images/products/CLK-ORIG-001.jpg", sale: false },
    { id: 17, name: "Air Jordan 1 Mid", brand: "Nike", price: 169.99, originalPrice: 199.99, rating: 4.9, reviews: 789, image: "assets/images/products/NK-JORD-001.jpg", sale: true },
    { id: 18, name: "Adidas ZX 750", brand: "Adidas", price: 109.99, originalPrice: 129.99, rating: 4.7, reviews: 234, image: "assets/images/products/AD-ZX-001.jpg", sale: true },
    { id: 19, name: "Puma Future Rider", brand: "Puma", price: 84.99, originalPrice: 99.99, rating: 4.6, reviews: 145, image: "assets/images/products/PUMA-FUTR-001.jpg", sale: true },
    { id: 20, name: "Nike Free RN", brand: "Nike", price: 99.99, originalPrice: 119.99, rating: 4.7, reviews: 234, image: "assets/images/products/NK-FREE-001.jpg", sale: true }
];

// ============================================
// GLOBAL VARIABLES
// ============================================

let cart = JSON.parse(localStorage.getItem('cart') || '[]');
let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
let currentCategory = 'all';
let currentSearch = '';

// ============================================
// DOM ELEMENTS
// ============================================

const productGrid = document.getElementById('productGrid');
const searchInput = document.getElementById('searchInput');
const cartCountElement = document.getElementById('cartCount');
const newsletterForm = document.querySelector('.newsletter-form');

// ============================================
// DISPLAY PRODUCTS
// ============================================

function displayProducts() {
    if (!productGrid) return;
    
    let filteredProducts = products;

    // Filter by category
    if (currentCategory !== 'all') {
        filteredProducts = filteredProducts.filter(p => p.brand === currentCategory);
    }

    // Filter by search
    if (currentSearch) {
        filteredProducts = filteredProducts.filter(p => 
            p.name.toLowerCase().includes(currentSearch.toLowerCase()) ||
            p.brand.toLowerCase().includes(currentSearch.toLowerCase())
        );
    }

    if (filteredProducts.length === 0) {
        productGrid.innerHTML = '<p style="text-align: center; grid-column: 1/-1; padding: 2rem;">No products found.</p>';
        return;
    }

    productGrid.innerHTML = filteredProducts.map(product => `
        <div class="product-card" data-id="${product.id}">
            <div class="product-image">
                ${product.sale ? '<div class="sale-badge">SALE</div>' : ''}
                <img src="${product.image}" alt="${product.name}" onerror="this.src='https://via.placeholder.com/300x250?text=${encodeURIComponent(product.name)}'">
            </div>
            <div class="product-info">
                <div class="product-brand">${product.brand}</div>
                <div class="product-name">${product.name}</div>
                <div class="product-rating">
                    ${'⭐'.repeat(Math.floor(product.rating))} ${product.rating} (${product.reviews})
                </div>
                <div class="product-price">
                    $${product.price.toFixed(2)}
                    ${product.originalPrice ? `<span class="original-price">$${product.originalPrice.toFixed(2)}</span>` : ''}
                </div>
                <button class="add-to-cart" onclick="addToCart(${product.id})">
                    🛒 Add to Cart
                </button>
            </div>
        </div>
    `).join('');
}

// ============================================
// CART FUNCTIONS
// ============================================

function addToCart(productId) {
    const product = products.find(p => p.id === productId);
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            brand: product.brand,
            price: product.price,
            quantity: 1,
            image: product.image
        });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    showNotification(`${product.name} added to cart!`, 'success');
    
    // Animate the cart icon
    animateCartIcon();
}

function updateCartCount() {
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    if (cartCountElement) {
        cartCountElement.textContent = totalItems;
    }
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    showNotification('Item removed from cart', 'info');
}

function updateQuantity(productId, newQuantity) {
    const item = cart.find(item => item.id === productId);
    if (item) {
        if (newQuantity <= 0) {
            removeFromCart(productId);
        } else {
            item.quantity = newQuantity;
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
        }
    }
}

function getCartTotal() {
    return cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
}

function showCart() {
    if (cart.length === 0) {
        showNotification('Your cart is empty!', 'warning');
        return;
    }
    
    let cartMessage = '🛒 Your Cart:\n\n';
    let total = 0;
    
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        cartMessage += `${item.name} x${item.quantity} - $${itemTotal.toFixed(2)}\n`;
    });
    
    cartMessage += `\n━━━━━━━━━━━━━━━━\nTotal: $${total.toFixed(2)}\n\nClick OK to proceed to checkout`;
    
    if (confirm(cartMessage)) {
        checkout();
    }
}

function checkout() {
    if (cart.length === 0) {
        showNotification('Your cart is empty!', 'warning');
        return;
    }
    alert('Thank you for your purchase! Redirecting to checkout...');
    // window.location.href = 'checkout.html';
}

// ============================================
// WISHLIST FUNCTIONS
// ============================================

function addToWishlist(productId) {
    const product = products.find(p => p.id === productId);
    
    if (!wishlist.find(item => item.id === productId)) {
        wishlist.push({
            id: product.id,
            name: product.name,
            brand: product.brand,
            price: product.price,
            image: product.image
        });
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
        showNotification(`${product.name} added to wishlist!`, 'success');
    } else {
        showNotification(`${product.name} is already in your wishlist`, 'info');
    }
}

function removeFromWishlist(productId) {
    wishlist = wishlist.filter(item => item.id !== productId);
    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    showNotification('Item removed from wishlist', 'info');
}

function showWishlist() {
    if (wishlist.length === 0) {
        showNotification('Your wishlist is empty!', 'warning');
        return;
    }
    
    let wishlistMessage = '❤️ Your Wishlist:\n\n';
    wishlist.forEach(item => {
        wishlistMessage += `${item.name} - $${item.price.toFixed(2)}\n`;
    });
    alert(wishlistMessage);
}

// ============================================
// FILTER FUNCTIONS
// ============================================

function filterCategory(category) {
    currentCategory = category;
    currentSearch = '';
    if (searchInput) searchInput.value = '';
    displayProducts();
    
    // Highlight active category
    document.querySelectorAll('.categories a').forEach(link => {
        link.style.color = '#555';
        link.classList.remove('active');
    });
    if (event && event.target) {
        event.target.style.color = '#667eea';
        event.target.classList.add('active');
    }
    
    // Scroll to products
    document.getElementById('products')?.scrollIntoView({ behavior: 'smooth' });
}

function searchProducts() {
    currentSearch = searchInput ? searchInput.value : '';
    currentCategory = 'all';
    displayProducts();
}

function showSaleProducts() {
    currentCategory = 'all';
    currentSearch = '';
    if (searchInput) searchInput.value = '';
    
    const saleProducts = products.filter(p => p.sale);
    
    if (productGrid) {
        productGrid.innerHTML = saleProducts.map(product => `
            <div class="product-card">
                <div class="product-image">
                    <div class="sale-badge">SALE</div>
                    <img src="${product.image}" alt="${product.name}" onerror="this.src='https://via.placeholder.com/300x250?text=${encodeURIComponent(product.name)}'">
                </div>
                <div class="product-info">
                    <div class="product-brand">${product.brand}</div>
                    <div class="product-name">${product.name}</div>
                    <div class="product-rating">
                        ${'⭐'.repeat(Math.floor(product.rating))} ${product.rating} (${product.reviews})
                    </div>
                    <div class="product-price">
                        $${product.price.toFixed(2)}
                        ${product.originalPrice ? `<span class="original-price">$${product.originalPrice.toFixed(2)}</span>` : ''}
                    </div>
                    <button class="add-to-cart" onclick="addToCart(${product.id})">
                        🛒 Add to Cart
                    </button>
                </div>
            </div>
        `).join('');
    }
    
    document.getElementById('products')?.scrollIntoView({ behavior: 'smooth' });
}

// ============================================
// NOTIFICATION FUNCTION
// ============================================

function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = 'notification';
    
    const colors = {
        success: '#4CAF50',
        error: '#f44336',
        warning: '#ff9800',
        info: '#2196F3'
    };
    
    notification.style.background = colors[type] || colors.success;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-in';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// ============================================
// ANIMATIONS
// ============================================

function animateCartIcon() {
    const cartIcon = document.querySelector('.nav-icons a:nth-child(2)');
    if (cartIcon) {
        cartIcon.style.transform = 'scale(1.2)';
        setTimeout(() => {
            cartIcon.style.transform = 'scale(1)';
        }, 200);
    }
}

function scrollToProducts() {
    document.getElementById('products')?.scrollIntoView({ behavior: 'smooth' });
}

// ============================================
// NEWSLETTER SUBSCRIPTION
// ============================================

function subscribeNewsletter(event) {
    if (event) event.preventDefault();
    
    const emailInput = document.getElementById('newsletterEmail');
    const messageDiv = document.getElementById('newsletterMessage');
    
    if (!emailInput) return;
    
    const email = emailInput.value;
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (emailPattern.test(email)) {
        // Save to localStorage
        let subscribers = JSON.parse(localStorage.getItem('newsletter_subscribers') || '[]');
        if (!subscribers.includes(email)) {
            subscribers.push(email);
            localStorage.setItem('newsletter_subscribers', JSON.stringify(subscribers));
        }
        
        if (messageDiv) {
            messageDiv.innerHTML = '<p style="color: #4CAF50; margin-top: 1rem;">✓ Subscribed successfully! Check your inbox.</p>';
        }
        emailInput.value = '';
        
        setTimeout(() => {
            if (messageDiv) messageDiv.innerHTML = '';
        }, 3000);
    } else {
        if (messageDiv) {
            messageDiv.innerHTML = '<p style="color: #ff6b6b; margin-top: 1rem;">Please enter a valid email address.</p>';
        }
        setTimeout(() => {
            if (messageDiv) messageDiv.innerHTML = '';
        }, 3000);
    }
}

// ============================================
// HELPER FUNCTIONS
// ============================================

function showAbout() {
    alert('SoleMate - Your premium footwear destination since 2026');
}

function showContact() {
    alert('Contact us at:\n📧 support@solemate.com\n📞 (519) 555-0123\n📍 Windsor, ON, Canada');
}

function showSizeGuide() {
    alert('📏 Size Guide:\n\nUS 6 = EU 36\nUS 7 = EU 37\nUS 8 = EU 38\nUS 9 = EU 39\nUS 10 = EU 40\nUS 11 = EU 41\nUS 12 = EU 42');
}

function showShipping() {
    alert('🚚 Shipping Information:\n\n• Free shipping on orders over $100\n• Delivery within 3-5 business days\n• Tracking number provided via email');
}

function showFAQ() {
    alert('❓ Frequently Asked Questions:\n\nQ: What is your return policy?\nA: 30-day return policy for unworn items\n\nQ: How long does shipping take?\nA: 3-5 business days\n\nQ: Do you ship internationally?\nA: Currently shipping within Canada only');
}

function showReturns() {
    alert('🔄 Return Policy:\n\n• 30-day return window\n• Items must be unworn with original packaging\n• Free returns on defective items\n• Refund processed within 5-7 business days');
}

function showPrivacy() {
    alert('🔒 Privacy Policy:\n\nWe respect your privacy. Your personal information is never sold to third parties. We use SSL encryption to protect your data.');
}

function showTerms() {
    alert('📜 Terms & Conditions:\n\nBy using SoleMate, you agree to our terms and conditions. All sales are subject to our return policy.');
}

function showAccount() {
    showNotification('Account feature coming soon!', 'info');
}

// ============================================
// LOAD MORE PRODUCTS (Pagination)
// ============================================

let currentPage = 1;
const productsPerPage = 12;

function loadMoreProducts() {
    const start = 0;
    const end = currentPage * productsPerPage;
    const productsToShow = products.slice(start, end);
    
    if (productGrid) {
        productGrid.innerHTML = productsToShow.map(product => `
            <div class="product-card">
                <div class="product-image">
                    ${product.sale ? '<div class="sale-badge">SALE</div>' : ''}
                    <img src="${product.image}" alt="${product.name}">
                </div>
                <div class="product-info">
                    <div class="product-brand">${product.brand}</div>
                    <div class="product-name">${product.name}</div>
                    <div class="product-price">$${product.price}</div>
                    <button class="add-to-cart" onclick="addToCart(${product.id})">Add to Cart</button>
                </div>
            </div>
        `).join('');
    }
    
    currentPage++;
}

// ============================================
// SORT PRODUCTS
// ============================================

function sortProducts(criteria) {
    let sortedProducts = [...products];
    
    switch(criteria) {
        case 'price-low':
            sortedProducts.sort((a, b) => a.price - b.price);
            break;
        case 'price-high':
            sortedProducts.sort((a, b) => b.price - a.price);
            break;
        case 'rating':
            sortedProducts.sort((a, b) => b.rating - a.rating);
            break;
        case 'name':
            sortedProducts.sort((a, b) => a.name.localeCompare(b.name));
            break;
        default:
            sortedProducts = products;
    }
    
    displayProductsWithData(sortedProducts);
}

function displayProductsWithData(productsToShow) {
    if (!productGrid) return;
    
    productGrid.innerHTML = productsToShow.map(product => `
        <div class="product-card">
            <div class="product-image">
                ${product.sale ? '<div class="sale-badge">SALE</div>' : ''}
                <img src="${product.image}" alt="${product.name}" onerror="this.src='https://via.placeholder.com/300x250?text=${encodeURIComponent(product.name)}'">
            </div>
            <div class="product-info">
                <div class="product-brand">${product.brand}</div>
                <div class="product-name">${product.name}</div>
                <div class="product-rating">
                    ${'⭐'.repeat(Math.floor(product.rating))} ${product.rating} (${product.reviews})
                </div>
                <div class="product-price">
                    $${product.price.toFixed(2)}
                    ${product.originalPrice ? `<span class="original-price">$${product.originalPrice.toFixed(2)}</span>` : ''}
                </div>
                <button class="add-to-cart" onclick="addToCart(${product.id})">
                    🛒 Add to Cart
                </button>
            </div>
        </div>
    `).join('');
}

// ============================================
// EVENT LISTENERS
// ============================================

// Add CSS animation for slideOut
const style = document.createElement('style');
style.textContent = `
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Search on Enter key
if (searchInput) {
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchProducts();
        }
    });
}

// Newsletter form submission
if (newsletterForm) {
    newsletterForm.addEventListener('submit', subscribeNewsletter);
}

// ============================================
// INITIALIZATION
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    displayProducts();
    updateCartCount();
    
    // Add loading class removal
    setTimeout(() => {
        document.body.classList.add('loaded');
    }, 500);
    
    // Add smooth scrolling for all anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });
});

// ============================================
// EXPORT FUNCTIONS FOR GLOBAL USE
// ============================================

// Make functions available globally
window.addToCart = addToCart;
window.removeFromCart = removeFromCart;
window.updateQuantity = updateQuantity;
window.showCart = showCart;
window.checkout = checkout;
window.addToWishlist = addToWishlist;
window.showWishlist = showWishlist;
window.filterCategory = filterCategory;
window.searchProducts = searchProducts;
window.showSaleProducts = showSaleProducts;
window.showNotification = showNotification;
window.scrollToProducts = scrollToProducts;
window.subscribeNewsletter = subscribeNewsletter;
window.showAbout = showAbout;
window.showContact = showContact;
window.showSizeGuide = showSizeGuide;
window.showShipping = showShipping;
window.showFAQ = showFAQ;
window.showReturns = showReturns;
window.showPrivacy = showPrivacy;
window.showTerms = showTerms;
window.showAccount = showAccount;
window.sortProducts = sortProducts;
window.loadMoreProducts = loadMoreProducts;