// assets/js/app.js
// scripts simples para interações futuras

document.addEventListener('click', function(e){
  // Exemplo: highlight active link
  if(e.target.matches('.sidebar a')){
    document.querySelectorAll('.sidebar a').forEach(a=>a.classList.remove('active'));
    e.target.classList.add('active');
  }
});
