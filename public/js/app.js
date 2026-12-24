document.addEventListener('DOMContentLoaded', () => {
    const role = document.querySelector('#role');
    const shopNameGroup = document.querySelector('#shop-name-group');
    const shopName = document.querySelector('#shop_name');

    const syncSellerFields = () => {
        if (!role || !shopNameGroup || !shopName) return;
        const isSeller = role.value === 'seller';
        shopNameGroup.classList.toggle('d-none', !isSeller);
        shopName.required = isSeller;
    };

    role?.addEventListener('change', syncSellerFields);
    syncSellerFields();

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });
});
