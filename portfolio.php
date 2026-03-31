<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio - Nom Prénom</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

  <style>
    
    ::-webkit-scrollbar {
       width: 10px; 
      }
::-webkit-scrollbar-track {
   background: #0f172a; }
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
      background-color: black;
    }
          h1{
       font-size: 24;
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

 
/* SECTION */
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

/* Bas */
.footer-bottom {
  margin-top: 20px;
  text-align: center;
  border-top: 1px solid #555;
  padding-top: 10px;
  font-size: 14px;
}

.fa-instagram{
  color:  #C13584;
  font-size: 20px;
  
}
.fa-whatsapp{
  color: green;
  font-size: 20px;

}
.fa-telegram{
 color: #0088cc; 
 font-size: 20px;
  
}
   .section { 
      max-width: 1100px;
       margin: 80px auto;
        padding: 50px;
         border-radius: 30px;
         background: linear-gradient(to right, #4e4ea4, #2a2a4a);
           box-shadow: 0 0 60px rgba(139, 92, 246, 0.2);
           }
.section-title {
   text-align: center; 
   font-size: 22px; 
   margin-bottom: 50px;
    color:  #e91e63 ; 
  }
.section-grid { 
  display: grid; 
  grid-template-columns: repeat(2, 1fr);
   gap: 30px; 
  }
.section-card { 
  background: linear-gradient( #fff, #f8f8f8); 
  padding: 35px;
   border-radius: 20px;
    text-align: center; 
    box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.4);
     transition: transform 0.3s ease;
     box-shadow: 0.3s ease; }

.section-card:hover { 
  transform: translateY(-8px); 
  box-shadow: 0 15px 40px rgba(59, 130, 246, 0.35);
 }
.section-card h2 { 
  font-size: 22px;
   color: #e91e63 ;
    margin-bottom: 15px; 
  }

.section-card p {
   font-size: 15px; 
   color:black;
    line-height: 1.6; }

@keyframes pulse { 0%{transform: scale(1);} 50%{transform: scale(1.1);} 100%{transform: scale(1);} }
.text { max-width: 55%; text-align: center;  }
.text h1 { font-size: 25px; line-height: 1.2; color: white; }
.text h2 { font-size: 25px; line-height: 1.2; color: white; }
.text .nom { color:  #e91e63;  font-size: 24px;}
.text p { margin-top: 15px; color: white;  font-size: 20px;}
h2 .description { margin-top: 20px; font-size: 15px; opacity: 0.9;  color: white;}
h1 { color:  #e91e63; }
.fa-hand-wave{
  color: yellow;
}


/* MOBILE */
@media (max-width: 768px) {

  /* NAV */
  .menu li {
    margin: 10px 0;
  }

  /* TEXTE ACCUEIL */
  .text {
    max-width: 100%;
    padding: 20px;
  }

  .text h1 {
    font-size: 20px;
  }

  .text h2 {
    font-size: 18px;
  }

  .text p {
    font-size: 16px;
  }

  /* SECTION GRID */
  .section-grid {
    grid-template-columns: 1fr;
  }

  .section {
    padding: 20px;
  }

  /* GALLERY */
  .gallery {
    grid-template-columns: 1fr;
  }

  .card img {
    height: 250px;
  }

  /* FOOTER */
  .footer-container {
    flex-direction: column;
    gap: 20px;
  }

  .footer {
    padding: 20px;
  }

  /* LANGUES */
  .langues {
    position: static;
    margin-top: 10px;
  }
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
      <li><a href="portofolio.php">Portofolio</a></li>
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
      <li><a href="portfolio.php">Portfolio</a></li>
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

  <section class="text"  data-aos="fade-up">
  
  <h1>&#128075;buongiorno, sono <span class="nom">Yochebène Sanctifiée</span></h1>

  <p>Modella alle prime armi – Appassionata di moda e fotografia</p>
<h2 class="description">
  <p>
  Sogno di diventare modella e amo esplorare diversi
   stili ed espressioni davanti all’obiettivo.
    Adoro la creatività e i progetti che raccontano una storia.</p>
</h2>
</section>


 <!-- SECTION PORTFOLIO -->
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

<section>
  <div class="section" data-aos="fade-up">
    <div class="section-grid">      
       <div class="section-card" data-aos="zoom-in">
    <h2>Le mie competenze</h2>   
        <ul>
  <li>Poses ed espressioni naturali davanti all’obiettivo</li>
  <li>Adattabilità a diversi stili di abbigliamento</li>
  <li>Partecipazione a shooting fotografici e eventi locali</li>
  <li>Creatività e senso dello stile</li>
</ul>
</div>
   

  <!-- Section Centres d’intérêt -->
    
      <div class="section-card" data-aos="zoom-in">
        <h2>Interessi</h2>     
      <p>Danza, sport, viaggi, arte e moda. 
        Amo scoprire nuove esperienze e imparare continuamente.</p>
      </div>

  <!-- Section Contact -->

      <div class="section-card" data-aos="zoom-in"> 
         <h2>Contattami</h2>    
      <p>Fotografi e agenzie possono contattarmi tramite:</p>
        <ul>
         <a href="https://instagram.com/sanctibene" target="_blank">
        <i class="fab fa-instagram"></i>
      </a>

      <a href="https://t.me/tonprofil" target="_blank">
        <i class="fab fa-telegram"></i>
      </a>

      <a href="https://wa.me/393517724050" target="_blank">
        <i class="fab fa-whatsapp"></i>
      </a>
        </ul>
        </div>
         </div>
  </div>
  </section>

  

<script src="lightbox.js"></script>

<footer class="footer" data-aos="fade-up">
  <div class="footer-container" data-aos="fade-up">
    
    <!-- Destra -->
    <div class="footer-right">
      <p>Email: <a href="mailto:sanctifieemisere1@gmail.com">sanctifieemisere1@gmail.com</a></p>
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
    <p>© 2026 - Tutti i diritti riservati, realizzato da Sagesse Bouetoussa</p>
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
</html>