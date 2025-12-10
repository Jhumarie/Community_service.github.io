const incidentBtn = document.getElementById('incidentBtn');
const incidentForm = document.getElementById('incidentForm');

incidentBtn.addEventListener('click', () => incidentForm.classList.toggle("active"));
incidentBtn.addEventListener('click', (e) => {
   if(e.target.innerText == "POST INCIDENT REPORT"){
        e.target.innerText = "CLOSE FORM";  
   }
   else{
        e.target.innerText = "POST INCIDENT REPORT";
   }
});