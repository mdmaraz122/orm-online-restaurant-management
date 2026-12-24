// assets/user_contact.js — Client-side validation, Edit/Select helpers, and XMLHttpRequest AJAX

let userEmailDuplicate = false;
let userEmailCheckedValue = "";
let emailCheckSeq = 0;

let userSearchTimer = null;
let userSearchSeq = 0;

let contactSearchTimer = null;
let contactSearchSeq = 0;

function setText(id, message, className) {
    const el = document.getElementById(id);
    if (!el) return;
    el.textContent = message;
    if (className !== undefined) {
        el.className = className;
    }
}

function clearUserErrors() {
    setText("errName", "");
    setText("errEmail", "");
    setText("errPhone", "");
    setText("errRole", "");
    setText("errGender", "");
    setText("errStatus", "");
    setText("errPassword", "");
    setText("formMessage", "", "");
}

function clearContactErrors() {
    setText("errMsgId", "");
    setText("errMsgStatus", "");
    setText("statusMessage", "", "");
}

// ==========================================
// USER MANAGEMENT
// ==========================================

function validateUserForm() {
    clearUserErrors();

    const action = document.getElementById("userAction").value;
    const name = document.getElementById("username").value.trim();
    const email = document.getElementById("email").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const role = document.getElementById("userrole").value;
    const gender = document.getElementById("gender").value;
    const status = document.getElementById("userstatus").value;
    const password = document.getElementById("password").value;

    let hasError = false;

    if (name === "") {
        setText("errName", "Full name is required.");
        hasError = true;
    } else if (name.length < 2 || name.length > 100) {
        setText("errName", "Full name must be between 2 and 100 characters.");
        hasError = true;
    } else if (!/^[A-Za-z .'-]+$/.test(name)) {
        setText("errName", "Full name can only contain letters, spaces, dots, apostrophes, and hyphens.");
        hasError = true;
    }

    if (email === "") {
        setText("errEmail", "Email address is required.");
        hasError = true;
    } else if (email.length > 150 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        setText("errEmail", "Please enter a valid email address.");
        hasError = true;
    } else if (userEmailDuplicate && userEmailCheckedValue === email.toLowerCase()) {
        setText("errEmail", "This email address is already registered.");
        hasError = true;
    }

    if (phone === "") {
        setText("errPhone", "Phone number is required.");
        hasError = true;
    } else if (!/^[0-9+\- ]{7,20}$/.test(phone)) {
        setText("errPhone", "Phone must be 7 to 20 characters (digits, +, -, or spaces).");
        hasError = true;
    }

    if (!["Manager", "Cashier", "Head Chef"].includes(role)) {
        setText("errRole", "Please select a valid role.");
        hasError = true;
    }

    if (!["male", "female"].includes(gender)) {
        setText("errGender", "Please select a valid gender.");
        hasError = true;
    }

    if (!["active", "inactive"].includes(status)) {
        setText("errStatus", "Please select a valid status.");
        hasError = true;
    }

    if (action === "add") {
        if (password === "") {
            setText("errPassword", "Password is required for a new user.");
            hasError = true;
        } else if (password.length < 6 || password.length > 100) {
            setText("errPassword", "Password must be between 6 and 100 characters.");
            hasError = true;
        }
    } else if (password !== "") {
        if (password.length < 6 || password.length > 100) {
            setText("errPassword", "New password must be between 6 and 100 characters.");
            hasError = true;
        }
    }

    if (hasError) {
        setText("formMessage", "Please fix the errors highlighted above.", "error");
        return false;
    }

    return true;
}

function editUser(button) {
    clearUserErrors();
    userEmailDuplicate = false;
    userEmailCheckedValue = "";
    setText("emailCheckMsg", "", "form-hint");

    document.getElementById("userAction").value = "update";
    document.getElementById("userId").value = button.dataset.id || "0";
    document.getElementById("username").value = button.dataset.name || "";
    document.getElementById("email").value = button.dataset.email || "";
    document.getElementById("phone").value = button.dataset.phone || "";
    document.getElementById("userrole").value = button.dataset.role || "Manager";
    document.getElementById("gender").value = button.dataset.gender || "male";
    document.getElementById("userstatus").value = button.dataset.status || "active";
    document.getElementById("password").value = "";

    document.getElementById("userLegend").textContent = "Edit User (#" + (button.dataset.id || "") + ")";
    document.getElementById("userSubmitBtn").textContent = "Update User";
    document.getElementById("passwordHint").textContent = "Leave blank to keep current password (min 6 characters if changing).";

    document.getElementById("userForm").scrollIntoView({ behavior: "smooth", block: "start" });
}

function resetUserForm() {
    clearUserErrors();
    userEmailDuplicate = false;
    userEmailCheckedValue = "";
    setText("emailCheckMsg", "", "form-hint");

    document.getElementById("userAction").value = "add";
    document.getElementById("userId").value = "0";
    document.getElementById("username").value = "";
    document.getElementById("email").value = "";
    document.getElementById("phone").value = "";
    document.getElementById("userrole").value = "Manager";
    document.getElementById("gender").value = "male";
    document.getElementById("userstatus").value = "active";
    document.getElementById("password").value = "";

    document.getElementById("userLegend").textContent = "Add User";
    document.getElementById("userSubmitBtn").textContent = "Add User";
    document.getElementById("passwordHint").textContent = "Required for new user (6 to 100 characters).";
}

function confirmDeleteUser() {
    return confirm("Are you sure you want to delete this user?");
}

function checkUserEmailAvailability() {
    const emailInput = document.getElementById("email");
    const idInput = document.getElementById("userId");
    if (!emailInput) return;

    const email = emailInput.value.trim();
    const excludeId = idInput ? parseInt(idInput.value, 10) || 0 : 0;

    if (email === "" || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        userEmailDuplicate = false;
        userEmailCheckedValue = "";
        setText("emailCheckMsg", "", "form-hint");
        return;
    }

    const thisSeq = ++emailCheckSeq;
    setText("emailCheckMsg", "Checking email availability...", "form-hint");

    const xhr = new XMLHttpRequest();
    const url = "../Controller/user_check_email.php?email=" + encodeURIComponent(email) + "&exclude_id=" + encodeURIComponent(excludeId);
    xhr.open("GET", url, true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState !== 4 || thisSeq !== emailCheckSeq) return;

        let data = null;
        try {
            data = JSON.parse(xhr.responseText);
        } catch (err) {
            setText("emailCheckMsg", "Could not check email right now.", "error");
            return;
        }

        if (xhr.status === 401 || xhr.status === 403) {
            setText("emailCheckMsg", data.message || "Unauthorized.", "error");
            return;
        }

        if (xhr.status === 200 && data && data.ok) {
            userEmailDuplicate = Boolean(data.exists);
            userEmailCheckedValue = email.toLowerCase();
            setText("emailCheckMsg", data.message, data.exists ? "error" : "success");
        } else {
            userEmailDuplicate = false;
            userEmailCheckedValue = "";
            setText("emailCheckMsg", (data && data.message) ? data.message : "Could not check email.", "error");
        }
    };
    xhr.send();
}

