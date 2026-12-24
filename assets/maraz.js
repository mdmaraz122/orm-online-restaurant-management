// Category ও product page-এর common function

function showNotification(message, type) {
    var box = document.getElementById("notification-box");

    // textContent ব্যবহার করলে message-এর ভিতরের HTML চলবে না
    box.textContent = message;

    if (type === "success") {
        box.style.backgroundColor = "#10B981";
    } else {
        box.style.backgroundColor = "#E54646";
    }

    // শব্দ না বাজলেও page যেন error না দেয়
    var sound = document.getElementById("audio").play();
    if (sound) {
        sound.catch(function () {});
    }

    box.style.display = "block";
    setTimeout(function () {
        box.style.display = "none";
    }, 3000);
}

// errors = { name: "message" } হলে id="name-error" span-এ message দেখায়, বাকিগুলো খালি করে
function showErrors(errors) {
    document.querySelectorAll(".error-msg").forEach(function (span) {
        var field = span.id.replace("-error", "");
        span.textContent = errors[field] || "";
    });
    return Object.keys(errors).length === 0;
}

// AJAX: data Controller-এ পাঠায়, JSON উত্তর নেয়। সফল হলে onSuccess() চলে।
function sendForm(url, formData, onSuccess) {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", url, true);

    xhr.onload = function () {
        var result;
        try {
            result = JSON.parse(xhr.responseText);
        } catch (error) {
            // JSON না এলে সাধারণত login শেষ, অথবা server-এ সমস্যা
            showNotification("Request failed. Log in again and retry.", "danger");
            return;
        }

        showErrors(result.errors || {});
        if (result.success) {
            showNotification(result.message, "success");
            setTimeout(onSuccess, 1000);
        } else {
            showNotification(result.message, "danger");
        }
    };

    xhr.onerror = function () {
        showNotification("Could not reach the server.", "danger");
    };

    xhr.send(formData);
}

// তালিকায় প্রথমে 10টা row, প্রতি click-এ আরও 10টা
var visibleRows = 0;

function loadMoreRows() {
    visibleRows += 10;
    var rows = document.querySelectorAll("#table-body tr");
    rows.forEach(function (row, index) {
        row.style.display = index < visibleRows ? "" : "none";
    });
    document.getElementById("load-more").style.display = rows.length > visibleRows ? "" : "none";
}

if (document.getElementById("load-more")) {
    loadMoreRows();
}
