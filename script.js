let search = document.getElementById("search");

search.addEventListener("keyup", function(){

let value=this.value.toLowerCase();

let songs=document.querySelectorAll(".song");

songs.forEach(function(song){

let text=song.innerText.toLowerCase();

song.style.display = text.includes(value) ? "block" : "none";

});

});