const body=document.body;
const initialType=body.dataset.type||"cv";
const KEY="cvcraft-document-v1";
const state={type:initialType,template:"classic",zoom:1,data:{
name:"",title:"",email:"",phone:"",location:"",website:"",summary:"",experience:"",education:"",skills:"",projects:"",additional:"",
name2:"",company:"",manager:"",role:"",opening:"",body:"",closing:""
}};
const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
const esc=v=>String(v??"").replace(/[&<>"']/g,m=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#039;"}[m]));
function load(){
 try{const saved=JSON.parse(localStorage.getItem(KEY)); if(saved&&saved.data){Object.assign(state,saved);}}catch(e){}
 state.type=initialType;
 $("#docType").value=state.type;
 $$("[data-key]").forEach(el=>{if(state.data[el.dataset.key]!=null)el.value=state.data[el.dataset.key]});
 applyType(); render();
}
function persist(){localStorage.setItem(KEY,JSON.stringify(state));$("#status").textContent="Saved on this device";toast("Saved locally — nothing was uploaded.");}
function toast(msg){let t=document.querySelector(".toast");if(t)t.remove();t=document.createElement("div");t.className="toast";t.textContent=msg;document.body.appendChild(t);setTimeout(()=>t.remove(),2600)}
function applyType(){
 const cover=state.type==="cover"; $("#cvFields").classList.toggle("hidden",cover); $("#coverFields").classList.toggle("hidden",!cover);
 $("#docLabel").textContent=(cover?"Cover Letter":state.type==="resume"?"Resume":"Curriculum Vitae")+" Builder";
}
function lines(text){return esc(text||"").replace(/\n/g,"<br>")}
function render(){
 const d=state.data,p=$("#paper"); p.className=`paper template-${state.template}`;
 if(state.type==="cover"){
  p.innerHTML=`<div class="cover-head"><h1 class="cv-name">${esc(d.name2||d.name||"Your Name")}</h1><div class="cv-title">${esc(d.role||"Position Applied For")}</div><div class="contact-line">${[d.email,d.phone,d.location,d.website].filter(Boolean).map(esc).join(" • ")}</div></div>
  <div class="cover-date">${new Date().toLocaleDateString(undefined,{year:"numeric",month:"long",day:"numeric"})}</div>
  <div class="cover-recipient"><strong>${esc(d.manager||"Hiring Manager")}</strong><br>${esc(d.company||"Company Name")}</div>
  <div class="cv-rule"></div>
  <div class="cover-body"><p>Dear ${esc(d.manager||"Hiring Manager")},</p><p>${lines(d.opening||"Your opening paragraph will appear here.")}</p><p>${lines(d.body||"Your evidence and value proposition will appear here.")}</p><p>${lines(d.closing||"Your closing paragraph will appear here.")}</p><p>Thank you for your time and consideration.</p></div>
  <div class="cover-sign">Sincerely,<br><strong>${esc(d.name2||d.name||"Your Name")}</strong></div>`;
 }else{
  const skills=(d.skills||"").split(/[,;\n]+/).map(x=>x.trim()).filter(Boolean).map(x=>`<span class="skill">${esc(x)}</span>`).join("");
  const sec=(label,value)=>value?`<section class="cv-section"><h3>${label}</h3><p>${lines(value)}</p></section>`:"";
  p.innerHTML=`<header><h1 class="cv-name">${esc(d.name||"Your Name")}</h1><div class="cv-title">${esc(d.title||"Professional Title")}</div><div class="contact-line">${[d.email,d.phone,d.location,d.website].filter(Boolean).map(esc).join(" • ")}</div></header><div class="cv-rule"></div>
  ${sec("Profile",d.summary)}
  <div class="cv-grid"><div>${sec("Experience",d.experience)}${sec("Education",d.education)}${sec("Projects",d.projects)}</div><aside>${skills?`<section class="cv-section"><h3>Skills</h3><div class="skill-list">${skills}</div></section>`:""}${sec("Additional",d.additional)}</aside></div>`;
 }
 p.style.transform=`scale(${state.zoom})`;p.style.transformOrigin="top center";
 $("#zoomText").textContent=Math.round(state.zoom*100)+"%";
}
$$("[data-key]").forEach(el=>el.addEventListener("input",()=>{state.data[el.dataset.key]=el.value;$("#status").textContent="Unsaved";render()}));
$("#docType").addEventListener("change",e=>{state.type=e.target.value;history.replaceState(null,"","builder.php?type="+state.type);applyType();render()});
$$(".template").forEach(b=>b.addEventListener("click",()=>{$$(".template").forEach(x=>x.classList.remove("active"));b.classList.add("active");state.template=b.dataset.template;render()}));
$("#saveBtn").addEventListener("click",persist);
$("#printBtn").addEventListener("click",()=>{window.print()});
$("#resetBtn").addEventListener("click",()=>{if(confirm("Clear the current draft and start again?")){localStorage.removeItem(KEY);location.reload()}});
$("#zoomIn").addEventListener("click",()=>{state.zoom=Math.min(1.3,state.zoom+.1);render()});
$("#zoomOut").addEventListener("click",()=>{state.zoom=Math.max(.7,state.zoom-.1);render()});
$("#fileInput").addEventListener("change",async e=>{
 const f=e.target.files[0];if(!f)return;
 const text=await f.text();
 const cover=state.type==="cover";
 if(cover){state.data.body=text}else{state.data.summary=text}
 $$("[data-key]").forEach(el=>{if(state.data[el.dataset.key]!=null)el.value=state.data[el.dataset.key]});
 render();toast("Imported text. Review and edit it before exporting.");
});
load();
