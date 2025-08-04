var logo = document.getElementById('logoNavBar');
var solution = document.getElementById('5@Solution');
var home = document.getElementById('home');

if (logo) {
    logo.onclick = function(){
        window.location.href = "https://www.ettoremajorana.edu.it/";
    }
}

if (solution) {
    solution.onclick = function(){
        window.location.href = "https://quintaasolutions.altervista.org/";
    }
}

if (home) {
    home.onclick = function(){
        window.location.href = "https://cvmajorana.altervista.org/index.html";
    }
}