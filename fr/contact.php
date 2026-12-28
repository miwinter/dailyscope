<?php
// contact.php

// --- CONFIG ---
$recipient = "winter.michel@gmail.com"; // ⇦ remplace par ton adresse
$site_name = "DailyScope.ai";

// --- OUTILS ---
function e($s) { return htmlspecialchars($s ?? "", ENT_QUOTES, "UTF-8"); }
function sanitize_header($s) { return str_replace(["\r", "\n"], "", trim($s ?? "")); }

function render_page($title, $inner_html) {
  // Page complète qui reprend l’allure du site
  $includes = <<<'EOT'
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/png" href="/assets/images/dailyscope-favicon.png">
<link href="/assets/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/fontawesome-5.15.4.min.css">
<link href="/assets/css/style.css" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/owl.carousel.min.css">
<link rel="stylesheet" href="/assets/css/owl.theme.default.min.css">

<meta name="description"
      content="DailyScope.ai analyse automatiquement les actualités mondiales pour mettre en lumière les pays et thèmes les plus couverts.">
<meta property="og:title" content="DailyScope.ai — Today’s global news signals">
<meta property="og:description"
      content="DailyScope.ai analyse automatiquement les actualités mondiales pour mettre en lumière les pays et thèmes les plus couverts.">
<meta property="og:image" content="https://www.dailyscope.ai/assets/images/dailyscope-carte.jpg">
<meta property="og:url" content="https://www.dailyscope.ai/fr/contact.php">
<meta property="og:type" content="website">
<meta property="og:site_name" content="DailyScope.ai">
<link rel="canonical" href="https://www.dailyscope.ai/fr/contact.php">

<script>
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
        page_lang: 'fr',
        page_type: 'contact_processing',
        
        
        
});
    (function(w,d,s,l,i){
        w[l]=w[l]||[];
        w[l].push({'gtm.start': new Date().getTime(), event:'gtm.js'});
        var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),
            dl=l!='dataLayer'?'&l='+l:'';
        j.async=true;
        j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;
        f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-KL7V4FQH');
</script>
EOT;

  $header = <<<'EOT'
  <header>  
  <div class="middle-section py-2" style="background-color:#244855;">
      <div class="container">
        <div class="row row-cols-1 row-cols-lg-3 align-items-center">
            <div class="col order-3 order-lg-1"><!-- vide --></div>
             <div class="col order-1 order-lg-2 d-flex justify-content-center align-items-center">
                <a href="/fr/" class="logo d-table"><img src="/assets/images/logo-3-50.jpg" alt="logo"></a>
            </div>
            <div class="col d-flex justify-content-end align-items-center align-self-start order-2 order-lg-3">
              <a href="https://www.facebook.com/profile.php?id=61596516433562" class="d-inline-flex align-items-center justify-content-center me-2" style="width:36px;height:36px;border:1px solid rgba(255,255,255,.65);border-radius:50%;color:#fff;text-decoration:none;" target="_blank" rel="noopener noreferrer" aria-label="DailyScope.ai sur Facebook (nouvel onglet)" title="Facebook"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="16" height="24" fill="currentColor" aria-hidden="true" focusable="false"><!-- Font Awesome Free 5.15.4 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) --><path d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z"/></svg></a>
              <a href="https://www.linkedin.com/company/dailyscope-ai/" class="d-inline-flex align-items-center justify-content-center me-2" style="width:36px;height:36px;border:1px solid rgba(255,255,255,.65);border-radius:50%;color:#fff;text-decoration:none;" target="_blank" rel="noopener noreferrer" aria-label="DailyScope.ai sur LinkedIn (nouvel onglet)" title="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="20" height="24" fill="currentColor" aria-hidden="true" focusable="false"><!-- Font Awesome Free 5.15.4 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) --><path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"/></svg></a>
              <a href="https://x.com/dailscopeai" class="d-inline-flex align-items-center justify-content-center me-2" style="width:36px;height:36px;border:1px solid rgba(255,255,255,.65);border-radius:50%;color:#fff;text-decoration:none;" target="_blank" rel="noopener noreferrer" aria-label="DailyScope.ai sur X (nouvel onglet)" title="X"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="20" height="24" fill="currentColor" aria-hidden="true" focusable="false"><!-- Font Awesome Free by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) --><path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.8 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"/></svg></a>
              <a id="lang-switch" href="#"><img src="/assets/images/flags/gbr.svg" style="width: 24px;height: 16px;object-fit: cover;border-radius: 2px;border: 1px solid #ddd;vertical-align: middle;" alt="English" title="English" class="flag-icon"></a>
              <script>
                const currentUrl = window.location.href;
                const englishUrl = currentUrl.replace('/fr', '/en');
                document.getElementById('lang-switch').setAttribute('href', englishUrl);
              </script>                 
            </div>
        </div>
      </div>

  </div>
</header>

