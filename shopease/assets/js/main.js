const $ = s => document.querySelector(s);
const money = n => "₹" + Number(n).toLocaleString("en-IN");
function getJSON(k, fallback){try{return JSON.parse(localStorage.getItem(k)) ?? fallback}catch(e){return fallback}}
function setJSON(k,v){localStorage.setItem(k,JSON.stringify(v))}
function toast(msg,type="success"){
 const c=$("#toastContainer"); if(!c)return;
 const el=document.createElement("div"); el.className=`toast align-items-center text-bg-${type} border-0`; el.innerHTML=`<div class="d-flex"><div class="toast-body">${msg}</div><button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
 c.appendChild(el); new bootstrap.Toast(el,{delay:2200}).show(); el.addEventListener("hidden.bs.toast",()=>el.remove());
}
function updateCounts(){
 const cart=getJSON("shopEaseCart",[]), wish=getJSON("shopEaseWishlist",[]);
 const cc=$("#cartCount"),wc=$("#wishlistCount"); if(cc)cc.textContent=cart.reduce((a,x)=>a+x.qty,0); if(wc)wc.textContent=wish.length;
}
function currentUser(){return getJSON("shopEaseUser",null)}
function requireLogin(){if(!currentUser()){location.href="login.php";return false}return true}
document.addEventListener("DOMContentLoaded",()=>{
 updateCounts();
 const user=currentUser(), nav=$("#authNav");
 if(nav) nav.innerHTML=user ? `<div class="dropdown"><button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-person-circle me-1"></i>${user.name.split(" ")[0]}</button><ul class="dropdown-menu dropdown-menu-end"><li><a class="dropdown-item" href="account.php">My Account</a></li><li><a class="dropdown-item" href="orders.php">My Orders</a></li><li><a class="dropdown-item" href="wishlist.php">Wishlist</a></li><li><hr class="dropdown-divider"></li><li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li></ul></div>` : `<a class="btn btn-outline-primary" href="login.php">Login</a><a class="btn btn-primary d-none d-md-inline-block" href="register.php">Register</a>`;
 const nf=$("#newsletterForm"); if(nf)nf.addEventListener("submit",e=>{e.preventDefault();toast("Thanks for subscribing!");nf.reset()});
});
