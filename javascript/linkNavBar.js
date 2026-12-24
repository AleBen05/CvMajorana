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
        var inPhpSubdir = window.location.pathname.indexOf('/php/') !== -1;
        window.location.href = inPhpSubdir ? '../index.html' : './index.html';
    }
}