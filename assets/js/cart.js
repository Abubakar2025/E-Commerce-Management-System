// Resolve project base URL by walking up to the folder that contains index.php
(function(){
    const path = window.location.pathname;
    // strip the file name and one of the known sub-folders
    const known = ['/auth','/cart','/orders','/admin','/products','/includes'];
    let dir = path.substring(0, path.lastIndexOf('/'));
    for (const k of known) {
        if (dir.endsWith(k)) { dir = dir.slice(0, -k.length); break; }
    }
    if (!dir.endsWith('/')) dir += '/';
    window.QSCENTS_BASE = dir;
})();

function addToCart(productId, qty){
    qty = qty || 1;
    const fd = new FormData();
    fd.append('product_id', productId);
    fd.append('qty', qty);

    fetch(window.QSCENTS_BASE + 'cart/add_to_cart.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            if (data.ok) {
                const badge = document.getElementById('cartBadge');
                if (badge) badge.textContent = data.count;
                window.toast && window.toast('Added to cart');
            } else {
                window.toast && window.toast(data.message || 'Could not add', 'error');
            }
        })
        .catch(()=> window.toast && window.toast('Network error', 'error'));
}

function updateQty(productId, qty){
    const fd = new FormData();
    fd.append('id', productId);
    fd.append('qty', qty);
    fetch(window.QSCENTS_BASE + 'cart/update_cart.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            if (data.ok) location.reload();
            else window.toast && window.toast(data.message || 'Could not update', 'error');
        });
}
