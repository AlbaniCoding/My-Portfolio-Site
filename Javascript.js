function hasSymbol(text){
    const regex = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?~`]/;
    return regex.test(text);
}

function hasNumber(text){
    const regex = /\d/;
    return regex.test(text);
}
function hasUpper(text){
    const regex = /[A-Z]/;
    return regex.test(text);
}

function hasLower(text){
    const regex = /[a-z]/;
    return regex.test(text);
}

function validPassword(text){
    if(!hasSymbol(text)){
        return false;
    }
    if(!hasNumber(text)){
        return false;
    }
    if(!hasUpper(text)){
        return false;
    }
    if(!hasLower(text)){
        return false;
    }
    return true;
}

function validEmail(text){
    if(text.endsWith("@gmail.com")){
        return true;
    }
    if(text.endsWith("@outlook.com")){
        return true;
    }
    if(text.endsWith("@yahoo.com")){
        return true;
    }
    if(text.endsWith("@icloud.com")){
        return true;
    }
    return false;
}

function validUsername(text){
    const regex = /[!@#$%^&*()+\-=\[\]{};':"\\|,.<>\/?~`]/;
    return !regex.test(text);
}

const currentUser = document.getElementById('currentUser');
const user = localStorage.getItem('user');

if(user){
    currentUser.innerText = "User: " + user;
}
else{
    currentUser.innerText = "User: None";
}


const form = document.getElementById('registerForm');
const email = document.getElementById('email');
const username = document.getElementById('username');
const password = document.getElementById('password');
const confirmPassword = document.getElementById('confirmPassword');
const usernameError = document.getElementById('UsernameError');
const emailError = document.getElementById('EmailError');
const passwordError = document.getElementById('PasswordError');
const wrongPassword = document.getElementById('WrongPassword');

form.addEventListener('submit', function(e) {
    if(!validUsername(username.value)){
        e.preventDefault();
        usernameError.style.opacity = 1;
    }
    else if(!validEmail(email.value)){
        e.preventDefault();
        emailError.style.opacity = 1;
    }
    else if(!validPassword(password.value)){
        e.preventDefault();
        passwordError.style.opacity = 1;
    }
    else if (password.value !== confirmPassword.value) {
        e.preventDefault();
        wrongPassword.style.opacity = 1;
    } 
    else {
        localStorage.setItem("user",username.value);
    }
});