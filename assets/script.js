// assets/js/script.js

document.addEventListener('DOMContentLoaded', () => {
    // Only try to update cart if we have the display element
    if (document.getElementById('cart-count')) {
        // Initial count is now set by PHP in header.
    }

    // Add to Cart Buttons
    const buttons = document.querySelectorAll('.btn-add-cart');
    buttons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name');
            const price = btn.getAttribute('data-price');

            addToCart(id, name, price);
        });
    });
});

function addToCart(id, name, price) {
    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('id', id);
    formData.append('name', name);
    formData.append('price', price);

    // Use AJAX_URL defined in header.php
    // If not defined, fallback to 'cart_ajax.php'
    const url = (typeof AJAX_URL !== 'undefined') ? AJAX_URL : 'cart_ajax.php';

    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.status === 'success') {
            const countEl = document.getElementById('cart-count');
            if (countEl) countEl.textContent = data.count;
            alert('Item added to cart!');
        } else {
            alert('Failed to add item: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while adding to cart.');
    });
}
