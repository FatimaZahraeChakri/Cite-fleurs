let hamburgerMenu = document.querySelector('#menu-btn');
let userBtn = document.querySelector('#user-btn');

if (hamburgerMenu) {
    hamburgerMenu.addEventListener('click', function () {
        let nav = document.querySelector('.navbar');
        if (nav) nav.classList.toggle('active');
    });
}

if (userBtn) {
    userBtn.addEventListener('click', function () {
        let userBox = document.querySelector('.user-box');
        if (userBox) userBox.classList.toggle('active');
    });
}

// Fermer le formulaire et rediriger vers la page des produits
const closeBtn = document.querySelector('#close-edit');
if (closeBtn) {
    closeBtn.addEventListener('click', () => {
        window.location.href = 'admin_product.php';
    });
}





