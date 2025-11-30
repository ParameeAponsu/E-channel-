  /* IT22050212 L.M. Karunaweera */
  
  function done(){
    document.getElementsByClassName("container")[0].innerHTML="Successfully updated"
    return false;
  }
  function validate(){
    var mail =document.getElementById("text").ariaValueMax;
    var regx = /^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$/

    if(regx.text(mail)){
        alert("correct email address")
        return true;
    }
    else{
        alert("Wrong Email")
        return false,
    }
}