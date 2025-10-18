const currentUser = document.getElementById('currentUser');
const user = localStorage.getItem('user');

if(user){
    currentUser.innerText = "User: " + user;
}
else{
    currentUser.innerText = "User: None";
}
