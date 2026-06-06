document.addEventListener("DOMContentLoaded", function () {
  const loginForm = document.querySelector(".login-form");
  const emailInput = document.getElementById("email");
  const passwordInput = document.getElementById("password");
  const loginButton = document.querySelector(".login-btn");
  loginForm.addEventListener("submit", function (event) {
    event.preventDefault();
    const email = emailInput.value.trim();
    const password = passwordInput.value.trim();

    if (email === "" || password === "") {
      alert("Please enter both your email and password.");
      return;
    }

    if (!validateEmail(email)) {
      alert("Please enter a valid email address.");
      return; 
    }
    loginButton.textContent = "Logging in...";
    loginButton.disabled = true;

    setTimeout(() => {
      loginButton.textContent = "LOGIN";
      loginButton.disabled = false;

      console.log("Login attempt successful for:", email);
      alert(`Welcome, Admin! (Simulated Login)`);
    }, 3000);
  });

  function validateEmail(email) {
    const re =
      /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(String(email).toLowerCase());
  }
});

function showSignup() {
  document.querySelector('.tab-button[data-form="signup"]').click();
}
