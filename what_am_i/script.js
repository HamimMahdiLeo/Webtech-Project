const badge = document.getElementById("badge");
const title = document.getElementById("title");
const subText = document.getElementById("subText");
const roleLabel = document.getElementById("roleLabel");
const roleBtns = document.querySelectorAll(".role-btn");

const roles = ["Customer", "Delivery Man", "Admin"];
const badges = ["JOIN THE CLUB", "ON THE MOVE", "TEAM ACCESS"];
const titles = ["Customer Sign Up", "Delivery Man Sign Up", "Admin Sign Up"];
const subTexts = [
 "Find your colours. Wear your story. Create an account for your next jersey.",
 "Bring the game to their doorstep. Join our delivery team in Dhaka.",
 "Behind every great match-day order is a great team. Join the workspace."
];
const labels = ["I am a ", "I am a ", "I am an "];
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
 title.textContent = titles[index];
 subText.textContent = subTexts[index];
 roleLabel.textContent = labels[index];
}