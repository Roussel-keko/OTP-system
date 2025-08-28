const reglink = document.querySelector(".register-link");
const loglink = document.querySelector(".login-link");
const signup = document.querySelector(".signup");
const login = document.querySelector(".login");

reglink.addEventListener("click", () =>{
    signup.classList.add("active");
    login.classList.remove("active");
});

loglink.addEventListener("click", () =>{
    signup.classList.remove("active");
    login.classList.add("active");
});


function generateRandomNumber(){
    let min = 100000;
    let max = 999999;
    let randomNumber = Math.floor(Math.random() * (max - min +1 )) +min;

    let lastGeneratedNumber = localStorage.getItem('lastGeneratedNumber');

    while (randomNumber === parseInt(lastGeneratedNumber)){
        randomNumber = Math.floor(Math.random() * (max -min +1)) +min;
    }

    localStorage.setItem('lastGeneratedNumber', randomNumber);
    return randomNumber;
}
    const code = document.querySelector(".OTP");
    code.value = generateRandomNumber();
