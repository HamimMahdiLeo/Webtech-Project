const badge = document.getElementById("badge");
const title = document.getElementById("title");
const subText = document.getElementById("subText");
const roleBtns = document.querySelectorAll(".role-btn");
const roles = ["Customer", "Delivery Man", "Admin"];
const badges = ["JOIN THE CLUB", "ON THE MOVE", "TEAM ACCESS"];
const subTexts = [
 "Find your colours. Wear your story. Create an account for your next jersey.",
 "Bring the game to their doorstep. Join our delivery team.",
 "With full control comes full responsibility. Keep the store running smoothly."
];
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
 badge.textContent = badges[index];
 title.textContent = role + " Sign Up";
 subText.textContent = subTexts[index];
}
