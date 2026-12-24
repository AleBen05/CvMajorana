var logo = document.getElementById('logoNavBar');
var home = document.getElementById('home');

if (logo) {
    logo.onclick = function(){
        window.location.href = "https://www.ettoremajorana.edu.it/";
    }
}

if (home) {
    home.onclick = function(){
        var path = window.location.pathname;
        if (path.indexOf('/php/aggiorna/') !== -1) {
            window.location.href = '../../index.html';
        } else if (path.indexOf('/php/') !== -1) {
            window.location.href = '../index.html';
        } else {
            window.location.href = './index.html';
        }
    }
}