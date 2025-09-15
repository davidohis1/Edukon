// document.addEventListener('DOMContentLoaded', () => {
//     const hamburger = document.querySelector('.hamburger');
//     const sidebarNav = document.querySelector('.sidebar-nav');
//     const side = document.getElementById('sidebar')

//     if (hamburger && sidebarNav) {
//         hamburger.addEventListener('click', () => {
//             hamburger.classList.toggle('active');
//             sidebarNav.classList.toggle('active');
//             side.style.left = '0px';
//         });
//     }
// });

const side = document.getElementById('sidebar');
var open =1;
function toggle1(){
    if(open === 1){
        side.style.left = '0px';
        open = 0;
    }else{
        side.style.left = '-300px';
        open = 1;
    }
}