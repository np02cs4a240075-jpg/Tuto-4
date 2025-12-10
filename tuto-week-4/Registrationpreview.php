<!DOCTYPE html>
<html>
<head>
  <title>Registration Preview</title>
  <style>
    body { font-family: Arial; margin: 30px; }
    input { margin: 5px 0; padding: 8px; width: 300px; }
    .preview { margin-top: 20px; padding: 10px; border: 1px solid #ccc; }
    .error { color: red; }
  </style>
</head>
<body>

<h2>Registration Form</h2>
<form id="regForm">
  <input type="text" id="name" placeholder="Name"><br>
  <input type="email" id="email" placeholder="Email"><br>
  <input type="password" id="password" placeholder="Password"><br>
  <input type="password" id="confirm" placeholder="Confirm Password"><br>
  <button type="button" onclick="preview()">Preview</button>
</form>

<div id="error" class="error"></div>
<div id="preview" class="preview" style="display:none;"></div>

<script>
function passwordStrength(pw) {
  let strong = /(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&]).{8,}/;
  return strong.test(pw) ? "Strong" : "Weak";
}

function preview() {
  let name = document.getElementById("name").value.trim();
  let email = document.getElementById("email").value.trim();
  let pw = document.getElementById("password").value;
  let confirm = document.getElementById("confirm").value;
  let error = document.getElementById("error");
  let preview = document.getElementById("preview");

  error.innerText = "";
  preview.style.display = "none";

  if (!name || !email || !pw || !confirm) {
    error.innerText = "All fields are required.";
    return;
  }

  if (pw !== confirm) {
    error.innerText = "Passwords do not match.";
    return;
  }

  let strength = passwordStrength(pw);

  preview.innerHTML = `
    <strong>Registration Preview:</strong><br>
    Name: ${name}<br>
    Email: ${email}<br>
    Password Strength: ${strength}
  `;
  preview.style.display = "block";
}
</script>

</body>
</html>