function validateLogin() {
    let user = document.getElementById("username").value;
    let pass = document.getElementById("password").value;
    if (user === "" || pass === "") {
        alert("Both fields are required!");
        return false;
    }
    return true;
}