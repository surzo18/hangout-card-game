export function initProduct() {
    console.log("Product management script loaded.");

    window.confirmDelete = function() {
        if (confirm('Are you sure you want to delete this product?')) {
            document.getElementById('delete-product-form').submit();
        }
    };

    window.confirmSave = function() {
        return confirm('Are you sure you want to save changes?');
    };
}

initProduct();
