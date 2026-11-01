document.addEventListener("DOMContentLoaded", function () {

    const loginForm = document.querySelector("#loginForm");

    if (loginForm) {

        loginForm.addEventListener("submit", function (event) {

            const email =
                document.getElementById("loginEmail").value;

            const password =
                document.getElementById("loginPassword").value;

            if (email === "" || password === "") {

                event.preventDefault();

                alert("Debe completar todos los campos.");

            }

        });

    }


    const registerForm = document.querySelector("#registerForm");

    if (registerForm) {

        registerForm.addEventListener("submit", function (event) {

            const password =
                document.getElementById("registerPassword").value;

            const confirmPassword =
                document.getElementById("confirmPassword").value;

            if (password !== confirmPassword) {

                event.preventDefault();

                alert("Las contraseñas no coinciden.");

            }

        });

    }

    const recoverForm = document.querySelector("#recoverForm");

    if (recoverForm) {

        recoverForm.addEventListener("submit", function (event) {

            event.preventDefault();

            if (recoverForm.checkValidity()) {

                alert("Se ha enviado el enlace de recuperación.");

                recoverForm.reset();
                recoverForm.classList.remove("was-validated");

            }

        });

    }

    const showPassword = document.getElementById("showPassword");

    if (showPassword) {

        showPassword.addEventListener("change", function () {

            const password =
                document.getElementById("loginPassword");

            if (showPassword.checked) {

                password.type = "text";

            } else {

                password.type = "password";

            }

        });

    }

});