function renderUsersTable(users) {
    const table = document.getElementById("userTable");
    const tbody = document.getElementById("userTableBody");
    if (!table || !tbody) return;

    const csrfToken = table.dataset.csrf || "";
    const currentId = parseInt(table.dataset.currentId || "0", 10) || 0;

    tbody.innerHTML = "";

    if (!users || users.length === 0) {
        const tr = document.createElement("tr");
        const td = document.createElement("td");
        td.colSpan = 8;
        td.className = "empty-row";
        td.textContent = "No matching users found.";
        tr.appendChild(td);
        tbody.appendChild(tr);
        return;
    }

    users.forEach(function (u) {
        const tr = document.createElement("tr");

        const tdId = document.createElement("td");
        tdId.textContent = String(u.id);
        tr.appendChild(tdId);

        const tdName = document.createElement("td");
        tdName.appendChild(document.createTextNode(String(u.name)));
        if (currentId > 0 && parseInt(u.id, 10) === currentId) {
            const youSpan = document.createElement("span");
            youSpan.className = "form-hint";
            youSpan.textContent = "(You)";
            tdName.appendChild(youSpan);
        }
        tr.appendChild(tdName);

        const tdEmail = document.createElement("td");
        tdEmail.textContent = String(u.email);
        tr.appendChild(tdEmail);

        const tdPhone = document.createElement("td");
        tdPhone.textContent = String(u.phone);
        tr.appendChild(tdPhone);

        const tdRole = document.createElement("td");
        tdRole.textContent = String(u.role);
        tr.appendChild(tdRole);

        const tdGender = document.createElement("td");
        tdGender.textContent = String(u.gender);
        tr.appendChild(tdGender);

        const tdStatus = document.createElement("td");
        const badge = document.createElement("span");
        const statusVal = String(u.status);
        badge.className = "badge " + (statusVal === "active" ? "badge-active" : "badge-inactive");
        badge.textContent = statusVal;
        tdStatus.appendChild(badge);
        tr.appendChild(tdStatus);

        const tdAction = document.createElement("td");
        tdAction.className = "action-cell";

        const editBtn = document.createElement("button");
        editBtn.type = "button";
        editBtn.textContent = "Edit";
        editBtn.dataset.id = String(u.id);
        editBtn.dataset.name = String(u.name);
        editBtn.dataset.email = String(u.email);
        editBtn.dataset.phone = String(u.phone);
        editBtn.dataset.role = String(u.role);
        editBtn.dataset.gender = String(u.gender);
        editBtn.dataset.status = statusVal;
        editBtn.onclick = function () { editUser(editBtn); };
        tdAction.appendChild(editBtn);

        const delForm = document.createElement("form");
        delForm.action = "../Controller/user_controller.php";
        delForm.method = "post";
        delForm.className = "inline-form";
        delForm.onsubmit = function () { return confirmDeleteUser(); };

        const csrfInput = document.createElement("input");
        csrfInput.type = "hidden";
        csrfInput.name = "csrf_token";
        csrfInput.value = csrfToken;
        delForm.appendChild(csrfInput);

        const actInput = document.createElement("input");
        actInput.type = "hidden";
        actInput.name = "action";
        actInput.value = "delete";
        delForm.appendChild(actInput);

        const idInput = document.createElement("input");
        idInput.type = "hidden";
        idInput.name = "id";
        idInput.value = String(u.id);
        delForm.appendChild(idInput);

        const delBtn = document.createElement("button");
        delBtn.type = "submit";
        delBtn.className = "btn-danger";
        delBtn.textContent = "Delete";
        delForm.appendChild(delBtn);

        tdAction.appendChild(delForm);
        tr.appendChild(tdAction);

        tbody.appendChild(tr);
    });
}

