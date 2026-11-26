<script>
const D = @json($translations);
const C = @json($chatbot);
let L="en";try{L=localStorage.getItem("sl")||"en"}catch(e){}if(!D[L])L="en";
const $=s=>document.querySelector(s),t=k=>D[L][k],M=n=>"TZS "+Math.round(n).toLocaleString("en-US");
function pay(a,m,r){const i=r/1200;return i?a*i/(1-Math.pow(1+i,-m)):a/m}
function calc(){
    const a=+$("#a1").value,m=+$("#a2").value;$("#v1").textContent=M(a);$("#v2").textContent=m;$("#r1").textContent=M(pay(a,m,18));
    const b=+$("#b1").value||0,n=Math.max(1,+$("#b2").value||1),r=Math.max(0,+$("#b3").value||0),p=pay(b,n,r);
    $("#o1").textContent=M(p);$("#o2").textContent=M(p*n);
}
const chat=$("#chatbot"),chatPanel=$("#chat-panel"),chatLog=$("#chat-log"),chatInput=$("#chat-input"),chatSend=$("#chat-send"),chatSuggestions=$("#chat-suggestions");
let chatStarted=false;
function chatMessage(text,sender){const el=document.createElement("div");el.className="chat-msg "+sender;el.textContent=text;chatLog.append(el);chatLog.scrollTop=chatLog.scrollHeight;return el}
function openChat(){chatPanel.hidden=false;chatLog.scrollTop=chatLog.scrollHeight}
function renderChat(){chatInput.placeholder=C[L].placeholder;chatSend.setAttribute("aria-label",C[L].send);chatSuggestions.replaceChildren();C[L].suggestions.forEach(q=>{const b=document.createElement("button");b.type="button";b.textContent=q;b.dataset.chatSuggestion=q;chatSuggestions.append(b)});if(!chatStarted){chatLog.replaceChildren();chatMessage(C[L].welcome,"bot");chatStarted=true}}
async function askChatbot(text){const question=text.trim();if(!question||chatSend.disabled)return;openChat();chatMessage(question,"user");chatInput.value="";chatSend.disabled=true;const pending=chatMessage("…","bot");try{const res=await fetch(chat.dataset.endpoint,{method:"POST",headers:{"Content-Type":"application/json","Accept":"application/json","X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify({message:question,locale:L})});if(!res.ok)throw new Error("Chat request failed");const data=await res.json();pending.textContent=data.answer}catch(e){pending.textContent=C[L].fallback}finally{chatSend.disabled=false;chatInput.focus();chatLog.scrollTop=chatLog.scrollHeight}}
$("#chat-form").addEventListener("submit",e=>{e.preventDefault();askChatbot(chatInput.value)});
chatInput.addEventListener("focus",openChat);
$("#chat-close").addEventListener("click",()=>chatPanel.hidden=true);
chatSuggestions.addEventListener("click",e=>{const b=e.target.closest("[data-chat-suggestion]");if(b)askChatbot(b.dataset.chatSuggestion)});
function updateCards(selector,key){
    const items=t(key);
    document.querySelectorAll(selector).forEach((card,index)=>{
        const item=items[index];
        if(!item)return;
        const icon=card.querySelector("[data-card-ico]"),title=card.querySelector("[data-card-title]"),text=card.querySelector("[data-card-text]");
        if(icon)icon.textContent=item[0];
        if(title)title.textContent=item[1];
        if(text)text.textContent=item[2];
    });
}
function render(){
    document.documentElement.lang=L;
    document.querySelectorAll("[data-i]").forEach(e=>e.textContent=t(e.dataset.i));
    updateCards("#pg [data-card]","p");
    updateCards("#sg [data-step-card]","s");
    updateCards("#fg [data-faq-card]","q");
    const v=$("#sel").value;$("#sel").innerHTML=t("p").map((p,i)=>`<option value="${i}">${p[1]}</option>`).join("");if(v)$("#sel").value=v;
    document.querySelectorAll(".lang button").forEach(b=>b.classList.toggle("on",b.dataset.l==L));
    renderChat();
    calc();
}
document.addEventListener("click",e=>{
    const l=e.target.closest(".lang button");if(l){L=l.dataset.l;try{localStorage.setItem("sl",L)}catch(x){}render()}
    const s=e.target.closest("[data-s]");if(s)$("#sel").value=s.dataset.s;
    if(e.target.closest("nav a"))$("#nav").classList.remove("o");
});
$("#bg").onclick=()=>$("#nav").classList.toggle("o");
$("#th").onclick=()=>{const d=document.documentElement,dk=matchMedia("(prefers-color-scheme:dark)").matches,cur=d.dataset.theme||(dk?"dark":"light");d.dataset.theme=cur=="dark"?"light":"dark"};
["a1","a2","b1","b2","b3"].forEach(i=>$("#"+i).addEventListener("input",calc));
$("#f").addEventListener("submit",e=>{e.preventDefault();const f=e.target,ok=f.n.value.trim()&&/^\S+@\S+\.\S+$/.test(f.e.value),m=$("#msg");m.style.display="block";m.textContent=ok?t("ok"):t("er");if(ok)f.reset()});
$("#yr").textContent=new Date().getFullYear();
render();
</script>
