function validateRegister() {
  let name = document.getElementById("name").value.trim();
  let email = document.getElementById("email").value.trim().toLowerCase();
  let phone = document.getElementById("phone").value.trim();
  let role = document.getElementById("role").value;
  let password = document.getElementById("password").value;
  let confirm = document.getElementById("confirm").value;
  let terms = document.getElementById("terms").checked;
  let banner = document.getElementById("error-message");
  let success = document.getElementById("success-message");

  let errorIds = ["name", "email", "phone", "role", "gender", "password", "confirm", "terms"];

  for (let i = 0; i < errorIds.length; i++) {
    document.getElementById(errorIds[i] + "-error").innerHTML = "";
  }

  document.getElementById("email-error").style.color = "red";

  banner.style.display = "none";
  success.style.display = "none";

  let genders = document.getElementsByName("gender");
  let gender = "";

  for (let i = 0; i < genders.length; i++) {
    if (genders[i].checked) {
      gender = genders[i].value;
    }
  }

  let valid = true;

  if (name.length < 3) {
    document.getElementById("name-error").innerHTML = "Enter your full name (at least 3 letters).";
    valid = false;
  }
  else if (!/^[A-Za-z ]+$/.test(name)) {
    document.getElementById("name-error").innerHTML = "Name can only contain letters and spaces.";
    valid = false;
  }
  else if (name.length > 100) {
    document.getElementById("name-error").innerHTML = "Name cannot exceed 100 characters.";
    valid = false;
  }

  if (email == "") {
    document.getElementById("email-error").innerHTML = "Enter your email.";
    valid = false;
  }
  else if (!email.includes("@") || !email.includes(".") || email.length > 150) {
    document.getElementById("email-error").innerHTML = "Enter a valid email.";
    valid = false;
  }

  if (!/^[0-9]{11}$/.test(phone)) {
    document.getElementById("phone-error").innerHTML = "Phone must be exactly 11 digits.";
    valid = false;
  }

  if (role == "") {
    document.getElementById("role-error").innerHTML = "Select a role.";
    valid = false;
  }

  if (gender == "") {
    document.getElementById("gender-error").innerHTML = "Select a gender.";
    valid = false;
  }

  if (password.length < 8 || password.length > 72) {
    document.getElementById("password-error").innerHTML = "Password needs 8 to 72 characters.";
    valid = false;
  }
  else if (!/[0-9]/.test(password)) {
    document.getElementById("password-error").innerHTML = "Password needs at least one number.";
    valid = false;
  }

  if (confirm != password) {
    document.getElementById("confirm-error").innerHTML = "Passwords do not match.";
    valid = false;
  }

  if (!terms) {
    document.getElementById("terms-error").innerHTML = "You must accept the terms.";
    valid = false;
  }

  if (!valid) {
    return false;
  }

  return true;
}


// AJAX Email Availability Check

function checkEmail() {

  let email = document.getElementById("email").value.trim().toLowerCase();
  let emailError = document.getElementById("email-error");

  if (email == "") {
    emailError.innerHTML = "";
    return;
  }

  let xhttp = new XMLHttpRequest();

  xhttp.onreadystatechange = function () {

    if (this.readyState == 4 && this.status == 200) {

      if (document.getElementById("email").value.trim().toLowerCase() != email) {
        return;
      }

      let response = JSON.parse(this.responseText);

      emailError.textContent = response.message;

      if (response.available == true) {
        emailError.style.color = "green";
      }
      else {
        emailError.style.color = "red";
      }
    }
  };

  xhttp.open("POST", "../Controller/check_email.php", true);

  xhttp.setRequestHeader(
    "Content-Type",
    "application/x-www-form-urlencoded"
  );

  xhttp.send("email=" + encodeURIComponent(email));
}