function runUserSearch(keyword) {
    const thisSeq = ++userSearchSeq;
    setText("userSearchStatus", "Searching...");

    const xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/user_search.php?q=" + encodeURIComponent(keyword), true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState !== 4 || thisSeq !== userSearchSeq) return;

        let data = null;
        try {
            data = JSON.parse(xhr.responseText);
        } catch (err) {
            setText("userSearchStatus", "Search error.");
            return;
        }

        if (xhr.status === 401 || xhr.status === 403) {
            setText("userSearchStatus", data.message || "Unauthorized.");
            return;
        }

        if (xhr.status === 200 && data && data.ok) {
            renderUsersTable(data.users);
            setText("userSearchStatus", data.count + " user(s)");
        } else {
            setText("userSearchStatus", "Search failed.");
        }
    };
    xhr.send();
}

// ==========================================
// CONTACT MANAGEMENT
// ==========================================

function validateContactForm() {
    clearContactErrors();

    const idVal = document.getElementById("msgid").value.trim();
    const status = document.getElementById("statusselect").value;
    let hasError = false;

    if (idVal === "" || !/^\d+$/.test(idVal) || parseInt(idVal, 10) <= 0) {
        setText("errMsgId", "Please enter a valid numeric message ID (or click 'Select').");
        hasError = true;
    }

    if (!["new", "read"].includes(status)) {
        setText("errMsgStatus", "Please select a valid status (new or read).");
        hasError = true;
    }

    if (hasError) {
        setText("statusMessage", "Please fix the errors highlighted above.", "error");
        return false;
    }

    return true;
}

function selectContact(button) {
    clearContactErrors();
    const id = button.dataset.id || "";
    const status = button.dataset.status || "read";
    const name = button.dataset.name || "";
    const subject = button.dataset.subject || "";

    document.getElementById("msgid").value = id;
    document.getElementById("statusselect").value = status;
    document.getElementById("selectedContactInfo").textContent =
        "Selected #" + id + " — " + name + " (" + subject + ")";

    document.getElementById("contactForm").scrollIntoView({ behavior: "smooth", block: "start" });
}

function resetContactForm() {
    clearContactErrors();
    document.getElementById("msgid").value = "";
    document.getElementById("statusselect").value = "read";
    document.getElementById("selectedContactInfo").textContent =
        "Select a message from the table above to update its status.";
}

function confirmDeleteContact() {
    return confirm("Are you sure you want to delete this customer message?");
}

