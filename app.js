const ADMIN_KEY="SG_ADMIN_DEMO_2026";
const filesKey="sg_files";
let currentUser=null;

function show(id){document.querySelectorAll(".page").forEach(x=>x.classList.remove("active"));document.getElementById(id).classList.add("active");}
function sendOtp(){
  const v=document.getElementById("identity").value.trim();
  if(!v){return msg("loginMsg","Enter your mobile number or email.");}
  document.getElementById("otpBox").classList.remove("hidden");
  document.getElementById("demoOtp").textContent="Demo OTP: 123456 (real SMS/email OTP needs a backend service)";
  msg("loginMsg","OTP sent in demo mode.");
}
function verifyOtp(){
  const otp=document.getElementById("otp").value.trim(), id=document.getElementById("identity").value.trim();
  if(otp!=="123456") return msg("loginMsg","Invalid OTP.");
  currentUser=id;
  show("customerPage"); renderCustomer();
}
function msg(id,t){document.getElementById(id).textContent=t;}
function getFiles(){return JSON.parse(localStorage.getItem(filesKey)||"[]")}
function saveFiles(a){localStorage.setItem(filesKey,JSON.stringify(a))}
function renderCustomer(){
  const box=document.getElementById("fileList"), all=getFiles();
  const mine=all.filter(f=>f.customer.toLowerCase()===currentUser.toLowerCase());
  box.innerHTML=mine.length?mine.map(f=>`<div class="file"><h3>${escapeHtml(f.name)}</h3><p class="muted">${formatBytes(f.size)}</p><button onclick="downloadFile('${f.id}')">Download</button></div>`).join(""):"<div class='file'><p>No files have been shared with this account.</p></div>";
}
function uploadFile(){
  const input=document.getElementById("fileInput"), customer=document.getElementById("customerId").value.trim();
  if(!input.files[0]||!customer)return msg("adminMsg","Choose a file and enter the customer mobile/email.");
  const file=input.files[0], reader=new FileReader();
  reader.onload=()=>{const a=getFiles();a.push({id:crypto.randomUUID(),name:file.name,size:file.size,type:file.type,customer,data:reader.result});saveFiles(a);msg("adminMsg","File uploaded successfully.");input.value="";renderAdmin();}
  reader.readAsDataURL(file);
}
function renderAdmin(){
 const box=document.getElementById("adminList"), all=getFiles();
 box.innerHTML=all.length?all.map(f=>`<div class="file"><h3>${escapeHtml(f.name)}</h3><p>${escapeHtml(f.customer)}</p><button onclick="deleteFile('${f.id}')">Delete</button></div>`).join(""):"<div class='file'>No files uploaded.</div>";
}
function downloadFile(id){
 const f=getFiles().find(x=>x.id===id);if(!f)return;
 const a=document.createElement("a");a.href=f.data;a.download=f.name;a.click();
}
function deleteFile(id){saveFiles(getFiles().filter(x=>x.id!==id));renderAdmin()}
function adminLogin(){const p=prompt("Demo admin password:");if(p===ADMIN_KEY){show("adminPage");renderAdmin()}else alert("Incorrect demo password.")}
function logout(){currentUser=null;show("loginPage")}
function formatBytes(n){if(n<1024)return n+" B";if(n<1048576)return (n/1024).toFixed(1)+" KB";return (n/1048576).toFixed(1)+" MB"}
function escapeHtml(s){return s.replace(/[&<>"']/g,m=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#039;"}[m]))}
document.addEventListener("keydown",e=>{if(e.ctrlKey&&e.shiftKey&&e.key.toLowerCase()==="a")adminLogin()});
