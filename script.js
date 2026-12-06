
// Show Login Section

function showLogin() {

    document.getElementById("loginSection").hidden = false;

    document.getElementById("signupSection").hidden = true;

    document.getElementById("loginSection").scrollIntoView({
        behavior: "smooth"
    });

}


// Show Signup Section

function showSignup() {

    document.getElementById("signupSection").hidden = false;

    document.getElementById("loginSection").hidden = true;

    document.getElementById("signupSection").scrollIntoView({
        behavior: "smooth"
    });

}


// Show Production Form

function showProductionForm() {

    const form = document.getElementById("productionForm");

    form.hidden = !form.hidden;

}


// Display Signup Messages

document.addEventListener("DOMContentLoaded", function() {

    const params = new URLSearchParams(window.location.search);

    const status = params.get("signup");

    const message = document.getElementById("signupMessage");

    if (!status || !message) {
        return;
    }

    document.getElementById("signupSection").hidden = false;

    const messages = {

        success: "Account created successfully!",

        exists: "This email is already registered.",

        invalid: "Please enter a valid email address.",

        empty: "Please fill in all fields.",

        error: "Something went wrong. Please try again."

    };

    message.textContent = messages[status] || "";

});
