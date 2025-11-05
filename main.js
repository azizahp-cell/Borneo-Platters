/*=============== SHOW MENU ===============*/
const navMenu = document.getElementById('nav-menu');
const navToggle = document.getElementById('nav-toggle');

if (navMenu && navToggle) {
  navToggle.addEventListener('click', () => {
    navMenu.classList.toggle('show-menu');  // tampilkan/sembunyikan menu
    navToggle.classList.toggle('rotate');   // putar ikon toggle
  });
}

/*=============== REMOVE MENU MOBILE ===============*/
const navLink = document.querySelectorAll('.nav__link')

const linkAction = () =>{
    const navMenu = document.getElementById('nav-menu')
    // When we click on each nav__link, we remove the show-menu class
    navMenu.classList.remove('show-menu')
}
navLink.forEach(n => n.addEventListener('click', linkAction))

/*=============== ADD SHADOW HEADER ===============*/
const shadowHeader = () => {
    const header = document.getElementById('header');
    if(window.scrollY >= 50){
        header.classList.add('shadow-header');
    } else {
        header.classList.remove('shadow-header');
    }
}
window.addEventListener('scroll', shadowHeader);
