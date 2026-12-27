function showGreeting() {

  let now = new Date();
  let hour = now.getHours();
  let greeting = "";

  if (hour < 12) {
    greeting = "Good Morning!";
  }
  else if (hour < 18) {
    greeting = "Good Afternoon!";
  }
  else {
    greeting = "Good Evening!";
  }

  document.getElementById("greeting").textContent = greeting;

  document.getElementById("today").textContent =
    now.toDateString();
}


function showCards(stats) {

  let cards = document.getElementById("cards");

  cards.innerHTML = "";

  let cardData = [
    { title: "Total Accounts", value: stats.total },
    { title: "Managers", value: stats.managers },
    { title: "Cashiers", value: stats.cashiers },
    { title: "Head Chefs", value: stats.chefs }
  ];

  for (let i = 0; i < cardData.length; i++) {

    let card = document.createElement("div");
    card.className = "card";

    let title = document.createElement("h3");
    title.textContent = cardData[i].title;

    let value = document.createElement("p");
    value.textContent = cardData[i].value;

    card.appendChild(title);
    card.appendChild(value);

    cards.appendChild(card);
  }
}


function showStaff(admins) {

  let body = document.getElementById("staff-body");
  let message = document.getElementById("search-message");

  // Get current logged-in user's information

  let table = document.getElementById("staff-table");
  let currentRole = table.dataset.role;
  let currentId = table.dataset.currentId;

  body.innerHTML = "";

  if (admins.length == 0) {

    message.textContent = "No matching staff found.";

    return;
  }

  message.textContent = admins.length + " account(s) found.";

  for (let i = 0; i < admins.length; i++) {

    let row = document.createElement("tr");

    let id = document.createElement("td");
    id.textContent = admins[i].id;

    let name = document.createElement("td");
    name.textContent = admins[i].name;

    let email = document.createElement("td");
    email.textContent = admins[i].email;

    let phone = document.createElement("td");
    phone.textContent = admins[i].phone;

    let role = document.createElement("td");
    role.textContent = admins[i].role;

    row.appendChild(id);
    row.appendChild(name);
    row.appendChild(email);
    row.appendChild(phone);
    row.appendChild(role);


    // CRUD Actions

    if (currentRole == "Manager") {

      let actions = document.createElement("td");

      if (admins[i].id == currentId) {

        actions.textContent = "Current Account";

      }
      else {

        // Edit button

        let edit = document.createElement("a");

        edit.textContent = "Edit";
        edit.href = "edit_staff.php?id=" + admins[i].id;
        edit.className = "edit-btn";


        // Delete button

        let remove = document.createElement("button");

        remove.textContent = "Delete";
        remove.type = "button";
        remove.className = "delete-btn";

        remove.onclick = function () {

          deleteStaff(admins[i].id);

        };

        actions.appendChild(edit);
        actions.appendChild(remove);
      }

      row.appendChild(actions);
    }

    body.appendChild(row);
  }
}


// NEW: Delete staff using AJAX

function deleteStaff(id) {

  if (!confirm("Are you sure you want to delete this staff?")) {

    return;
  }

  let xhttp = new XMLHttpRequest();

  xhttp.onreadystatechange = function () {

    if (this.readyState == 4 && this.status == 200) {

      try {

        let data = JSON.parse(this.responseText);

        alert(data.message);

        if (data.success) {

          loadDashboard();
        }

      } catch (error) {

        console.log(this.responseText);

        alert("Invalid server response.");
      }
    }

    else if (this.readyState == 4) {

      alert("Request failed. Status: " + this.status);
    }
  };

  xhttp.open(
    "POST",
    "../Controller/delete.php",
    true
  );

  xhttp.setRequestHeader(
    "Content-Type",
    "application/x-www-form-urlencoded"
  );

  xhttp.send("id=" + encodeURIComponent(id));
}


// Load dashboard information using AJAX

function loadDashboard() {

  let keyword = document.getElementById("search").value.trim();

  let xhttp = new XMLHttpRequest();

  xhttp.onreadystatechange = function () {

    if (this.readyState == 4 && this.status == 200) {

      if (document.getElementById("search").value.trim() != keyword) {
        return;
      }

      try {

        let data = JSON.parse(this.responseText);

        showCards(data.stats);

        showStaff(data.admins);

      } catch (error) {

        document.getElementById("search-message").textContent =
          "Invalid dashboard response.";

        console.log(error);
      }
    }

    else if (this.readyState == 4) {

      document.getElementById("search-message").textContent =
        "Unable to load dashboard data.";
    }
  };

  xhttp.open(
    "GET",
    "../Controller/dashboardData.php?search=" +
    encodeURIComponent(keyword),
    true
  );

  xhttp.send();
}


// Sidebar toggle

let toggleBtn = document.getElementById("toggle-btn");

let sidebar = document.getElementById("sidebar");

toggleBtn.addEventListener("click", function () {

  if (sidebar.style.display == "none") {

    sidebar.style.display = "";

    toggleBtn.textContent = "Hide Menu";
  }

  else {

    sidebar.style.display = "none";

    toggleBtn.textContent = "Show Menu";
  }
});


showGreeting();

loadDashboard();