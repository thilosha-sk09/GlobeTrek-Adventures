document.addEventListener("DOMContentLoaded", function () {

    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirm_password");
    const registerForm = document.getElementById("registerForm");

    if (registerForm && password && confirmPassword) {

        registerForm.addEventListener("submit", function (event) {

            if (password.value !== confirmPassword.value) {
                event.preventDefault();

                alert("Please make sure both passwords are the same before registering.");

            }

        });

    }

});