function renderContactsTable(contacts) {
    const table = document.getElementById("msgtable");
    const tbody = document.getElementById("contactTableBody");
    if (!table || !tbody) return;

    const csrfToken = table.dataset.csrf || "";
    tbody.innerHTML = "";

    if (!contacts || contacts.length === 0) {
        const tr = document.createElement("tr");
        const td = document.createElement("td");
        td.colSpan = 7;
        td.className = "empty-row";
        td.textContent = "No matching messages found.";
        tr.appendChild(td);
        tbody.appendChild(tr);
        return;
    }

    contacts.forEach(function (c) {
        const tr = document.createElement("tr");

        const tdId = document.createElement("td");
        tdId.textContent = String(c.id);
        tr.appendChild(tdId);

        const tdName = document.createElement("td");
        tdName.textContent = String(c.customer_name);
        tr.appendChild(tdName);

        const tdEmail = document.createElement("td");
        tdEmail.textContent = String(c.customer_email);
        tr.appendChild(tdEmail);

        const tdSubject = document.createElement("td");
        tdSubject.textContent = String(c.subject);
        tr.appendChild(tdSubject);

        const tdMsg = document.createElement("td");
        tdMsg.textContent = String(c.message);
        tr.appendChild(tdMsg);

        const tdStatus = document.createElement("td");
        const badge = document.createElement("span");
        const statusVal = String(c.status);
        badge.className = "badge " + (statusVal === "read" ? "badge-read" : "badge-new");
        badge.textContent = statusVal;
        tdStatus.appendChild(badge);
        tr.appendChild(tdStatus);

        const tdAction = document.createElement("td");
        tdAction.className = "action-cell";

        const selectBtn = document.createElement("button");
        selectBtn.type = "button";
        selectBtn.textContent = "Select";
        selectBtn.dataset.id = String(c.id);
        selectBtn.dataset.status = statusVal;
        selectBtn.dataset.name = String(c.customer_name);
        selectBtn.dataset.subject = String(c.subject);
        selectBtn.onclick = function () { selectContact(selectBtn); };
        tdAction.appendChild(selectBtn);

        const delForm = document.createElement("form");
        delForm.action = "../Controller/contact_controller.php";
        delForm.method = "post";
        delForm.className = "inline-form";
        delForm.onsubmit = function () { return confirmDeleteContact(); };

        const csrfInput = document.createElement("input");
        csrfInput.type = "hidden";
        csrfInput.name = "csrf_token";
        csrfInput.value = csrfToken;
        delForm.appendChild(csrfInput);

        const actInput = document.createElement("input");
        actInput.type = "hidden";
        actInput.name = "action";
        actInput.value = "delete";
        delForm.appendChild(actInput);

        const idInput = document.createElement("input");
        idInput.type = "hidden";
        idInput.name = "id";
        idInput.value = String(c.id);
        delForm.appendChild(idInput);

        const delBtn = document.createElement("button");
        delBtn.type = "submit";
        delBtn.className = "btn-danger";
        delBtn.textContent = "Delete";
        delForm.appendChild(delBtn);

        tdAction.appendChild(delForm);
        tr.appendChild(tdAction);

        tbody.appendChild(tr);
    });
}

function runContactSearch(keyword) {
    const thisSeq = ++contactSearchSeq;
    setText("contactSearchStatus", "Searching...");

    const xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/contact_search.php?q=" + encodeURIComponent(keyword), true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState !== 4 || thisSeq !== contactSearchSeq) return;

        let data = null;
        try {
            data = JSON.parse(xhr.responseText);
        } catch (err) {
            setText("contactSearchStatus", "Search error.");
            return;
        }

        if (xhr.status === 401 || xhr.status === 403) {
            setText("contactSearchStatus", data.message || "Unauthorized.");
            return;
        }

        if (xhr.status === 200 && data && data.ok) {
            renderContactsTable(data.contacts);
            setText("contactSearchStatus", data.count + " message(s)");
        } else {
            setText("contactSearchStatus", "Search failed.");
        }
    };
    xhr.send();
}

// ==========================================
// EVENT BINDING (Runs safely on either page)
// ==========================================

document.addEventListener("DOMContentLoaded", function () {
    const emailInput = document.getElementById("email");
    if (emailInput) {
        emailInput.addEventListener("blur", checkUserEmailAvailability);
        emailInput.addEventListener("input", function () {
            userEmailDuplicate = false;
            userEmailCheckedValue = "";
            setText("emailCheckMsg", "", "form-hint");
        });
    }

    const userSearchInput = document.getElementById("userSearch");
    if (userSearchInput) {
        userSearchInput.addEventListener("input", function () {
            clearTimeout(userSearchTimer);
            const val = userSearchInput.value.trim();
            userSearchTimer = setTimeout(function () {
                runUserSearch(val);
            }, 250);
        });
    }

    const contactSearchInput = document.getElementById("contactSearch");
    if (contactSearchInput) {
        contactSearchInput.addEventListener("input", function () {
            clearTimeout(contactSearchTimer);
            const val = contactSearchInput.value.trim();
            contactSearchTimer = setTimeout(function () {
                runContactSearch(val);
            }, 250);
        });
    }
});