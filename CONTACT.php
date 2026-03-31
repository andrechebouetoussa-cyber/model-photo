<<<<<<< HEAD
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact - Nom Prénom</title>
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
       font-size: 24PX;
       font-family: 'Times New Roman', Times, serif;
       color: orange;
       margin-left:10PX ;
}

    
      nav h1{ 
  font-size: 24px; 
  font-weight: bold; 
  font-family: 'Playfair Display', serif;
   color:#e91e63;
   margin-bottom: 0;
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


.conteneur {
    max-width: 1100px;
    margin: 80px auto;
     padding: 50px; 
     border-radius: 30px; 
     background: linear-gradient(to right, #4e4ea4, #2a2a4a);
    box-shadow: 0 0 60px rgba(139, 92, 246, 0.2); 
    width: 100%;
    }
    .conteneur h1 {
        text-align: center;
        margin-bottom: 40px;
        color:#e91e63 ;
    }
    .contact-box {
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
    }
   .formulaire {
        flex: 1;
        min-width: 300px;
    }
    .row {
        display: flex;
        gap: 20px;
        width: 30%;
    }
    .field {
        
        display: flex;
        flex-direction: column;
        margin-bottom: 20px;
    }
    .field label {
        margin-bottom: 8px;
        font-weight: bold;
        color: white;
    }
    textarea{
        width: 100%;
        height: 150px;
    }
    .field input, .field select, .field textarea {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 15px;
        font-size: 16px;
        background-color: transparent;
    }
    .field textarea {
        resize: vertical;
        min-height: 100px;
    }
   
    .checkbox {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        color: white;
    }
    .checkbox input {
        margin-right: 10px;
        color: white;
    }
    .buttons {
        display: flex;
        gap: 20px;
    }
    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 20px;
        font-size: 16px;
        cursor: pointer;
    }
    .btn.primary {
        background:  #1e3a8a;
  color:black;
    }
    .btn.primary:hover {
        background-color: #0056b3;
    }
    
   .info {
   
        line-height: 20px;
        border-radius: 8px;
    }
    .info h2 {
        margin-bottom: 20px;
        color:   #e91e63;
    }
    .info p {
        margin-bottom: 15px;
        font-size: 16px;
        color: white;
        font-weight: bold;
    }
    .info i {
        margin-right: 10px;
        
    }
    .socials i {
        font-size: 24px;
        margin-right: 15px;
        cursor: pointer;
    }
    .socials i:hover {
        color: black;
    }
    
.fa-envelope { 
    color: white; 
}
.fa-location-dot { 
    color: white;
 }
.fa-circle-phone {
     color: white;
      }
      
 .info a {
    color:   black;
    text-decoration: none;
}
.info a:hover {
    text-decoration: underline;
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
  
}
.fa-whatsapp{
  color: green;

}
.fa-telegram{
 color: #0088cc; 
  
}
/* ===== RESPONSIVE ===== */
@media (max-width: 880px) {

  /* NAV */
  nav {
    flex-direction: column;
    gap: 10px;
  }
  /* LANGUES */
  .langues {
    position: static;
    margin-top: 10px;
  }

  /* CONTACT */
  .conteneur {
    padding: 20px;
    margin: 40px 10px;
  }

  .contact-box {
    flex-direction: column;
  }

  .row {
    flex-direction: column;
  }

  .field input,
  .field textarea {
    width: 100%;
  }

  textarea {
    height: 120px;
  }

  .buttons {
    flex-direction: column;
  }

  .btn {
    width: 100%;
  }

  /* INFO */
  .info {
    margin-top: 20px;
  }

  /* FOOTER */
  .footer-container {
    flex-direction: column;
    gap: 20px;
  }

  .footer {
    padding: 20px;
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
     li a.active:hover{
        color: #e91e63;
    }
    .menu{
      display: flex;
    }
    .menu.active{
  display: flex;
}
    header{
      position: relative;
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
   margin-bottom: 0;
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
@media (max-width: 880px) {
  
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
  </style>
</head>
<body>

  <!-- NAVIGATION -->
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

  <div class="conteneur" data-aos="fade-up">
    <h1>Contattami</h1>

    <div class="contact-box">

        <form class="formulaire" action="contact.php" method="POST">
            <div class="row">
                <div class="field">
                    <label>Nome completo</label>
                    <input type="text" placeholder="Nom complet*" name="nom" required>
                </div>
                <div class="field">
                    <label>Email</label>
                    <input type="email" placeholder="votre@email.com" name="mail" required>
                </div>
            </div>

            <div class="row">
                <div class="field">
                    <label>Telefono</label>
                    <input type="text" placeholder="votre numéro" name="telephone" required>
                </div>
            </div>

            <div class="field">
               <label>Messaggio</label>
              <textarea placeholder="Message " name="message" required></textarea>
            </div>

            <div class="checkbox">
                <input type="checkbox" id="rgpd" required>
                <label for="rgpd">
                     Accetto che i miei dati vengano utilizzati per contattarmi
                </label>
            </div>
   
            <div class="buttons" data-aos="zoom-in">
                <button type="submit" class="btn primary">Inviami un messaggio</button>
            </div>
        </form>

   <div class="info">
            <h2>Informazioni di contatto</h2>

            <p><i class="fas fa-envelope"></i> <span>Email</span><br> <a href="mailto:sanctifieemisere1@gmail.com">sanctifieemisere1@gmail.com</a></p>
            <p><i class="fas fa-phone"></i> <span>Telefono</span><br> <div ><a href="tel:+39 3517724050">+39 3517724050</a></div></p>
            <p><i class="fas fa-location-dot"></i> <span>Località<br> <div> <a href="">Pisa, Roma</a> </div></p>

            <h2>Reti sociali</h2>
            <div class="socials">
      <a href="https://instagram.com/sanctibene" target="_blank">
     <i class="fab fa-instagram"></i></a>

     <a href="https://t.me/tonprofil" target="_blank">
     <i class="fab fa-telegram"></i></a>

     <a href="https://wa.me/393517724050" target="_blank">
     <i class="fab fa-whatsapp"></i> </a>
            </div>
        </div>

    </div>
  
</div>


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
    duration: 1000, // durée de l’animation en ms
    once: true, // l’animation se fait une seule fois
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact - Nom Prénom</title>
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
       font-size: 24PX;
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

.conteneur {
    max-width: 1100px;
    margin: 80px auto;
     padding: 50px; 
     border-radius: 30px; 
     background: linear-gradient(to right, #4e4ea4, #2a2a4a);
    box-shadow: 0 0 60px rgba(139, 92, 246, 0.2); 
    width: 100%;
    }
    .conteneur h1 {
        text-align: center;
        margin-bottom: 40px;
        color:#e91e63 ;
    }
    .contact-box {
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
    }
   .formulaire {
        flex: 1;
        min-width: 300px;
    }
    .row {
        display: flex;
        gap: 20px;
        width: 30%;
    }
    .field {
        
        display: flex;
        flex-direction: column;
        margin-bottom: 20px;
    }
    .field label {
        margin-bottom: 8px;
        font-weight: bold;
        color: white;
    }
    textarea{
        width: 100%;
        height: 150px;
    }
    .field input, .field select, .field textarea {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 15px;
        font-size: 16px;
        background-color: transparent;
    }
    .field textarea {
        resize: vertical;
        min-height: 100px;
    }
   
    .checkbox {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        color: white;
    }
    .checkbox input {
        margin-right: 10px;
        color: white;
    }
    .buttons {
        display: flex;
        gap: 20px;
    }
    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 20px;
        font-size: 16px;
        cursor: pointer;
    }
    .btn.primary {
        background:  #1e3a8a;
  color:black;
    }
    .btn.primary:hover {
        background-color: #0056b3;
    }
    
   .info {
   
        line-height: 20px;
        border-radius: 8px;
    }
    .info h2 {
        margin-bottom: 20px;
        color:   #e91e63;
    }
    .info p {
        margin-bottom: 15px;
        font-size: 16px;
        color: white;
        font-weight: bold;
    }
    .info i {
        margin-right: 10px;
        
    }
    .socials i {
        font-size: 24px;
        margin-right: 15px;
        cursor: pointer;
    }
    .socials i:hover {
        color: black;
    }
    
.fa-envelope { 
    color: white; 
}
.fa-location-dot { 
    color: white;
 }
.fa-circle-phone {
     color: white;
      }
      
 .info a {
    color:   black;
    text-decoration: none;
}
.info a:hover {
    text-decoration: underline;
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
  
}
.fa-whatsapp{
  color: green;

}
.fa-telegram{
 color: #0088cc; 
  
}
/* ===== MENU MOBILE ===== */
.hamburger {
  display: none;
  font-size: 28px;
  color: white;
  cursor: pointer;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {

  /* NAV */
  nav {
    flex-direction: column;
    gap: 10px;
  }

  .hamburger {
    display: block;
  }

  .menu {
    display: none;
    flex-direction: column;
    width: 100%;
    text-align: center;
    background: #1f1f2e;
  }

  #menu-toggle:checked + .hamburger + .menu {
    display: flex;
  }

  .menu li {
    margin: 10px 0;
  }

  /* LANGUES */
  .langues {
    position: static;
    margin-top: 10px;
  }

  /* CONTACT */
  .conteneur {
    padding: 20px;
    margin: 40px 10px;
  }

  .contact-box {
    flex-direction: column;
  }

  .row {
    flex-direction: column;
  }

  .field input,
  .field textarea {
    width: 100%;
  }

  textarea {
    height: 120px;
  }

  .buttons {
    flex-direction: column;
  }

  .btn {
    width: 100%;
  }

  /* INFO */
  .info {
    margin-top: 20px;
  }

  /* FOOTER */
  .footer-container {
    flex-direction: column;
    gap: 20px;
  }

  .footer {
    padding: 20px;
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

  <!-- NAVIGATION -->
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

  <div class="conteneur" data-aos="fade-up">
    <h1>Contattami</h1>

    <div class="contact-box">

        <form class="formulaire" action="contact.php" method="POST">
            <div class="row">
                <div class="field">
                    <label>Nome completo</label>
                    <input type="text" placeholder="Nom complet*" name="nom" required>
                </div>
                <div class="field">
                    <label>Email</label>
                    <input type="email" placeholder="votre@email.com" name="mail" required>
                </div>
            </div>

            <div class="row">
                <div class="field">
                    <label>Telefono</label>
                    <input type="text" placeholder="votre numéro" name="telephone" required>
                </div>
            </div>

            <div class="field">
               <label>Messaggio</label>
              <textarea placeholder="Message " name="message" required></textarea>
            </div>

            <div class="checkbox">
                <input type="checkbox" id="rgpd" required>
                <label for="rgpd">
                     Accetto che i miei dati vengano utilizzati per contattarmi
                </label>
            </div>
   
            <div class="buttons" data-aos="zoom-in">
                <button type="submit" class="btn primary">Inviami un messaggio</button>
            </div>
        </form>

   <div class="info">
            <h2>Informazioni di contatto</h2>

            <p><i class="fas fa-envelope"></i> <span>Email</span><br> <a href="mailto:sanctifieemisere1@gmail.com">sanctifieemisere1@gmail.com</a></p>
            <p><i class="fas fa-phone"></i> <span>Telefono</span><br> <div ><a href="tel:+39 3517724050">+39 3517724050</a></div></p>
            <p><i class="fas fa-location-dot"></i> <span>Località<br> <div> <a href="">Pisa, Roma</a> </div></p>

            <h2>Reti sociali</h2>
            <div class="socials">
      <a href="https://instagram.com/sanctibene" target="_blank">
     <i class="fab fa-instagram"></i></a>

     <a href="https://t.me/tonprofil" target="_blank">
     <i class="fab fa-telegram"></i></a>

     <a href="https://wa.me/393517724050" target="_blank">
     <i class="fab fa-whatsapp"></i> </a>
            </div>
        </div>

    </div>
  
</div>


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
    duration: 1000, // durée de l’animation en ms
    once: true, // l’animation se fait une seule fois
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