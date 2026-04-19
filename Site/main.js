const darkmodebutton = document.querySelector(".ChangementDeMode");
const fond = document.getElementById("Fond")
let root = document.documentElement;
let toggle = 1

darkmodebutton.addEventListener('click', function () {
    if (toggle === 1) {
        root.style.setProperty('--background-color', "black");
        root.style.setProperty('--text-color', "white");
        root.style.setProperty('--background-image', 'url("sombre.png")');
                console.log('allo');

    } else {
        root.style.setProperty('--background-color', "white");
        root.style.setProperty('--text-color', "black");
        root.style.setProperty('--background-image', 'url("Fond-du-site.png")')
    }

    toggle = -toggle;
});

const menu = document.querySelector(".menu");
const menuItems = document.querySelectorAll(".menuItem");
const hamburger= document.querySelector(".hamburger");
const closeIcon= document.querySelector(".closeIcon");
const menuIcon = document.querySelector(".menuIcon");

function toggleMenu() {
    console.log(menuItems);
  if (menu.classList.contains("showMenu")) {
    menu.classList.remove("showMenu");
    closeIcon.style.display = "none";
    menuIcon.style.display = "block";
  } else {
    menu.classList.add("showMenu");
    closeIcon.style.display = "block";
    menuIcon.style.display = "none";
  }
}

hamburger.addEventListener("click", toggleMenu);

menuItems.forEach( 

  function(menuItem) { 

    menuItem.addEventListener("click", toggleMenu);

  }

)




let prenomSauvegarde = localStorage.getItem("prenom");

if (prenomSauvegarde !== null) {
    document.getElementById("titre").textContent =
    "Bienvenue," + prenomSauvegarde + "!";
}

function sauvegarder() {
    let prenom = document.getElementById("inputPrenom").value;

    if (prenom.trim() === "") {
        alert("Entrez un prénom!");
        return;
    }
    localStorage.setItem("prenom", prenom);
    document.getElementById("titre").textContent = "Bienvenue, " + prenom + "!"
    document.getElementById("inputPrenom").value ="";
}

console.log("allo")