const serviceReqBtn = document.getElementById('serviceReqBtn');
const serviceReqForm = document.getElementById('serviceReqForm');

serviceReqBtn.addEventListener('click', () => serviceReqForm.classList.toggle("active"));
serviceReqBtn.addEventListener('click', (e) => {
   if(e.target.innerText == "CREATE SERVICE REQUEST"){
        e.target.innerText = "CLOSE FORM";  
   }
   else{
        e.target.innerText = "CREATE SERVICE REQUEST";
   }
});