/* IT22266682 P.S. Aponsu */
function thankyou() {
    document.getElementsByClassName("reservation-box")[0].innerHTML = "Thank you for your reservation.Please check your e-mail for appointment details.";
    return false;
}

function validate() {
        var mail = document.getElementById("text").ariaValueMax;

        var regx = /^([a-zA-Z0-9\._]+)@([a-zA-Z0-9])+.([a-z]+)(.[a-z]+)?$/

        if(regx.text(mail)){
            alert("Valid E-mail")
            return true;
        }

        else{
            alert("Sorry! Invalid E-mail")
            return false;
        }
    }

    