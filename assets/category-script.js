// 1. JS validation: ভুল থাকলে error দেখায় এবং false ফেরত দেয়
function validateCategory() {
    var name = document.getElementById("name").value.trim();
    var status = document.getElementById("status").value;
    var errors = {};

    if (name === "") {
        errors.name = "Category name is required.";
    } else if (name.length < 2 || name.length > 100) {
        errors.name = "Name must be 2 to 100 characters.";
    } else if (!/^[\p{L}\p{M}\p{N} &'().,-]+$/u.test(name)) {
        errors.name = "Name contains invalid characters.";
    }

    if (status !== "active" && status !== "inactive") {
        errors.status = "Select a status.";
    }

    return showErrors(errors);
}

// 2. Validation ঠিক থাকলে AJAX। return false মানে browser page reload করবে না।
function createCategory() {
    if (validateCategory()) {
        var data = new FormData(document.getElementById("category-form"));
        sendForm("../Controller/category-store.php", data, goToCategoryList);
    }
    return false;
}

function updateCategory() {
    if (validateCategory()) {
        var data = new FormData(document.getElementById("category-form"));
        sendForm("../Controller/category-update.php", data, goToCategoryList);
    }
    return false;
}

function deleteCategory(id) {
    if (!confirm("Are you sure you want to delete this category?")) {
        return;
    }
    var data = new FormData();
    data.append("id", id);
    sendForm("../Controller/category-delete.php", data, goToCategoryList);
}

function goToCategoryList() {
    window.location.href = "category-list.php";
}