<div class="main-menu">
  <nav class="navbar navbar-expand-lg navbar-light">

    <div id="menu-id">
      <div class="container">
        <a class="navbar-brand d-block d-none" href="/fr/">Navbar</a>
        <button class="navbar-toggler float-start" type="button" data-bs-toggle="offcanvas" href="#mobilemenu" role="button" aria-controls="offcanvasExample">
          <span>
            <i class="fas fa-bars"></i>
          </span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="/fr/">Actus</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="/fr/2026-12-28/country_counts.html">Pays</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="/fr/2026-12-28/labels.html">Thèmes</a>
            </li>
            
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="/fr/2026-12-28/c1.html">Focus : États-Unis</a>
            </li>
            
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="/fr/about.html">A Propos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="/fr/contact.html">Contact</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/fr/archives">Archives</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>
</div>
EOT;

  $footer = <<<'EOT'
   <footer class="mt-5">
  <div class="container">
     <div class="row">
           <div class="left-footer">
              <p class="text-center"> 2025-2026 © DailyScope.ai |
                <a href="/fr/privacy.html">Politique de confidentialité</a> |
                <a href="/fr/terms.html">Mentions légales</a> |
                <a href="https://www.facebook.com/profile.php?id=61596516433562" target="_blank" rel="noopener noreferrer" aria-label="DailyScope.ai sur Facebook (nouvel onglet)">Facebook</a>
              </p>
           </div>
     </div>
  </div>
</footer>


<!-- mobile menu -->

<div class="offcanvas offcanvas-start" tabindex="-1" id="mobilemenu" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fermer"></button>
  </div>
  <div class="offcanvas-body">
    <div class="head-contact">
      <a href="/fr/" class="logo-side">
      <img src="/assets/images/logo-3-50.png" alt="logo">
      </a>
      
      <div class="mobile-menu-sec mt-3">
         <ul class="list-unstyled">
            <li>
               <a href="/fr/">Actus </a>
            </li>
            <li>
              <a href="/fr/2026-12-28/country_counts.html">Pays</a>
            </li>
            <li>
              <a href="/fr/2026-12-28/labels.html">Thèmes</a>
            </li>
            <li>
              
              <a href="/fr/2026-12-28/c1.html">Focus : États-Unis</a>
              
            </li>
            <li>
              <a href="/fr/about.html">A Propos</a>
            </li>
            <li>
              <a href="/fr/contact.html">Contact</a>
            </li>
            <li>
              <a href="/fr/archives">Archives</a>
            </li>
         </ul>
      </div>
   </div>
  </div>
</div>

<script src="/assets/js/bootstrap.bundle.min.js"></script>
EOT;

  echo '
<!DOCTYPE html>
<html lang="en">
<head>
<title>DailyScope.ai - Contact</title>
'.$includes.'
</head>
<body>
'.$header.'
  <!-- Contenu -->
  <main class="conatct-page py-5">
    <div class="container" style="max-width: 860px;">
      '.$inner_html.'
    </div>
  </main>
'.$footer.'
</body>
</html>';
exit;
}

// --- TRAITEMENT UNIQUEMENT EN POST ---
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  render_page("Contact", '<div class="alert alert-warning" role="alert">
    Accès direct à cette page. Veuillez utiliser le formulaire de contact.
  </div>');
}

// --- ANTI-SPAM HONEYPOT ---
if (!empty($_POST['company'])) {
  render_page("Contact", '<div class="alert alert-danger" role="alert">
    Erreur : tentative de spam détectée.
  </div>');
}

// --- RÉCUPÉRATION DES CHAMPS ---
$email            = trim($_POST['email'] ?? "");
$subject          = trim($_POST['subject'] ?? "");
$message          = trim($_POST['message'] ?? "");
$captcha_answer   = trim($_POST['captcha_answer'] ?? "");
$captcha_expected = trim($_POST['captcha_expected'] ?? "");

// --- VALIDATIONS ---
$errors = [];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $errors[] = "Adresse email invalide.";
}
if ($subject === "" || $message === "") {
  $errors[] = "Sujet et message sont obligatoires.";
}
if ($captcha_answer === "" || $captcha_answer !== $captcha_expected) {
  $errors[] = "Captcha incorrect.";
}

if ($errors) {
  $lis = "";
  foreach ($errors as $e) { $lis .= "<li>".e($e)."</li>"; }
  render_page("Contact — Erreur", '<div class="alert alert-danger" role="alert">
    <h4 class="alert-heading">Erreur lors de l\'envoi du message</h4>
    <ul class="mb-0">'.$lis.'</ul>
  </div>');
}

// --- ENVOI EMAIL ---
$clean_subject = sanitize_header($subject);
$clean_email   = sanitize_header($email);

$headers  = "From: contact@dailyscope.ai\r\n";
$headers .= "Reply-To: ".$clean_email."\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";

$body  = "Message envoyé depuis le site ".$site_name."\n";
$body .= "---------------------------------------\n";
$body .= "Email expéditeur : ".$clean_email."\n";
$body .= "Sujet : ".$clean_subject."\n";
$body .= "---------------------------------------\n";
$body .= $message."\n";

$ok = @mail($recipient, "[Contact] ".$clean_subject, $body, $headers);

if ($ok) {
  render_page("Contact — Merci", '<div class="alert alert-success" role="alert">
    <h4 class="alert-heading">Merci !</h4>
    <p class="mb-0">Votre message a bien été envoyé. Nous vous répondrons rapidement.</p>
  </div>');
} else {
  render_page("Contact — Erreur technique", '<div class="alert alert-danger" role="alert">
    <h4 class="alert-heading">Erreur technique</h4>
    <p class="mb-0">Le message n’a pas pu être envoyé. Veuillez réessayer plus tard.</p>
  </div>');
}

?>