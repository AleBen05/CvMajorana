document.addEventListener("DOMContentLoaded", function() {
    var riceviPassword = document.querySelector("#riceviPassword");
    var verificaPassword = document.querySelector("#verificaPassword");
    var email = document.querySelector("#emailScolastica");
    var password = document.querySelector("#password");
    var form = document.querySelector("form");

    riceviPassword.addEventListener("click", function(event) {
      event.preventDefault();
      if(email.value === "test")
      {
        password.removeAttribute("disabled");
        riceviPassword.classList.add("d-none");
        verificaPassword.classList.remove("d-none");
        email.classList.add("is-valid");
        alert("Password = test");

      }
      else
      {
        email.classList.add("was-validated");
      }
    });
  
    verificaPassword.addEventListener("click", function(event) {
      event.preventDefault();
      if (password.value === "test") {
        alert("Password corretta!");
      } else {
        alert("Password errata!");
        password.classList.add("is-invalid");
      }
    });
});