const password = document.getElementById("password");
const confirmPass = document.getElementById("confirm");
const message = document.getElementById("message");

confirmPass.addEventListener("keyup", () => {
    if (password.value !== confirmPass.value) {
        message.textContent = "Passwords do not match!";
    } else {
        message.textContent = "";
    }
});
