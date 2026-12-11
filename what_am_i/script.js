const title = document.getElementById("title");
const roleBtns = document.querySelectorAll(".role-btn");
const roles = ["Customer", "Delivery Man", "Admin"];
let role = "Customer";

for (let i = 0; i < roleBtns.length; i++) {
 roleBtns[i].addEventListener("click", function () {
 setRole(i);
 });
}

function setRole(index) {
 role = roles[index];
 for (let i = 0; i < roleBtns.length; i++) {
 roleBtns[i].classList.remove("active");
 }
 roleBtns[index].classList.add("active");
 title.textContent = role + " Sign Up";
}