// Gestion du panier
class ShoppingCart {
    constructor() {
        this.items = JSON.parse(localStorage.getItem('cart')) || [];
        this.init();
    }

    init() {
        this.updateCartDisplay();
        this.bindEvents();
    }

    bindEvents() {
        // Boutons "Ajouter au panier"
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('add-to-cart')) {
                const product = e.target.getAttribute('data-product');
                const price = parseFloat(e.target.getAttribute('data-price'));
                const name = e.target.closest('.product-card').querySelector('h3').textContent;
                this.addItem(product, name, price);
            }
        });

        // Bouton de finalisation
        const checkoutBtn = document.getElementById('checkout-btn');
        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', () => this.checkout());
        }
    }

    addItem(productId, name, price) {
        const existingItem = this.items.find(item => item.id === productId);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            this.items.push({
                id: productId,
                name: name,
                price: price,
                quantity: 1
            });
        }
        
        this.saveCart();
        this.updateCartDisplay();
        this.showAddToCartMessage(name);
    }

    removeItem(productId) {
        this.items = this.items.filter(item => item.id !== productId);
        this.saveCart();
        this.updateCartDisplay();
    }

    updateQuantity(productId, quantity) {
        const item = this.items.find(item => item.id === productId);
        if (item) {
            if (quantity <= 0) {
                this.removeItem(productId);
            } else {
                item.quantity = quantity;
                this.saveCart();
                this.updateCartDisplay();
            }
        }
    }

    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.items));
    }

    updateCartDisplay() {
        this.updateCartCount();
        this.updateCartItems();
        this.updateCartSummary();
    }

    updateCartCount() {
        const count = this.items.reduce((total, item) => total + item.quantity, 0);
        const cartCounts = document.querySelectorAll('.cart-count');
        cartCounts.forEach(countEl => {
            countEl.textContent = count;
        });
    }

    updateCartItems() {
        const cartEmpty = document.getElementById('cart-empty');
        const cartItemsList = document.getElementById('cart-items-list');
        const cartSummary = document.getElementById('cart-summary');

        if (this.items.length === 0) {
            cartEmpty.style.display = 'block';
            cartItemsList.style.display = 'none';
            cartSummary.style.display = 'none';
        } else {
            cartEmpty.style.display = 'none';
            cartItemsList.style.display = 'block';
            cartSummary.style.display = 'block';
            this.renderCartItems();
        }
    }

    renderCartItems() {
        const cartItemsList = document.getElementById('cart-items-list');
        cartItemsList.innerHTML = '';

        this.items.forEach(item => {
            const cartItem = document.createElement('div');
            cartItem.className = 'cart-item';
            cartItem.innerHTML = `
                <div class="cart-item-image">
                    <div class="image-placeholder">${item.name}</div>
                </div>
                <div class="cart-item-details">
                    <h4>${item.name}</h4>
                    <p class="cart-item-price">${item.price}€</p>
                </div>
                <div class="cart-item-controls">
                    <div class="quantity-controls">
                        <button class="quantity-btn minus" data-id="${item.id}">-</button>
                        <span class="quantity">${item.quantity}</span>
                        <button class="quantity-btn plus" data-id="${item.id}">+</button>
                    </div>
                    <button class="remove-item" data-id="${item.id}">Supprimer</button>
                </div>
                <div class="cart-item-total">
                    ${(item.price * item.quantity).toFixed(2)}€
                </div>
            `;
            cartItemsList.appendChild(cartItem);
        });

        // Bind events for quantity controls
        cartItemsList.querySelectorAll('.quantity-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = e.target.getAttribute('data-id');
                const isPlus = e.target.classList.contains('plus');
                const item = this.items.find(item => item.id === id);
                
                if (item) {
                    const newQuantity = isPlus ? item.quantity + 1 : item.quantity - 1;
                    this.updateQuantity(id, newQuantity);
                }
            });
        });

        // Bind events for remove buttons
        cartItemsList.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = e.target.getAttribute('data-id');
                this.removeItem(id);
            });
        });
    }

    updateCartSummary() {
        const subtotal = this.items.reduce((total, item) => total + (item.price * item.quantity), 0);
        const shipping = 5; // Frais de port fixes
        const total = subtotal + shipping;

        const subtotalEl = document.getElementById('subtotal');
        const totalEl = document.getElementById('total');

        if (subtotalEl) subtotalEl.textContent = `${subtotal.toFixed(2)}€`;
        if (totalEl) totalEl.textContent = `${total.toFixed(2)}€`;
    }

    showAddToCartMessage(productName) {
        // Créer une notification temporaire
        const notification = document.createElement('div');
        notification.className = 'add-to-cart-notification';
        notification.innerHTML = `
            <div class="notification-content">
                <span>✓ ${productName} ajouté au panier</span>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Animation d'apparition
        setTimeout(() => notification.classList.add('show'), 100);
        
        // Supprimer après 3 secondes
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    checkout() {
        if (this.items.length === 0) {
            alert('Votre panier est vide');
            return;
        }

        // Ici vous pouvez intégrer un système de paiement
        // Pour l'instant, on simule une commande
        const total = this.items.reduce((total, item) => total + (item.price * item.quantity), 0) + 5;
        
        if (confirm(`Confirmer la commande pour ${total.toFixed(2)}€ ?`)) {
            // Simuler l'envoi de la commande
            alert('Commande confirmée ! Vous recevrez un email de confirmation.');
            
            // Vider le panier
            this.items = [];
            this.saveCart();
            this.updateCartDisplay();
        }
    }

    getTotalItems() {
        return this.items.reduce((total, item) => total + item.quantity, 0);
    }

    getTotalPrice() {
        return this.items.reduce((total, item) => total + (item.price * item.quantity), 0);
    }
}

// Initialiser le panier quand le DOM est chargé
document.addEventListener('DOMContentLoaded', () => {
    window.cart = new ShoppingCart();
});
