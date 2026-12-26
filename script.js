document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("wizardForm");
    if (!form) return;

    const panels = [...document.querySelectorAll(".step-panel")];
    const navItems = [...document.querySelectorAll(".step-item")];
    const progressFill = document.getElementById("progressFill");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");
    const submitBtn = document.getElementById("submitBtn");
    const stepError = document.getElementById("stepError");
    const dobInput = document.getElementById("dob");
    const ageDisplay = document.getElementById("ageDisplay");
    const usnInput = document.getElementById("usn");

    let current = 0;

    const showStep = (idx) => {
        current = idx;
        panels.forEach((p, i) => p.classList.toggle("active", i === idx));
        navItems.forEach((n, i) => {
            n.classList.toggle("active", i === idx);
            n.classList.toggle("done", i < idx);
        });
        progressFill.style.width = `${((idx + 1) / panels.length) * 100}%`;
        prevBtn.disabled = idx === 0;
        nextBtn.style.display = idx === panels.length - 1 ? "none" : "inline-block";
        submitBtn.style.display = idx === panels.length - 1 ? "inline-block" : "none";
        stepError.textContent = "";
    };

    const validateStep = (idx) => {
        stepError.textContent = "";
        if (idx === 0) {
            if (document.getElementById("name").value.trim().length < 2) {
                stepError.textContent = "Please enter the student's full name.";
                return false;
            }
            if (!/^[A-Z0-9]{6,12}$/.test(usnInput.value.trim().toUpperCase())) {
                stepError.textContent = "USN must be 6–12 alphanumeric characters.";
                return false;
            }
            if (!dobInput.value) {
                stepError.textContent = "Please choose your date of birth.";
                return false;
            }
            if (!document.querySelector('input[name="gender"]:checked')) {
                stepError.textContent = "Please select your gender.";
                return false;
            }
        }
        if (idx === 1) {
            const email = document.getElementById("email").value.trim();
            const mobile = document.getElementById("mobile").value.trim();
            const addr = document.getElementById("address").value.trim();
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                stepError.textContent = "Please enter a valid email address.";
                return false;
            }
            if (!/^[0-9]{10}$/.test(mobile)) {
                stepError.textContent = "Please enter a valid 10-digit mobile number.";
                return false;
            }
            if (addr.length < 5) {
                stepError.textContent = "Please enter your permanent address.";
                return false;
            }
        }
        if (idx === 2) {
            if (!document.getElementById("course").value ||
                !document.getElementById("semester").value ||
                !document.getElementById("quota").value) {
                stepError.textContent = "Please select course, semester, and admission quota.";
                return false;
            }
        }
        return true;
    };

    usnInput.addEventListener("input", () => {
        usnInput.value = usnInput.value.toUpperCase();
    });

    dobInput.addEventListener("change", () => {
        if (!dobInput.value) {
            ageDisplay.textContent = "Age: —";
            return;
        }
        const birth = new Date(dobInput.value);
        const today = new Date();
        let age = today.getFullYear() - birth.getFullYear();
        const m = today.getMonth() - birth.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
        ageDisplay.textContent = age >= 0 ? `Age: ${age} yrs` : "Invalid date";
    });

    nextBtn.addEventListener("click", () => {
        if (validateStep(current)) showStep(current + 1);
    });

    prevBtn.addEventListener("click", () => {
        if (current > 0) showStep(current - 1);
    });

    form.addEventListener("submit", (e) => {
        if (!validateStep(current)) e.preventDefault();
    });

    form.addEventListener("reset", () => {
        setTimeout(() => {
            ageDisplay.textContent = "Age: —";
            showStep(0);
        }, 0);
    });

    showStep(0);
});
