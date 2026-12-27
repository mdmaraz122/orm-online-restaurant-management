function validateForm() {
    let name = document.getElementById("CustomerName").value.trim();
    let id = document.getElementById("CustomerID").value.trim();
    let username = document.getElementById("CustomerUsername").value.trim();
    let email = document.getElementById("CustomerEmail").value.trim();
    let password = document.getElementById("CustomerPassword").value;
    let gender = document.querySelector('input[name="CustomerGender"]:checked');
    let errors = [];
    if (name === "") errors.push("Name is required.");
    if (!/^[0-9]{8}$/.test(id)) errors.push("Customer ID must contain exactly 8 digits.");
    if (!/^[A-Za-z0-9_]{3,50}$/.test(username)) errors.push("Invalid username.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push("Invalid email.");
    if (password.length < 6) errors.push("Use at least 6 password characters.");
    if (!gender) errors.push("Select a gender.");
    document.getElementById("jsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}

// A reusable AJAX GET request that expects JSON.
function requestJSON(url, onSuccess, onError) {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", url, true);
    xhr.onload = function () {
        if (xhr.status !== 200) { onError(); return; }
        let data;
        try { data = JSON.parse(xhr.responseText); }
        catch (error) { onError(); return; }
        onSuccess(data);
    };
    xhr.onerror = onError;
    xhr.send();
}

function checkAvailability(inputId, messageId, field) {
    let input = document.getElementById(inputId);
    if (!input) return;
    let message = document.getElementById(messageId);
    let requestNumber = 0;
    input.addEventListener("input", function () {
        requestNumber++;
        message.textContent = "";
    });
    input.addEventListener("blur", function () {
        let value = input.value.trim();
        let current = ++requestNumber;
        if (value === "") return;
        let url = "../Controller/nayem_check_id.php?field=" + field +
            "&value=" + encodeURIComponent(value);
        requestJSON(url, function (data) {
            if (current !== requestNumber) return;
            message.textContent = data.exists ? "Already exists." : "Available.";
        }, function () {
            if (current === requestNumber) message.textContent = "Could not check.";
        });
    });
}
checkAvailability("CustomerID", "idMessage", "id");
checkAvailability("CustomerUsername", "usernameMessage", "username");

let contactMessage = document.getElementById("message");
if (contactMessage) {
    function countMessage() {
        document.getElementById("count").textContent =
            "Characters: " + contactMessage.value.length;
    }
    contactMessage.addEventListener("input", countMessage);
    countMessage();
}

// Live search: show matching customers without reloading the dashboard.
let searchBox = document.getElementById("LiveSearch");
if (searchBox) {
    let results = document.getElementById("liveResults");
    let timer;
    let requestNumber = 0;
    searchBox.addEventListener("input", function () {
        let value = searchBox.value.trim();
        let current = ++requestNumber;
        clearTimeout(timer);
        results.textContent = "";
        if (value === "") return;
        timer = setTimeout(function () {
            requestJSON("../Controller/nayem_search.php?search=" + encodeURIComponent(value),
                function (customers) {
                    if (current !== requestNumber) return;
                    results.textContent = customers.length ? "Live matches:" : "No matches.";
                    for (let customer of customers) {
                        let item = document.createElement("p");
                        let link = document.createElement("a");
                        link.href = "../view/nayem_update.php?id=" + encodeURIComponent(customer.id);
                        link.textContent = customer.name + " (" + customer.id_number + ")";
                        item.appendChild(link);
                        results.appendChild(item);
                    }
                }, function () {
                    if (current === requestNumber) results.textContent = "Search failed.";
                });
        }, 250);
    });
}

function validateContactForm() {
    let customerName = document.getElementById("customerName").value.trim();
    let customerId = document.getElementById("customerId").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let gender = document.querySelector('input[name="gender"]:checked');
    let message = document.getElementById("message").value.trim();
    let terms = document.getElementById("terms").checked;
    let errors = [];

    if (customerName === "") errors.push("Customer name is required.");
    if (!/^[0-9]{8}$/.test(customerId)) errors.push("Customer ID must contain exactly 8 digits.");
    if (email === "") errors.push("Email is required.");
    if (phone === "") errors.push("Phone is required.");
    if (!gender) errors.push("Select a gender.");
    if (message === "") errors.push("Message is required.");
    if (!terms) errors.push("Accept the terms.");

    document.getElementById("contactJsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}

function validateLoginForm() {
    let form = document.getElementById("loginForm");
    let errors = [];

    if (form.elements.CustomerUsername.value.trim() === "") errors.push("Username is required.");
    if (form.elements.CustomerPassword.value === "") errors.push("Password is required.");

    document.getElementById("loginJsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}
