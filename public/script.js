//const navbarMenu = document.querySelector(".navbar .links");
const menuBtn = document.querySelector(".menu-btn");
//const hideMenuBtn = navbarMenu.querySelector(".close-btn");
//const showPopupBtn = document.querySelector(".login-btn");
const formPopup = document.querySelector(".form-popup");
//const hidePopupBtn = document.querySelector(".form-popup .close-btn");
const loginSignupLink = document.querySelectorAll(".form-box .bottom-link a");

// show mobile menu
// menuBtn.addEventListener("click", () =>{
//     navbarMenu.classList.toggle("show-menu");
// });

// hide mobile menu
//hideMenuBtn.addEventListener("click", () => menuBtn.click());

// show form popup
window.addEventListener("load", () => {
    document.body.classList.add("show-popup");
});

// hide from popup
//hidePopupBtn.addEventListener("click", () => showPopupBtn.click());

loginSignupLink.forEach(link => {
    link.addEventListener("click", (f) => {
        f.preventDefault();
        formPopup.classList[link.id === "signup-link" ? 'add' : 'remove']("show-signup");
    });
});