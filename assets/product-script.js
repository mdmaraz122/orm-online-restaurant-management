// 1. JS validation: ভুল থাকলে error দেখায় এবং false ফেরত দেয়
function validateProduct(imageRequired) {
    var name = document.getElementById("name").value.trim();
    var category = document.getElementById("category_id").value;
    var price = document.getElementById("price").value.trim();
    var status = document.getElementById("status").value;
    var image = document.getElementById("image").files[0];
    var errors = {};

    if (name === "") {
        errors.name = "Product name is required.";
    } else if (name.length < 2 || name.length > 150) {
        errors.name = "Name must be 2 to 150 characters.";
    } else if (!/^[\p{L}\p{M}\p{N} &'().,-]+$/u.test(name)) {
        errors.name = "Name contains invalid characters.";
    }

    if (category === "") {
        errors.category_id = "Select a category.";
    }

    if (price === "") {
        errors.price = "Price is required.";
    } else if (!/^\d{1,8}(\.\d{1,2})?$/.test(price) || Number(price) <= 0) {
        errors.price = "Enter a valid price, like 250 or 250.50.";
    }

    if (status !== "active" && status !== "inactive") {
        errors.status = "Select a status.";
    }

    if (!image) {
        if (imageRequired) {
            errors.image = "Product image is required.";
        }
    } else if (image.type !== "image/jpeg" && image.type !== "image/png") {
        errors.image = "Only JPG or PNG images are allowed.";
    } else if (image.size > 2 * 1024 * 1024) {
        errors.image = "Image must be 2 MB or smaller.";
    }

    return showErrors(errors);
}

// 2. Validation ঠিক থাকলে AJAX। FormData ছবিটাও সঙ্গে পাঠায়।
function createProduct() {
    if (validateProduct(true)) {
        var data = new FormData(document.getElementById("product-form"));
        sendForm("../Controller/product-store.php", data, goToProductList);
    }
    return false;
}

function updateProduct() {
    if (validateProduct(false)) {
        var data = new FormData(document.getElementById("product-form"));
        sendForm("../Controller/product-update.php", data, goToProductList);
    }
    return false;
}

function deleteProduct(id) {
    if (!confirm("Are you sure you want to delete this product?")) {
        return;
    }
    var data = new FormData();
    data.append("id", id);
    sendForm("../Controller/product-delete.php", data, goToProductList);
}

function goToProductList() {
    window.location.href = "product-list.php";
}
