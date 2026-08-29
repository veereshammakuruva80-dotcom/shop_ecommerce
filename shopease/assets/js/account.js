document.addEventListener("DOMContentLoaded",()=>{
 const u=currentUser(); const nameEls=document.querySelectorAll("[data-user-name]");nameEls.forEach(x=>x.textContent=u?u.name:"Guest");
 if($("#accountName")&&u)$("#accountName").value=u.name;if($("#accountEmail")&&u)$("#accountEmail").value=u.email;if($("#accountPhone")&&u)$("#accountPhone").value=u.phone||"";
 const edit=$("#profileForm");if(edit)edit.addEventListener("submit",e=>{e.preventDefault();let u=currentUser();if(!u)return;u.name=$("#accountName").value;u.email=$("#accountEmail").value;u.phone=$("#accountPhone").value;let users=getJSON("shopEaseUsers",[]).map(x=>x.email===u.email?u:x);setJSON("shopEaseUsers",users);setJSON("shopEaseUser",u);toast("Profile updated")});
});
