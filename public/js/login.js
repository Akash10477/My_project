    document.getElementById("loginForm").addEventListener("submit", function (event){
        let email;
        let password;
        email = document.getElementById("email").value;
        password = document.getElementById("password").value;

        if(email.trim() == "") {
  document.getElementById("emailError").innerHTML = "Email is required.";
event.preventDefault();
  }
else {

   document.getElementById("emailError").innerHTML = "";
 }
  if(password.trim() == "") {
  document.getElementById("passwordError").innerHTML = "Password is required.";
event.preventDefault();
}
    else {

 document.getElementById("passwordError").innerHTML = "";
 }
    }

    );