
// LOGIN POPUP

let login=document.getElementById("loginBox");

document.getElementById("openLogin").onclick=function(){
login.style.display="flex";
}

document.getElementById("closeLogin").onclick=function(){
login.style.display="none";
}



window.onclick=function(e){
if(e.target==login){
login.style.display="none";
}
}



// CART

let cart = JSON.parse(localStorage.getItem("cart")) || [];

function saveCart(){
localStorage.setItem(
"cart",
JSON.stringify(cart)
);
}

function toggleCart(){
document
.getElementById("cartSidebar")
.classList.toggle("active");
}

function addToCart(nama,harga){

let item=cart.find(i=>i.nama===nama);

if(item){
item.qty++;
}else{
cart.push({
nama:nama,
harga:harga,
qty:1
});
}

saveCart();
renderCart();

}

function plus(i){
cart[i].qty++;
saveCart();
renderCart();
}

function minus(i){

if(cart[i].qty>1){
cart[i].qty--;
}else{
cart.splice(i,1);
}

saveCart();
renderCart();
}

function removeItem(i){
cart.splice(i,1);
saveCart();
renderCart();
}

function renderCart(){

let html="";
let total=0;
let count=0;

cart.forEach((item,i)=>{

total += item.harga * item.qty;
count += item.qty;

html += `
<div class="cart-item">

<div>
<b>${item.nama}</b><br>
Rp ${item.harga.toLocaleString()}
</div>

<div class="qty">
<button onclick="minus(${i})">-</button>
${item.qty}
<button onclick="plus(${i})">+</button>
<br>
<button onclick="removeItem(${i})">
Hapus
</button>
</div>

</div>
`;

});

document.getElementById("cartItems").innerHTML=html;
document.getElementById("cartTotal").innerText=
total.toLocaleString();

document.getElementById("cartCount").innerText=count;

}

renderCart();




// SCROLL ANIMATION

window.addEventListener("scroll",function(){

let cards=document.querySelectorAll(".card");

cards.forEach((card)=>{

let pos=card.getBoundingClientRect().top;

if(pos<window.innerHeight-100){

card.style.opacity="1";
card.style.transform="translateY(0)";
}

});

});




// Initial card hidden

document.querySelectorAll(".card").forEach(function(card){

card.style.opacity="0";
card.style.transform="translateY(100px)";
card.style.transition="1s";

});
// ==========================
// LOGIN MODAL CONTROL


// ==========================
// SCROLL ANIMATION
// ==========================
function revealOnScroll(){
  let reveals = document.querySelectorAll(".hero, .about, .products");

  reveals.forEach(el => {
    let windowHeight = window.innerHeight;
    let elementTop = el.getBoundingClientRect().top;

    if(elementTop < windowHeight - 100){
      el.classList.add("active");
    }
  });
}

window.addEventListener("scroll", revealOnScroll);

// ==========================
// CART SYSTEM SIMPLE
// ==========================
// let count = 0;
// function addCart(){
//   count++;
//   document.getElementById("cartCount").innerText = count;

//   // animasi cart
//   let cart = document.querySelector(".cart");
//   cart.classList.add("shake");

//   setTimeout(()=>{
//     cart.classList.remove("shake");
//   },400);
// }

// ==========================
// CART SHAKE EFFECT
// ==========================
const style = document.createElement('style');
style.innerHTML = `
@keyframes shake{
0%{transform:rotate(0);}
25%{transform:rotate(10deg);}
50%{transform:rotate(-10deg);}
75%{transform:rotate(10deg);}
100%{transform:rotate(0);}
}
.shake{
animation:shake .4s;
}
`;
document.head.appendChild(style);

// ==========================
// LOADER HILANG HALUS
// ==========================
window.addEventListener("load", () => {
  document.querySelector(".loader").style.display = "none";
});

// =====================================
// LOGIN FUNCTION TAMBAHAN (TANPA UBAH LOGIC LAMA)
// =====================================

// ambil elemen login
const loginBtn = document.querySelector(".login-form button");
const usernameInput = document.querySelector('.login-form input[type="text"]');
const passwordInput = document.querySelector('.login-form input[type="password"]');

// jika sebelumnya pernah login
if(localStorage.getItem("userLogin")=="true"){
document.getElementById("openLogin").innerHTML="Logout";
}

// klik tombol login
loginBtn.addEventListener("click",function(){

let user = usernameInput.value.trim();
let pass = passwordInput.value.trim();

if(user==="" || pass===""){
alert("Username dan Password wajib diisi");
return;
}

// Demo akun login
// bisa diganti sesuai keinginan
if(
(user==="admin" && pass==="12345") ||
(user==="user" && pass==="12345")
){

alert("Login Berhasil");

// simpan status login
localStorage.setItem("userLogin","true");
localStorage.setItem("username",user);

// ganti tombol login jadi logout
document.getElementById("openLogin").innerHTML="Logout";

// tutup popup
login.style.display="none";

// reset input
usernameInput.value="";
passwordInput.value="";

}else{
alert("Username / Password salah");
}

});


// =====================================
// LOGOUT SAAT MENU LOGIN DIKLIK
// =====================================

document.getElementById("openLogin").addEventListener("click",function(e){

if(localStorage.getItem("userLogin")=="true"){

e.preventDefault();

if(confirm("Yakin ingin logout?")){
localStorage.removeItem("userLogin");
localStorage.removeItem("username");

this.innerHTML="Login";
}

}

});


// =====================================
// ENTER KEY UNTUK LOGIN
// =====================================

passwordInput.addEventListener("keypress",function(e){
if(e.key==="Enter"){
loginBtn.click();
}
});


// =====================================
// CHECKOUT HARUS LOGIN DULU
// =====================================

document.querySelector(".checkout").addEventListener("click",function(){

if(localStorage.getItem("userLogin")!="true"){
alert("Silakan login terlebih dahulu");
login.style.display="flex";
return;
}

if(cart.length===0){
alert("Keranjang masih kosong");
return;
}

alert("Checkout berhasil!");
cart=[];
saveCart();
renderCart();

});


// =====================================
// FORGOT PASSWORD DEMO
// =====================================

document.querySelector(".login-form a").addEventListener("click",function(e){
e.preventDefault();

alert("Demo akun:\nUsername: admin\nPassword:12345");
});