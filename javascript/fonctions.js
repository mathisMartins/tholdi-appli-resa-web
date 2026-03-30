
function minDateFin()
{
    
    let dateDebut = document.getElementById("dateDebut").value;
    let dateFin = new Date(dateDebut);
    dateFin.setDate(dateFin.getDate() + 7);
    document.getElementById("dateFin").setAttribute("value", dateFin.toISOString().substr(0,10));
    document.getElementById("dateFin").setAttribute("min", dateFin.toISOString().substr(0, 10));
    console.log(dateFin.toISOString());
    console.log(dateFin.toISOString().substr(0, 10));
     
}

function dateDuJour()
{
    let dateAujourdhui = new Date(getDate())
    
}