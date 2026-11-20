
// THEATER PRODUCTION SYSTEM
// JavaScript Functionality

// 1. Show Login Form
function showLogin() {
    const loginSection = document.getElementById("loginSection");
    const signupSection = document.getElementById("signupSection");

    signupSection.hidden = true;
    loginSection.hidden = false;

    loginSection.scrollIntoView({ behavior: "smooth" });
}

// 2. Show Sign Up Form
function showSignup() {
    const signupSection = document.getElementById("signupSection");
    const loginSection = document.getElementById("loginSection");

    loginSection.hidden = true;
    signupSection.hidden = false;

    signupSection.scrollIntoView({ behavior: "smooth" });
}

// 3. Show Add Production Form
function showProductionForm() {
    const form = document.getElementById("productionForm");

    form.hidden = false;
    form.scrollIntoView({ behavior: "smooth" });
}

// 4. Load Saved Productions
let productions = [];

try {
    productions = JSON.parse(
        localStorage.getItem("productions")
    ) || [];

    if (!Array.isArray(productions)) {
        productions = [];
    }
} catch (error) {
    productions = [];
}

// 5. Display Productions
function displayProductions() {
    const productionList = document.getElementById("productionList");

    productionList.innerHTML = "";

    productions.forEach((production, index) => {
        const card = document.createElement("div");
        card.className = "production-card";

        const title = document.createElement("h3");
        title.textContent = production.name;

        const description = document.createElement("p");
        description.textContent = production.description;

        const deleteButton = document.createElement("button");
        deleteButton.textContent = "Delete";

        deleteButton.addEventListener("click", function () {
            deleteProduction(index);
        });

const editButton = document.createElement("button");
editButton.textContent = "Edit";
editButton.style.marginRight = "10px";

editButton.addEventListener("click", function () {
    const newName = prompt(
        "Edit production name:",
        production.name
    );

    if (newName === null) return;

    const newDescription = prompt(
        "Edit description:",
        production.description
    );

    if (newDescription === null) return;

    if (!newName.trim() || !newDescription.trim()) {
        alert("Fields cannot be empty.");
        return;
    }

    productions[index].name = newName.trim();
    productions[index].description = newDescription.trim();

    localStorage.setItem(
        "productions",
        JSON.stringify(productions)
    );

    displayProductions();
});

        card.appendChild(title);
        card.appendChild(description);
        card.appendChild(editButton);
        card.appendChild(deleteButton);

        productionList.appendChild(card);
    });
}

// 6. Save New Production
document.getElementById("addProductionForm")
    .addEventListener("submit", function (event) {

        event.preventDefault();

        const name = document.getElementById("productionName").value.trim();

        const description = document.getElementById(
            "productionDescription"
        ).value.trim();

        if (!name || !description) {
            alert("Please complete all fields.");
            return;
        }

        const newProduction = {
            name: name,
            description: description
        };

        productions.push(newProduction);

        localStorage.setItem(
            "productions",
            JSON.stringify(productions)
        );

        displayProductions();

        document.getElementById("addProductionForm").reset();

        document.getElementById("productionForm").hidden = true;

        alert("Production added successfully!");
    });

// 7. Delete Production
function deleteProduction(index) {
    const confirmation = confirm(
        "Are you sure you want to delete this production?"
    );

    if (confirmation) {
        productions.splice(index, 1);

        localStorage.setItem(
            "productions",
            JSON.stringify(productions)
        );

        displayProductions();
    }
}

// 8. Login Form Demo
document.getElementById("loginForm")
    .addEventListener("submit", function (event) {

        event.preventDefault();

        alert(
            "Login form works! MySQL authentication will be added later."
        );
    });

// 9. Sign Up Form Demo
document.getElementById("signupForm")
    .addEventListener("submit", function (event) {

        event.preventDefault();

        alert(
            "Sign Up form works! Account creation will be connected to MySQL later."
        );
    });

// 10. Display Existing Productions
displayProductions();
