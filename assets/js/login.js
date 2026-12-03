
const passwordInput = document.getElementById("password");
const toggleButton = document.getElementById("togglePw");
const toggleIcon = document.getElementById("toggleIcon");

toggleButton.addEventListener("click", function () {

    // Check whether the password is currently hidden
    const isPasswordHidden = passwordInput.type === "password";

    // Toggle the input type
    passwordInput.type = isPasswordHidden ? "text" : "password";

    // Change the eye icon
    toggleIcon.classList.toggle("fa-eye", !isPasswordHidden);
    toggleIcon.classList.toggle("fa-eye-slash", isPasswordHidden);

    // Update accessibility information
    toggleButton.setAttribute(
        "aria-label",
        isPasswordHidden ? "Hide password" : "Show password"
    );

    toggleButton.setAttribute("aria-pressed", String(isPasswordHidden));

});
