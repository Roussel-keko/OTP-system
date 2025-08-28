// menu toggle 
let toggleE1 = document.querySelector(".toggle");
let navE1 = document.querySelector(".navigation");
let mainE1 = document.querySelector(".Main");

toggleE1.addEventListener("click", () =>{
    navE1.classList.toggle("active");
    mainE1.classList.toggle("active");
});