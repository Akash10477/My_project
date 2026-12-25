document.getElementById("registerForm").addEventListener("submit", function(event) {
   let name = document.getElementById("name").value;
let email = document.getElementById("email").value;
  let phone = document.getElementById("phone").value;
 let password = document.getElementById("password").value;

 if(name.trim() == "") {
  document.getElementById("nameError").innerHTML = "Name is required.";
event.preventDefault();
  }
else {
   document.getElementById("nameError").innerHTML = "";
 }

 
if(email.trim() == "") {
  document.getElementById("emailError").innerHTML = "Email is required.";
event.preventDefault();
  }
else {
   document.getElementById("emailError").innerHTML = "";
 }

 if(phone.trim() == "") {
 document.getElementById("phoneError").innerHTML = "Phone is required.";
event.preventDefault();
}
 else {

 document.getElementById("phoneError").innerHTML = "";

    }
if(password.trim() == "") {
  document.getElementById("passwordError").innerHTML = "Password is required.";
event.preventDefault();
}
    else {
 document.getElementById("passwordError").innerHTML = "";
 }

if(phone.length != 11) {
document.getElementById("phoneError").innerHTML = "Phone must be 11 digits.";
event.preventDefault();

    }
});
