
const passwordToggles = document.querySelectorAll(".password-toggle");

passwordToggles.forEach(button => {
    button.addEventListener("click", function() {

        const targetId = this.dataset.target;
        const passwordInput = document.getElementById(targetId);

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            this.textContent = "Hide";
        } else {
            passwordInput.type = "password";
            this.textContent = "Show";
        }
    });
});

const registerForm = document.getElementById("registerForm");

if (registerForm) {
    registerForm.addEventListener("submit", function(event) {

        const password = document.getElementById("password").value;
        const confirmPassword = document.getElementById("confirm_password").value;

        if (password !== confirmPassword) {
            event.preventDefault();
            alert("Passwords do not match.");
        }
    });
}

// Doctor registration fields
const roleSelect = document.getElementById("role");
const doctorFields = document.getElementById("doctorFields");

if (roleSelect && doctorFields) {

    const specialization = document.getElementById("specialization");
    const qualification = document.getElementById("qualification");
    const experience = document.getElementById("experience");

    function updateDoctorFields() {

        if (roleSelect.value === "doctor") {

            doctorFields.style.display = "grid";

            specialization.required = true;
            qualification.required = true;
            experience.required = true;

        } else {

            doctorFields.style.display = "none";

            specialization.required = false;
            qualification.required = false;
            experience.required = false;
        }
    }

    roleSelect.addEventListener("change", updateDoctorFields);

    // Also handles the form when it reloads after an error
    updateDoctorFields();
}

