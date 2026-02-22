$(document).ready(function() {
    // Add to cart
    $('.add-to-cart').click(function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const price = $(this).data('price');
        const image = $(this).data('image');

        $.ajax({
            url: 'api/cart.php',
            method: 'POST',
            data: {
                action: 'add',
                id: id,
                name: name,
                price: price,
                image: image
            },
            success: function(response) {
                const res = JSON.parse(response);
                if (res.status === 'success') {
                    $('#cart-badge').text(res.cart_count);
                    updateCartPreview();
                    alert('Item added to cart!');
                }
            }
        });
    });

    // Update cart preview
    function updateCartPreview() {
        if ($('#cart-preview-items').length === 0) return;

        $.ajax({
            url: 'api/cart.php',
            method: 'GET',
            data: { action: 'get' },
            success: function(response) {
                const res = JSON.parse(response);
                let html = '';
                if (res.items.length === 0) {
                    html = `<div class="text-center py-4 text-muted">
                                <i class="fas fa-shopping-cart fs-1 mb-3"></i>
                                <p>Your cart is empty.</p>
                            </div>`;
                } else {
                    res.items.forEach(item => {
                        html += `<div class="d-flex justify-content-between mb-3 align-items-center">
                                    <div class="small">
                                        <div class="fw-bold text-dark">${item.name}</div>
                                        <div class="text-muted">x ${item.quantity}</div>
                                    </div>
                                    <div class="fw-bold text-primary small">₱${(item.price * item.quantity).toFixed(2)}</div>
                                </div>`;
                    });
                }
                $('#cart-preview-items').html(html);
                $('#cart-preview-total').text('₱' + res.total.toFixed(2));
            }
        });
    }

    // Initial load
    updateCartPreview();
});
