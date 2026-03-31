<<<<<<< HEAD
  <!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<title>Pose&Style - Accueil</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

 <style>
  ::-webkit-scrollbar { 
    width: 10px; 
  }
::-webkit-scrollbar-track {
   background: #0f172a;
   }
::-webkit-scrollbar-thumb {
   background: linear-gradient(180deg, #3b82f6, #8b5cf6); 
   border-radius: 10px; 
  }
::-webkit-scrollbar-thumb:hover { 
  background: linear-gradient(180deg, #2563eb, #7c3aed);
 }
* { 
  margin: 0; padding: 0; 
 box-sizing: border-box; 
 font-family: 'Segoe UI', sans-serif; 
}
 body{
      background-color:  black;
    }
          h1{
       font-size: 24px;
       font-family: 'Times New Roman', Times, serif;
       color: orange;
       margin-left:10PX ;
}
 header{
          width: 100%;    
          display: flex;
          justify-content: space-between;
          align-items: center;
          flex-wrap: wrap;
          padding: 20px;
          height: 80px;  
     background: linear-gradient(to right, #1f1f2e, #2a2a4a);
    }
      nav h1{ 
  font-size: 30px; 
  font-weight: bold; 
  font-family: 'Playfair Display', serif;
   color:#e91e63;
   margin-bottom: 120px;
}

 .footer {
  background: linear-gradient(to right, #1f1f2e, #2a2a4a);
  color: #fff;
  padding: 30px 50px;
  font-family: Arial, sans-serif;
}

.footer-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  text-align: center;
}
.footer-left,
.footer-center,
.footer-right {
  flex: 1;
}
/* Centre */
.footer-center a {
  color: #fff;
  margin: 0 10px;
  font-size: 24px;
  transition: 0.3s;
}

.footer-center a:hover {
  color: #8a7dff;
}
.footer-center {
  text-align: center;
}

.footer-bottom {
  margin-top: 20px;
  text-align: center;
  border-top: 1px solid #555;
  padding-top: 10px;
  font-size: 14px;
}

.fa-instagram{
  color:  #C13584;
  
}
.fa-whatsapp{
  color: green;

}
.fa-telegram{
 color: #0088cc; 
  
}

.hero {
   background-color:  rgba(rgba(255,255,255,0.05)); 
   color: #fff;
  text-align: center;
  padding: 100px 20px;
  position: relative;

}


.hero h1 {
  font-size: 2.8rem;
  color: #ff1e5b;
  margin-bottom: 20px;
}

@keyframes wave-animation {
  0% { transform: rotate(0deg); }
  15% { transform: rotate(15deg); }
  30% { transform: rotate(-10deg); }
  45% { transform: rotate(15deg); }
  60% { transform: rotate(-10deg); }
  75% { transform: rotate(15deg); }
  100% { transform: rotate(0deg); }
}

.hero p {
  font-size: 1.2rem;
  margin-bottom: 30px;
  line-height: 1.6;
}

.btn-cta {
  display: inline-block;
  padding: 15px 35px;
  font-size: 1rem;
  color: #fff;
  background-color:  #1e3a8a;
  border-radius: 12px;
  text-decoration: none;
  transition: all 0.3s ease;
}
.btn-cta-tf {
  display: inline-block;
  padding: 15px 35px;
  font-size: 1rem;
  color: #fff;
  background:  transparent;
  border-radius: 12px;
  text-decoration: none;
  transition: all 0.3s ease;
   border: #fff solid 1px; 

}
.btn-cta:hover {
  background-color: #ff1e5b;
  transform: translateY(-3px);
}
.btn-cta-tf:hover{
    background-color: #ff1e5b;
  transform: translateY(-3px);
}
 .section { 
      max-width: 1100px;
       margin: 80px auto;
        padding: 50px;
         border-radius: 30px;
         background: linear-gradient(to right, #4e4ea4, #2a2a4a);
           box-shadow: 0 0 60px rgba(139, 92, 246, 0.2);
           text-align: center;
           justify-content: center;
           height: 400PX;
           top: 0;
           }
.section-title {
   text-align: center; 
   font-size: 22px; 
   margin-bottom: 50px;
    color:  #e91e63 ; 
  }
.section-grid { 
  
  grid-template-columns: repeat(2, 1fr);
   gap: 30px; 
   justify-content: center;
   text-align: center;
  }
.section-card { 
  justify-content: center;
   border-radius: 20px;
    text-align: center; 
   
 }
.section-card:hover { 
  transform: translateY(-8px); 
  box-shadow: 0 15px 40px rgba(59, 130, 246, 0.35);
 }
.section-card h3 { 
  font-size: 22px;
   color: #e91e63 ;
    margin-bottom: 15px; 
  }

.section-card p {
   font-size: 18px; 
   color:white;
    line-height: 1.6; }

.section span {
  color: #2c3e50;
}
.texte{ display: flex; justify-content: space-between; align-items: center; padding: 60px; }
@keyframes pulse { 0%{transform: scale(1);} 50%{transform: scale(1.1);} 100%{transform: scale(1);} }
.text { max-width: 55%; }
.texte h1 { font-size: 25px; line-height: 1.2; color: white; }
.text .nom { color:  #e91e63;  font-size: 24px;}
.texte p { margin-top: 15px; color: white;  font-size: 20px;}
h2 .description { margin-top: 20px; font-size: 15px; opacity: 0.9; }
h1 { color:  #e91e63; }
.buttons { margin-top: 30px; }
.texte-image img { width: 320px; height: 320px; border-radius: 50%; border: 4px solid  #8a7dff; object-fit: cover; }
.fa-hand-wave{
  color: yellow;
}
.portfolio {
    padding: 50px;
    text-align: center;
}

.portfolio h2 {
    font-size: 2.5rem;
    margin-bottom: 40px;
    color: #e91e63 ;
}

.gallery {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.card {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
}

.card img {
    width: 100%;
    height: 350px;
    object-fit: cover;
    transition: 0.5s;
}

.card:hover img {
    transform: scale(1.1);
}

.overlay {
    position: absolute;
    bottom: 0;
    width: 100%;
    padding: 15px;
    background:black;
    color: white;
    text-align: center;
    font-size: 1.2rem;
    opacity: 0;
    transition: 0.4s;
}

.card:hover .overlay {
    opacity: 1;
}

/* Responsive mobile/tablet */
@media (max-width: 1024px) {
  .section { padding: 40px 20px; }
  .texte { flex-wrap: wrap; padding: 30px 20px; }
  .text, .texte-image { max-width: 100%; width: 100%; }
  .texte-image img { width: 280px; height: 280px; margin: 0 auto; display: block; }
  .hero { padding: 80px 15px; }
  .hero h1 { font-size: 2.2rem; }
  .hero p { font-size: 1.1rem; }
  .btn-cta { padding: 12px 30px; font-size: 0.95rem; }
  .section-title h2 { font-size: 1.9rem; }
  .portfolio h2 { font-size: 2rem; }
  .gallery { grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
}

@media (max-width: 768px) {
 .langues { position: static; margin-top: 10px; }
  .menu { display: none; width: 100%; }
  .menu li { display: block; margin: 10px 0; }
  .menu li a { font-size: 18px; }
  .menu { background: rgba(31,31,46,0.95); padding: 15px 10px; border-radius: 12px; }
  .section { margin: 40px 10px; }
  .texte { padding: 20px 10px; }
  .texte h1 { font-size: 20px; }
  .texte p { font-size: 16px; }
  .portfolio { padding: 30px 10px; }
  .footer-container { flex-direction: column; gap: 20px; }
}

@media (max-width: 480px) {
  h1, .section-title h2, .portfolio h2 { font-size: 1.4rem; }
  .texte-image img { width: 220px; height: 220px; }
  .hero { padding: 60px 10px; }
  .hero h1 { font-size: 1.8rem; }
  .hero p { font-size: 1rem; }
  .btn-cta { padding: 10px 25px; font-size: 0.9rem; }
}
 nav{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        text-decoration: none;
        list-style: none;
        font-family: Arial, Helvetica, sans-serif;
    }
    nav{
        padding: 20px 9%;      
        display: flex;
        justify-content: space-between;
        gap: 170PX;     
        padding: 15px 20px;
    }
     .logo{
        position: absolute;
  top: 0;

    }
   li{
        display: inline-block;
    }
    li a{
        color: aliceblue;
        font-size: 20px;
        font-weight: 400px;
        margin-right: 25px;
        text-decoration: none;
    }
    li a:hover{
        color: #e91e63;
    }
    .menu{
      display: flex;
      
    }
    header{
          width: 100%;    
          display: flex;
          justify-content: space-between;
          align-items: center;
          flex-wrap: wrap;
          padding: 20px;
          height: 80px;  
     background: linear-gradient(to right, #1f1f2e, #2a2a4a);
    }
      nav h1{ 
  font-size: 30px; 
  font-weight: bold; 
  font-family: 'Playfair Display', serif;
   color:#e91e63;
   margin-bottom: 120px;
}

 .langues{
    position: absolute;
    top: 20px;
    right: 20px;
}
button { 
  padding:10px 20px; 
  font-size:16px; 
  max-width:100%; 
  box-sizing:border-box; 
}
.langues button {
   background: transparent;
    border: none; 
    color: white;
     margin-left: 10px; 
     cursor: pointer; }

 .langues .btn-it { 
  background:   #4e4ea4;
  color:black;
   padding: 6px 14px; 
   border-radius: 20px;
    border: #fff solid 1px; 
  }
.langues .btn-an { 
  background:  transparent;
  color:white;
   padding: 6px 14px; 
   border-radius: 20px;
    border: #fff solid 1px; 
  }

/* LIGNE DE SÉPARATION */
.divider {
  width: 80%;
  height: 1px;
  background: #94a3b8;
  margin: 20px 0;
}

/* Responsive */
@media (max-width: 768px) {

  .menu {
    display: none;
  }
  /* IMPORTANT */
  .langues {
   display: flex;
   justify-content: center;
   text-align: center;
  }
}

.footer-right  p:hover{
  text-decoration: underline;
  color: black;
}
.navbar-toggle{
  background: transparent;
  padding: 10px;
  border: none;
  cursor: pointer;
  display: none;
  right: 20px;
  top: 25px;
  position: absolute;
  z-index: 1001;
}
.bar{
  display: block;
  width: 25px;
  height: 3px;
  margin: 5px 0;
  background: black;
  transition: all 0.3s ease-in-out;
}
@media (max-width:880px){
.navbar-toggle{
  display: block;
  z-index: 999;
}
.menu {
    display: none;
    opacity: 0;
    transform: translateX(100%);
    transition: all 0.4s ease;

    flex-direction: column;
    align-items: flex-start;
    gap: 1.7rem !important;
    position: absolute;
    height: 100vh;
    right: 0;
    width: 200px;
    top: 80PX;
    right: 0;
    padding: 5rem 1.5rem;
    box-shadow: 0 10px rgba(0, 0, 0, 0.5);
    gap: 1.7rem;
    z-index: 1000;
  }
.menu.active{
  display: block;
    flex-direction: column;
}
.navbar-toggle.active, .bar:nth-child(2){
  opacity: 0;
}
.navbar-toggle.active, .bar:nth-child(1){
  transform: translateY(8px) rotate(45deg);
}
.navbar-toggle.active, .bar:nth-child(3){
  transform: translateY(-8px) rotate(-45deg);
}
}

@media (max-width:480px){
  .menu{
    padding: 0 1 rem;
  }
  nav h1{
    font-size: 1.7rem;
    }
  .menu li a{
    font-size: 1.2rem;
    padding: 3px 15px;
  }
}


 </style>
</head>
<body>

 <header>
    <nav>
    <h1>Sanctifiée Yochebène</h1>

    <button class="navbar-toggle">
      <span class="bar"></span>
      <span class="bar"></span>
      <span class="bar"></span>
    </button>

    <ul class="menu">
      <li><a href="index.php" class="active">Home</a></li>
      <li><a href="a propos.php" >Chi sono</a></li>    
      <li><a href="galerie.php">Portfolio</a></li>
      <li><a href="CONTACT.php">Contatto</a></li>
    </ul>

    <div class="langues">
      <button class="btn-it" onclick="setLanguage('it')">Italiano</button>
    <button class="btn-an" onclick="setLanguage('en')">Anglais</button>
    
     </div>
</nav>

<script>
  const navbarToggle= document.querySelector('.navbar-toggle');
  const menu= document.querySelector('.menu');

  navbarToggle.addEventListener('click',()=>{
  navbarToggle.classList.toggle('active');
  menu.classList.toggle('active');
  });
</script>

</header>
<div id="google_translate_element" style="display:none;"></div>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-content">
    <h1>Sanctifiée Yochebène</h1>
      <p>Futura modella fotografica – Passione per la moda e
         la creatività.
    </p>
    <a href="galerie.php" class="btn-cta">Vedi il mio portfolio</a>
    <a href="CONTACT.php" class="btn-cta-tf">Contattami</a>
  </div>
</section>

<section class="texte"  data-aos="fade-up">
    <div class="text">
      <h1>
        <i class="fa-solid fa-hand-wave"></i>
       &#128075; Buongiorno, sono <span class="nom">Sanctifiée Yochebène</span> 
      </h1>
   <p> Mi sto avvicinando al mondo della moda e punto a diventare
      modella fotografica. Appassionata di moda e di espressione 
      davanti all’obiettivo, sono determinata a crescere, 
      imparare e costruire un percorso professionale solido 
      in questo universo creativo.
   </p>
    </div>

    <div class="texte-image">
      <img src="yochb.png">
    </div>
</section>

<!-- Mini Presentazione -->
<section  data-aos="fade-up">
  <div class="section">
    <div class="section-title">
        <h2>Informazioni</h2>
    </div>
    <div class="section-grid">
      <div class="section-card">
        <p>
    Voglio entrare nel mondo della moda e diventare modella fotografica. Appassionata
    di moda e di espressione davanti all’obiettivo, sono determinata a imparare, evolvermi 
    e affrontare ogni sfida per costruire un percorso unico in questo universo creativo ed esigente. 
    Ogni shooting, ogni posa è per me un’occasione per superarmi e mostrare il mio potenziale.
  </p>
      </div>
    </div>
  </div>
  
   <section class="portfolio"  data-aos="fade-up">
    <h2>Il Mio Portfolio</h2>

    <div class="gallery">

        <div class="card" data-aos="zoom-in">
            <img src="san.jpg" alt="">
            <div class="overlay">Servizio Moda</div>
        </div>

        <div class="card" data-aos="zoom-in">
            <img src="sanct.jpg" alt="">
            <div class="overlay">Studio</div>
        </div>

        <div class="card" data-aos="zoom-in">
            <img src="yo.jpg" alt="">
            <div class="overlay">All'aperto</div>
        </div>

        <div class="card" data-aos="zoom-in">
            <img src="yoc.jpg" alt="">
            <div class="overlay">Editoriale</div>
        </div>

        <div class="card" data-aos="zoom-in">
            <img src="yoch.jpg" alt="">
            <div class="overlay">Bellezza</div>
        </div>

        <div class="card" data-aos="zoom-in">
            <img src="yoche.jpg" alt="">
            <div class="overlay">Passerella</div>
        </div>

    </div>
</section>
  
</section>
<footer class="footer" data-aos="fade-up">
  <div class="footer-container" data-aos="fade-up">
    
    <!-- Destra -->
    <div class="footer-right">
      <p>Email:<a href="mailto:sanctifieemisere1@gmail.com">sanctifieemisere1@gmail.com</a></p>
      <p>Stato: Studentessa <br> Facoltà di Lettere di Pisa</p>
    </div>

    <!-- Centro -->
    <div class="footer-center">
      <a href="https://instagram.com/sanctibene" target="_blank">
        <i class="fab fa-instagram"></i>
      </a>

      <a href="https://t.me/tonprofil" target="_blank">
        <i class="fab fa-telegram"></i>
      </a>

      <a href="https://wa.me/393517724050" target="_blank">
        <i class="fab fa-whatsapp"></i>
      </a>
    </div>

    <!-- Sinistra -->
    <div class="footer-left">
      <h3>Sanctifiée Yochebène MISERE</h3>
      <p>Città: Pisa, Roma</p>
    </div>

  </div>

  <!-- Basso -->
  <div class="footer-bottom">
    <p>© 2026 - Tutti i diritti riservati ,realizzato da Sagesse Bouetoussa</p>
  </div>
</footer>


<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init({
    duration: 1000, 
    once: true, 
  });

  function googleTranslateElementInit() {
    new google.translate.TranslateElement({pageLanguage: 'it', includedLanguages: 'it,en', autoDisplay: false}, 'google_translate_element');
  }

  function changeLanguage(lang) {
    localStorage.setItem('lang', lang);
    var select = document.querySelector('.goog-te-combo');
    if (select) {
      select.value = lang;
      select.dispatchEvent(new Event('change'));
    } else {
      setTimeout(() => changeLanguage(lang), 1000);
    }
  }

  function setLanguage(lang) {
    changeLanguage(lang);
  }

  // On load, set if saved
  window.addEventListener('load', function() {
    var savedLang = localStorage.getItem('lang');
    if (savedLang && savedLang !== 'it') {
      changeLanguage(savedLang);
    }
  });
</script>
</body>
=======
  <!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<title>Pose&Style - Accueil</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

 <style>
  ::-webkit-scrollbar { 
    width: 10px; 
  }
::-webkit-scrollbar-track {
   background: #0f172a;
   }
::-webkit-scrollbar-thumb {
   background: linear-gradient(180deg, #3b82f6, #8b5cf6); 
   border-radius: 10px; 
  }
::-webkit-scrollbar-thumb:hover { 
  background: linear-gradient(180deg, #2563eb, #7c3aed);
 }
* { 
  margin: 0; padding: 0; 
 box-sizing: border-box; 
 font-family: 'Segoe UI', sans-serif; 
}
 body{
      background-color:  black;
    }
          h1{
       font-size: 24px;
       font-family: 'Times New Roman', Times, serif;
       color: orange;
       margin-left:10PX ;
}
 header{
          width: 100%;    
          display: flex;
          justify-content: space-between;
          align-items: center;
          flex-wrap: wrap;
          padding: 20px;
          height: 80px;  
     background: linear-gradient(to right, #1f1f2e, #2a2a4a);
    }
      nav h1{ 
  font-size: 30px; 
  font-weight: bold; 
  font-family: 'Playfair Display', serif;
   color:#e91e63;
   margin-bottom: 120px;
}

 .footer {
  background: linear-gradient(to right, #1f1f2e, #2a2a4a);
  color: #fff;
  padding: 30px 50px;
  font-family: Arial, sans-serif;
}

.footer-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  text-align: center;
}
.footer-left,
.footer-center,
.footer-right {
  flex: 1;
}
/* Centre */
.footer-center a {
  color: #fff;
  margin: 0 10px;
  font-size: 24px;
  transition: 0.3s;
}

.footer-center a:hover {
  color: #8a7dff;
}
.footer-center {
  text-align: center;
}

.footer-bottom {
  margin-top: 20px;
  text-align: center;
  border-top: 1px solid #555;
  padding-top: 10px;
  font-size: 14px;
}

.fa-instagram{
  color:  #C13584;
  
}
.fa-whatsapp{
  color: green;

}
.fa-telegram{
 color: #0088cc; 
  
}

.hero {
   background-color:  rgba(rgba(255,255,255,0.05)); 
   color: #fff;
  text-align: center;
  padding: 100px 20px;
  position: relative;

}


.hero h1 {
  font-size: 2.8rem;
  color: #ff1e5b;
  margin-bottom: 20px;
}

@keyframes wave-animation {
  0% { transform: rotate(0deg); }
  15% { transform: rotate(15deg); }
  30% { transform: rotate(-10deg); }
  45% { transform: rotate(15deg); }
  60% { transform: rotate(-10deg); }
  75% { transform: rotate(15deg); }
  100% { transform: rotate(0deg); }
}

.hero p {
  font-size: 1.2rem;
  margin-bottom: 30px;
  line-height: 1.6;
}

.btn-cta {
  display: inline-block;
  padding: 15px 35px;
  font-size: 1rem;
  color: #fff;
  background-color:  #1e3a8a;
  border-radius: 12px;
  text-decoration: none;
  transition: all 0.3s ease;
}

.btn-cta:hover {
  background-color: #ff1e5b;
  transform: translateY(-3px);
}

 .section { 
      max-width: 1100px;
       margin: 80px auto;
        padding: 50px;
         border-radius: 30px;
         background: linear-gradient(to right, #4e4ea4, #2a2a4a);
           box-shadow: 0 0 60px rgba(139, 92, 246, 0.2);
           text-align: center;
           justify-content: center;
           height: 400PX;
           top: 0;
           }
.section-title {
   text-align: center; 
   font-size: 22px; 
   margin-bottom: 50px;
    color:  #e91e63 ; 
  }
.section-grid { 
  
  grid-template-columns: repeat(2, 1fr);
   gap: 30px; 
   justify-content: center;
   text-align: center;
  }
.section-card { 
  justify-content: center;
   border-radius: 20px;
    text-align: center; 
   
 }
.section-card:hover { 
  transform: translateY(-8px); 
  box-shadow: 0 15px 40px rgba(59, 130, 246, 0.35);
 }
.section-card h3 { 
  font-size: 22px;
   color: #e91e63 ;
    margin-bottom: 15px; 
  }

.section-card p {
   font-size: 18px; 
   color:white;
    line-height: 1.6; }

.section span {
  color: #2c3e50;
}
.texte{ display: flex; justify-content: space-between; align-items: center; padding: 60px; }
@keyframes pulse { 0%{transform: scale(1);} 50%{transform: scale(1.1);} 100%{transform: scale(1);} }
.text { max-width: 55%; }
.texte h1 { font-size: 25px; line-height: 1.2; color: white; }
.text .nom { color:  #e91e63;  font-size: 24px;}
.texte p { margin-top: 15px; color: white;  font-size: 20px;}
h2 .description { margin-top: 20px; font-size: 15px; opacity: 0.9; }
h1 { color:  #e91e63; }
.buttons { margin-top: 30px; }
.texte-image img { width: 320px; height: 320px; border-radius: 50%; border: 4px solid  #8a7dff; object-fit: cover; }
.fa-hand-wave{
  color: yellow;
}
.portfolio {
    padding: 50px;
    text-align: center;
}

.portfolio h2 {
    font-size: 2.5rem;
    margin-bottom: 40px;
    color: #e91e63 ;
}

.gallery {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.card {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
}

.card img {
    width: 100%;
    height: 350px;
    object-fit: cover;
    transition: 0.5s;
}

.card:hover img {
    transform: scale(1.1);
}

.overlay {
    position: absolute;
    bottom: 0;
    width: 100%;
    padding: 15px;
    background:black;
    color: white;
    text-align: center;
    font-size: 1.2rem;
    opacity: 0;
    transition: 0.4s;
}

.card:hover .overlay {
    opacity: 1;
}
.hamburger {
  display: none;
  font-size: 28px;
  color: white;
  cursor: pointer;
}

/* Responsive mobile/tablet */
@media (max-width: 1024px) {
  .section { padding: 40px 20px; }
  .texte { flex-wrap: wrap; padding: 30px 20px; }
  .text, .texte-image { max-width: 100%; width: 100%; }
  .texte-image img { width: 280px; height: 280px; margin: 0 auto; display: block; }
  .hero { padding: 80px 15px; }
  .hero h1 { font-size: 2.2rem; }
  .hero p { font-size: 1.1rem; }
  .btn-cta { padding: 12px 30px; font-size: 0.95rem; }
  .section-title h2 { font-size: 1.9rem; }
  .portfolio h2 { font-size: 2rem; }
  .gallery { grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
}

@media (max-width: 768px) {
 .langues { position: static; margin-top: 10px; }
  .menu { display: none; width: 100%; }
  .menu li { display: block; margin: 10px 0; }
  .menu li a { font-size: 18px; }
  .menu { background: rgba(31,31,46,0.95); padding: 15px 10px; border-radius: 12px; }
  .section { margin: 40px 10px; }
  .texte { padding: 20px 10px; }
  .texte h1 { font-size: 20px; }
  .texte p { font-size: 16px; }
  .portfolio { padding: 30px 10px; }
  .footer-container { flex-direction: column; gap: 20px; }
}

@media (max-width: 480px) {
  h1, .section-title h2, .portfolio h2 { font-size: 1.4rem; }
  .texte-image img { width: 220px; height: 220px; }
  .hero { padding: 60px 10px; }
  .hero h1 { font-size: 1.8rem; }
  .hero p { font-size: 1rem; }
  .btn-cta { padding: 10px 25px; font-size: 0.9rem; }
}
 nav{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        text-decoration: none;
        list-style: none;
        font-family: Arial, Helvetica, sans-serif;
    }
    nav{
        padding: 20px 9%;      
        display: flex;
        justify-content: space-between;
        gap: 170PX;     
        padding: 15px 20px;
    }
     .logo{
        position: absolute;
  top: 0;

    }
   li{
        display: inline-block;
    }
    li a{
        color: aliceblue;
        font-size: 20px;
        font-weight: 400px;
        margin-right: 25px;
        text-decoration: none;
    }
    li a:hover{
        color: #e91e63;
    }
    .menu{
      display: flex;
      
    }
    header{
          width: 100%;    
          display: flex;
          justify-content: space-between;
          align-items: center;
          flex-wrap: wrap;
          padding: 20px;
          height: 80px;  
     background: linear-gradient(to right, #1f1f2e, #2a2a4a);
    }
      nav h1{ 
  font-size: 30px; 
  font-weight: bold; 
  font-family: 'Playfair Display', serif;
   color:#e91e63;
   margin-bottom: 120px;
}

 .langues{
    position: absolute;
    top: 20px;
    right: 20px;
}
button { 
  padding:10px 20px; 
  font-size:16px; 
  max-width:100%; 
  box-sizing:border-box; 
}
.langues button {
   background: transparent;
    border: none; 
    color: white;
     margin-left: 10px; 
     cursor: pointer; }

 .langues .btn-it { 
  background:   #4e4ea4;
  color:black;
   padding: 6px 14px; 
   border-radius: 20px;
    border: #fff solid 1px; 
  }
.langues .btn-an { 
  background:  #1e3a8a;
  color:black;
   padding: 6px 14px; 
   border-radius: 20px;
    border: #fff solid 1px; 
  }
/* BURGER */
.nav-toggle {
  display: none;
}

.navbar-burger-menu-button {
  display: none;
  font-size: 28px;
  cursor: pointer;
  color: black;
  align-items: center;
}

.open-icon,
.close-icon {
  display: inline;
}

/* MENU BURGER */
.burger-nav {
  display: none;
  flex-direction: column;
  background-color: #0b1d32;
  position: absolute;
  top: 60px;
  left: 0;
  width: 100%;
  padding: 20px 0;
  text-align: center;
}

.burger-nav a {
  display: block;
  margin: 10px 0;
  color: white;
  font-weight: bold;
  text-decoration: none;
}

.burger-nav .button-menu {
  margin-top: 20px;
}

/* HIDE OPEN/CLOSE ICONS */
.close-icon {
  display: none;
}
 /* BURGER BUTTON */
.navbar-burger-menu-button {
  display: none;
  font-size: 28px;
  cursor: pointer;
  color: white;
}

/* MENU MOBILE */
.burger-nav {
  position: fixed;
  top: 0;
  right: -100%; /* caché */
  width: 100%;
  height: 100vh;
  background: rgba(0,0,0,0.2);
  display: NONE;
 pointer-events: none;
  z-index: 1000;
 
}
.nav-toggle:checked ~ .burger-nav {
  right: 0
}
/* CONTENU DU MENU */
.burger-content {
  width: 70%;
  max-width: 300px;
  height: 100%;
 background: linear-gradient(to right, #1f1f2e, #2a2a4a);
  padding: 30px 20px;
  border-top-left-radius: 20px;
  border-bottom-left-radius: 20px;
  display: none;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}
/* MENU VERTICAL */
.men {
  list-style: none;
  padding: 0;
  
}

.men li {
  margin: 15px 0;
}

.men a {
  color:  aliceblue;
  font-size: 18px;
  text-decoration: none;
  font-weight: 500;
}

.men a:hover {
  color:  #e91e63;
}

/* LIGNE DE SÉPARATION */
.divider {
  width: 80%;
  height: 1px;
  background: #94a3b8;
  margin: 20px 0;
}

/* Responsive */
@media (max-width: 768px) {
 
  .navbar-burger-menu-button {
    display: flex;
    align-items: center;
  }

  .menu {
    display: none;
  }

  .navbar-burger-menu-button {
    display: block;
  }
  .nav-toggle:checked ~ .burger-nav {
    display: block;
  }
  /* IMPORTANT */
  .langues {
   display: flex;
   justify-content: center;
   text-align: center;
  }
  .fa-bars{
    color: black;
    margin-right: 30px;
  }
  .close-icon{
    display: flex;
  }
}
/* LANGUES */
.langues-mobile {
  display: flex;
  gap: 10px;
}

.langues-mobile button {
  padding: 6px 14px;
  border-radius: 20px;
  border: 1px solid #94a3b8;
  background: transparent;
  color: white;
  cursor: pointer;
}
.langues-mobile .btn-it { 
  background:   #4e4ea4;
  color:black;
   padding: 6px 14px; 
   border-radius: 20px;
    border: #fff solid 1px; 
  }
.langues-mobile .btn-an { 
  background:  #1e3a8a;
  color:black;
   padding: 6px 14px; 
   border-radius: 20px;
    border: #fff solid 1px; 
  }

/* BOUTON BURGER */
.navbar-burger-menu-button {
  font-size: 26px;
  color: white;
  cursor: pointer;
}
.footer-right  p:hover{
  text-decoration: underline;
  color: black;
}
 </style>
</head>
<body>

 <header>
    <input type="checkbox" id="nav-toggle" class="nav-toggle">
  <nav>
    <h1>Sanctifiée Yochebène</h1>

    <ul class="menu">
      <li><a href="index.php">Home</a></li>
      <li><a href="a propos.php">Chi sono</a></li>
      <li><a href="portfolio.php">Portfolio</a></li>
      <li><a href="galerie.php">galleria</a></li>
      <li><a href="CONTACT.php">Contatto</a></li>
    </ul>

    <div class="langues">
      <button class="btn-it" onclick="setLanguage('it')">Italiano</button>
    <button class="btn-an" onclick="setLanguage('en')">Anglais</button>
    
     </div>

    <!-- BURGER -->  
    <label for="nav-toggle" class="navbar-burger-menu-button">
      <i class="fa-solid fa-bars"></i>
    </label>
  </nav>

  <!-- MENU MOBILE -->
  <div class="burger-nav">
     <div class="burger-content">
    
    <ul class="men">
      <li><a href="index.php">Home</a></li>
      <li><a href="a propos.php">Chi sono</a></li>
      <li><a href="portofolio.php">Portofolio</a></li>
      <li><a href="galerie.php">galleria</a></li>
      <li><a href="CONTACT.php">Contatto</a></li>
    </ul>

    <div class="divider"></div>

    <div class="langues-mobile">
      <button class="btn-it" onclick="setLanguage('it')">Italiano</button>
    <button class="btn-an" onclick="setLanguage('en')">Anglais</button>
    
    </div>
    </div>
</div>

</header>
<div id="google_translate_element" style="display:none;"></div>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-content">
    <h1>Sanctifiée Yochebène</h1>
      <p>Futura modella fotografica – Passione per la moda e
         la creatività.
    </p>
    <a href="PORTOFOLIO.php" class="btn-cta">Vedi il mio portfolio</a>
  </div>
</section>

<section class="texte"  data-aos="fade-up">
    <div class="text">
      <h1>
        <i class="fa-solid fa-hand-wave"></i>
       &#128075; Buongiorno, sono <span class="nom">Sanctifiée Yochebène</span> 
      </h1>
   <p> Mi sto avvicinando al mondo della moda e punto a diventare
      modella fotografica. Appassionata di moda e di espressione 
      davanti all’obiettivo, sono determinata a crescere, 
      imparare e costruire un percorso professionale solido 
      in questo universo creativo.
   </p>
    </div>

    <div class="texte-image">
      <img src="yochb.png">
    </div>
</section>

<!-- Mini Presentazione -->
<section  data-aos="fade-up">
  <div class="section">
    <div class="section-title">
        <h2>Informazioni</h2>
    </div>
    <div class="section-grid">
      <div class="section-card">
        <p>
    Voglio entrare nel mondo della moda e diventare modella fotografica. Appassionata
    di moda e di espressione davanti all’obiettivo, sono determinata a imparare, evolvermi 
    e affrontare ogni sfida per costruire un percorso unico in questo universo creativo ed esigente. 
    Ogni shooting, ogni posa è per me un’occasione per superarmi e mostrare il mio potenziale.
  </p>
      </div>
    </div>
  </div>
  
   <section class="portfolio"  data-aos="fade-up">
    <h2>Il Mio Portfolio</h2>

    <div class="gallery">

        <div class="card" data-aos="zoom-in">
            <img src="san.jpg" alt="">
            <div class="overlay">Servizio Moda</div>
        </div>

        <div class="card" data-aos="zoom-in">
            <img src="sanct.jpg" alt="">
            <div class="overlay">Studio</div>
        </div>

        <div class="card" data-aos="zoom-in">
            <img src="yo.jpg" alt="">
            <div class="overlay">All'aperto</div>
        </div>

        <div class="card" data-aos="zoom-in">
            <img src="yoc.jpg" alt="">
            <div class="overlay">Editoriale</div>
        </div>

        <div class="card" data-aos="zoom-in">
            <img src="yoch.jpg" alt="">
            <div class="overlay">Bellezza</div>
        </div>

        <div class="card" data-aos="zoom-in">
            <img src="yoche.jpg" alt="">
            <div class="overlay">Passerella</div>
        </div>

    </div>
</section>
  
</section>
<footer class="footer" data-aos="fade-up">
  <div class="footer-container" data-aos="fade-up">
    
    <!-- Destra -->
    <div class="footer-right">
      <p>Email:<a href="mailto:sanctifieemisere1@gmail.com">sanctifieemisere1@gmail.com</a></p>
      <p>Stato: Studentessa <br> Facoltà di Lettere di Pisa</p>
    </div>

    <!-- Centro -->
    <div class="footer-center">
      <a href="https://instagram.com/sanctibene" target="_blank">
        <i class="fab fa-instagram"></i>
      </a>

      <a href="https://t.me/tonprofil" target="_blank">
        <i class="fab fa-telegram"></i>
      </a>

      <a href="https://wa.me/393517724050" target="_blank">
        <i class="fab fa-whatsapp"></i>
      </a>
    </div>

    <!-- Sinistra -->
    <div class="footer-left">
      <h3>Sanctifiée Yochebène MISERE</h3>
      <p>Città: Pisa, Roma</p>
    </div>

  </div>

  <!-- Basso -->
  <div class="footer-bottom">
    <p>© 2026 - Tutti i diritti riservati ,realizzato da Sagesse Bouetoussa</p>
  </div>
</footer>


<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init({
    duration: 1000, 
    once: true, 
  });

  function googleTranslateElementInit() {
    new google.translate.TranslateElement({pageLanguage: 'it', includedLanguages: 'it,en', autoDisplay: false}, 'google_translate_element');
  }

  function changeLanguage(lang) {
    localStorage.setItem('lang', lang);
    var select = document.querySelector('.goog-te-combo');
    if (select) {
      select.value = lang;
      select.dispatchEvent(new Event('change'));
    } else {
      setTimeout(() => changeLanguage(lang), 1000);
    }
  }

  function setLanguage(lang) {
    changeLanguage(lang);
  }

  // On load, set if saved
  window.addEventListener('load', function() {
    var savedLang = localStorage.getItem('lang');
    if (savedLang && savedLang !== 'it') {
      changeLanguage(savedLang);
    }
  });
</script>
</body>
>>>>>>> 58f1af84bf1545e7435939241288711544da5631
</html>