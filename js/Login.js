/* IT22063014 N.M. Aqeel */
function validated() {
    var email = document.forms['form']['Email'];
    var password = document.forms['form']['password'];

    var error = document.getElementById('error');
    var error1 = document.getElementById('error1');

    if (email.value.trim() === '') { // Check if the email field is empty or contains only whitespace
        email.style.border = "1px solid red";
        error.style.display = "block";
        email.focus();
        return false;
    }

    if (password.value.length < 8) {
        password.style.border = "1px solid red";
        error1.style.display = "block";
        password.focus();
        return false;
    }

    return true;
}

