const wrapper = document.querySelector('.wrapper');
const wrapper2 = document.querySelector('.wrapper2');
const loginLink = document.querySelector('.login-link');
const btnPopup = document.querySelector('.btnLogin-popup');
const btnRPopup = document.querySelector('.btnRegister-popup');
const iconClose = document.querySelector('.icon-close');
const iconClose2 = document.querySelector('.icon-close2');

btnPopup.addEventListener('click',()=>{wrapper.classList.add('active-popup');});
btnRPopup.addEventListener('click',()=>{wrapper2.classList.add('active-popuper');});
iconClose.addEventListener('click',()=>{wrapper.classList.remove('active-popup');});
iconClose2.addEventListener('click',()=>{wrapper2.classList.remove('active-popuper');});

function toggle() {
    var content = document.getElementById("content");
    if (content.style.display === "none") {
      content.style.display = "block";
    } else {
      content.style.display = "none";
    }
  }