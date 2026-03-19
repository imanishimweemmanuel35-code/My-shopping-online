// Fetch products from backend (optional: using AJAX)
document.addEventListener("DOMContentLoaded", () => {
    fetch('customer/products.php')
        .then(res => res.json())
        .then(data => {
            let container = document.getElementById('products');
            data.forEach(product => {
                let div = document.createElement('div');
                div.innerHTML = `<h3>${product.name}</h3>
                                 <p>${product.description}</p>
                                 <p>$${product.price}</p>`;
                container.appendChild(div);
            });
        });
});