function showLogin() {

    const login = document.getElementById("loginSection");
    const signup = document.getElementById("signupSection");

    if (!login || !signup) return;

    login.hidden = false;
    signup.hidden = true;

    login.scrollIntoView({
        behavior: "smooth"
    });

}

function showSignup() {

    const login = document.getElementById("loginSection");
    const signup = document.getElementById("signupSection");

    if (!login || !signup) return;

    signup.hidden = false;
    login.hidden = true;

    signup.scrollIntoView({
        behavior: "smooth"
    });

}

function showMessage(id, message, success = false) {

    const element = document.getElementById(id);

    if (!element) return;

    element.textContent = message;

    element.className = success
        ? "message success-message"
        : "message error-message";

    element.hidden = false;

}

document.addEventListener("DOMContentLoaded", function () {

    const params = new URLSearchParams(
        window.location.search
    );

    const loginStatus = params.get("login");
    const signupStatus = params.get("signup");

    const loginMessages = {

        empty: "Please complete all required fields.",

        invalid: "Please enter a valid email address.",

        incorrect: "Incorrect email or password.",

        error: "Unable to log in. Please try again."

    };

    const signupMessages = {

        empty: "Please complete all required fields.",

        invalid: "Please enter valid account information.",

        weak: "Password must contain 8 to 72 bytes.",

        exists: "An account with this email already exists.",

        error: "Unable to create your account. Please try again."

    };

    if (signupStatus === "success") {

        showLogin();

        showMessage(
            "loginMessage",
            "Account created successfully. You may now log in.",
            true
        );

    } else if (signupStatus && signupMessages[signupStatus]) {

        showSignup();

        showMessage(
            "signupMessage",
            signupMessages[signupStatus]
        );

    } else if (loginStatus && loginMessages[loginStatus]) {

        showLogin();

        showMessage(
            "loginMessage",
            loginMessages[loginStatus]
        );

    } else if (window.location.hash === "#loginSection") {

        showLogin();

    } else if (window.location.hash === "#signupSection") {

        showSignup();

    }

});