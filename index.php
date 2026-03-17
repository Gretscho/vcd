<?php
// ── Formulaire contact ────────────────────────────────
$mail_sent = false;
$mail_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $nom     = htmlspecialchars(trim($_POST['nom'] ?? ''));
    $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $msg     = htmlspecialchars(trim($_POST['message'] ?? ''));
    if ($nom && $email && $msg && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $to      = 'cornu-vanessa@hotmail.fr';
        $subject = 'Message depuis votre site – ' . $nom;
        $body    = "Nom : $nom\nE-mail : $email\n\nMessage :\n$msg";
        $headers = "From: noreply@cabinet-dietetique-vcornu.fr\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8";
        if (mail($to, $subject, $body, $headers)) {
            $mail_sent = true;
        } else {
            $mail_error = 'Une erreur est survenue. Veuillez me contacter directement par téléphone.';
        }
    } else {
        $mail_error = 'Veuillez remplir tous les champs correctement.';
    }
}

// ── Données dynamiques ────────────────────────────────
$data       = json_decode(file_get_contents(__DIR__ . '/data.json'), true) ?? [];
$ateliers   = $data['ateliers']   ?? [];
$partenaires = $data['partenaires'] ?? [];

// Page active via JS (transmise en query string pour le partage de liens)
$page = $_GET['p'] ?? 'accueil';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

  <!-- ── SEO de base ── -->
  <title>Vanessa CORNU – Diététicienne Nutritionniste | Guémené-Penfao, Nozay, Grand Fougeray</title>
  <meta name="description" content="Vanessa CORNU, diététicienne nutritionniste en Loire-Atlantique et Ille-et-Vilaine. Consultations à Guémené-Penfao, Grand Fougeray, téléconsultation secteur Nozay. Ateliers cuisine, formations nutrition."/>
  <meta name="keywords" content="diététicienne, nutritionniste, Guémené-Penfao, Nozay, Grand Fougeray, Loire-Atlantique, consultation nutrition, atelier cuisine, perte de poids, alimentation équilibrée, diabète, grossesse"/>
  <meta name="author" content="Vanessa CORNU"/>
  <meta name="robots" content="index, follow"/>
  <link rel="canonical" href="https://cabinet-dietetique-vcornu.fr/"/>

  <!-- ── Open Graph (Facebook, LinkedIn) ── -->
  <meta property="og:type" content="website"/>
  <meta property="og:locale" content="fr_FR"/>
  <meta property="og:site_name" content="Vanessa CORNU – Diététicienne Nutritionniste"/>
  <meta property="og:title" content="Vanessa CORNU – Diététicienne Nutritionniste | Guémené-Penfao, Nozay"/>
  <meta property="og:description" content="Consultations nutrition, ateliers cuisine et formations en Loire-Atlantique et Ille-et-Vilaine. Téléconsultation disponible pour le secteur de Nozay."/>
  <meta property="og:image" content="https://cabinet-dietetique-vcornu.fr/logo.png"/>
  <meta property="og:url" content="https://cabinet-dietetique-vcornu.fr/"/>

  <!-- ── Schema.org JSON-LD (fiche professionnel de santé) ── -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Dietitian",
    "name": "Vanessa CORNU",
    "description": "Diététicienne nutritionniste en cabinet libéral depuis 16 ans. Consultations, ateliers cuisine et formations en nutrition.",
    "image": "https://cabinet-dietetique-vcornu.fr/logo.png",
    "url": "https://cabinet-dietetique-vcornu.fr/",
    "telephone": "+33647994131",
    "email": "cornu-vanessa@hotmail.fr",
    "address": [
      {
        "@type": "PostalAddress",
        "streetAddress": "4-6 rue des Rochers",
        "addressLocality": "Guémené-Penfao",
        "postalCode": "44290",
        "addressCountry": "FR"
      },
      {
        "@type": "PostalAddress",
        "streetAddress": "10 rue de la Personne",
        "addressLocality": "Grand Fougeray",
        "postalCode": "35390",
        "addressCountry": "FR"
      }
    ],
    "areaServed": ["Guémené-Penfao", "Grand Fougeray", "Nozay", "Loire-Atlantique", "Ille-et-Vilaine"],
    "priceRange": "€",
    "hasOfferCatalog": {
      "@type": "OfferCatalog",
      "name": "Prestations",
      "itemListElement": [
        {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Consultation diététique"}},
        {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Atelier cuisine du quotidien"}},
        {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Formation nutrition en entreprise"}}
      ]
    }
  }
  </script>

  <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;1,400&family=Source+Sans+3:wght@300;400;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css"/>
</head>
<body>

<!-- ── Navigation ── -->
<nav>
  <!-- Liens desktop -->
  <div class="nav-links" id="nav-links-desktop">
    <div class="nav-item">
      <a href="#" class="active" id="nav-accueil" onclick="go('accueil');return false;">Accueil</a>
    </div>
    <div class="nav-item has-drop">
      <a href="#" id="nav-qui" onclick="go('qui-formation');return false;">Qui suis-je ?</a>
      <div class="dropdown">
        <a href="#" onclick="go('qui-formation');return false;">Installée en cabinet libéral depuis 16 ans</a>
        <a href="#" onclick="go('qui-confiance');return false;">Ils me font confiance</a>
      </div>
    </div>
    <div class="nav-item has-drop">
      <a href="#" id="nav-prestations" onclick="go('prestations-consultations');return false;">Mes prestations</a>
      <div class="dropdown">
        <a href="#" onclick="go('prestations-consultations');return false;">Les consultations</a>
        <a href="#" onclick="go('prestations-ateliers');return false;">Les ateliers cuisine du quotidien</a>
        <a href="#" onclick="go('prestations-formations');return false;">Formations, conférences, échanges</a>
      </div>
    </div>
    <div class="nav-item">
      <a href="#" id="nav-cabinet" onclick="go('cabinet');return false;">Le cabinet de diététique</a>
    </div>
    <div class="nav-item">
      <a href="#" id="nav-contact" onclick="go('contact');return false;">Contact</a>
    </div>
  </div>

  <!-- Hamburger mobile -->
  <button class="hamburger" id="hamburger" aria-label="Menu" onclick="toggleMenu()">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- Menu mobile plein écran -->
<div class="mobile-menu" id="mobile-menu">
  <a href="#" onclick="goMobile('accueil')">Accueil</a>
  <div class="m-group-title">Qui suis-je ?</div>
  <a href="#" class="m-sub" onclick="goMobile('qui-formation')">Mon parcours</a>
  <a href="#" class="m-sub" onclick="goMobile('qui-confiance')">Ils me font confiance</a>
  <div class="m-group-title">Mes prestations</div>
  <a href="#" class="m-sub" onclick="goMobile('prestations-consultations')">Les consultations</a>
  <a href="#" class="m-sub" onclick="goMobile('prestations-ateliers')">Les ateliers cuisine du quotidien</a>
  <a href="#" class="m-sub" onclick="goMobile('prestations-formations')">Formations, conférences, échanges</a>
  <a href="#" onclick="goMobile('cabinet')">Le cabinet de diététique</a>
  <a href="#" onclick="goMobile('contact')">Contact</a>
</div>

<!-- ── Hero ── -->
<div class="hero">
  <img src="logo.png" alt="Diététicienne CORNU Vanessa" class="hero-logo" />
  <div class="hero-text">
    <h1>Vanessa CORNU</h1>
    <h2>Diététicienne</h2>
  </div>
</div>

<!-- ── Wrapper ── -->
<div class="page-wrapper">
<div class="main-card">

  <!-- ════ ACCUEIL ════ -->
  <div id="p-accueil" class="page active">
    <p class="accueil-intro">Je vous reçois en consultation ou en atelier cuisine.<br>Trouver la formule qui vous convient le mieux.</p>
    <?php if (!empty($ateliers)): ?>
    <p class="ateliers-label"><strong>Les prochains ateliers cuisines sont :</strong></p>
    <ul class="ateliers-list">
      <?php foreach($ateliers as $d): ?><li><?=htmlspecialchars($d)?></li><?php endforeach; ?>
    </ul>
    <?php else: ?>
    <p class="ateliers-label">Aucun atelier cuisine prévu pour le moment. Revenez bientôt !</p>
    <?php endif; ?>
    <p class="accueil-note">Plus d'information dans "Mes prestations"</p>
    <div class="accueil-img">
      <img src="accueil.jpg" alt="Manger équilibré – Vanessa CORNU diététicienne" />
    </div>
  </div>

  <!-- ════ QUI – FORMATION ════ -->
  <div id="p-qui-formation" class="page">
    <h1 class="ptitle">Installée en cabinet libéral depuis 16 ans</h1>

    <h2 class="stitle">Mes diplômes :</h2>
    <table class="diplomes-table">
      <tr><td>Brevet de Technicien Supérieur en Diététique</td><td>Bordeaux – 2005</td></tr>
      <tr><td>Licence professionnelle en Promotion de la Santé et Éducation pour la Santé</td><td>Bordeaux – 2006</td></tr>
      <tr><td>Diplôme Universitaire en Nutrition du sujet âgé</td><td>Paris – 2017</td></tr>
    </table>

    <div class="hexagon-wrap">
      
      <div class="hexagon-placeholder"><img src="diplomes.jpg" alt="Diplômes" /></div>
    </div>

    <h2 class="stitle">Mes formations complémentaires :</h2>
    <table class="diplomes-table">
      <tr><td>Éducation thérapeutique</td><td>Rennes – 2009</td></tr>
      <tr><td>Mieux suivre le patient diabétique de type II</td><td>Rennes – 2009</td></tr>
      <tr><td>Éducation thérapeutique du patient dans la maladie</td><td>Rennes – 2010</td></tr>
      <tr><td>Alimentation et précarité</td><td>Nantes – 2011</td></tr>
      <tr><td>Nutrition et démence</td><td>Rennes – 2011</td></tr>
      <tr><td>Troubles de la déglutition et textures modifiées</td><td>Rennes – 2015</td></tr>
      <tr><td>Obésité : prise en charge générale et axe neuro-intestinal</td><td>Nantes – 2017</td></tr>
      <tr><td>Régime pauvre en FODMAPs pour réduire les troubles fonctionnels intestinaux</td><td>Rennes – 2019</td></tr>
      <tr><td>Comprendre et indiquer la nutrition artificielle chez l'adulte en milieu hospitalier</td><td>Strasbourg – 2019</td></tr>
      <tr><td>Micronutrition</td><td>Nantes – 2019-2020</td></tr>
      <tr><td>Les troubles de la déglutition</td><td>Paris – 2022</td></tr>
      <tr><td>Les enjeux de l'alimentation durable</td><td>Paris – 2024</td></tr>
    </table>
  </div>

  <!-- ════ QUI – ILS ME FONT CONFIANCE ════ -->
  <div id="p-qui-confiance" class="page">
    <h1 class="ptitle">Ils me font confiance</h1>
    <p class="confiance-intro">En dehors des consultations en cabinet, je travaille pour diverses structures telles que celles présentées ci-dessous.</p>
    <div class="partenaires-grid">
      <?php foreach($partenaires as $p): ?>
      <div class="partenaire-cell">
        <div class="partenaire-img-wrap">
          <?php if(!empty($p['logo'])): ?>
            <img src="uploads/<?=htmlspecialchars($p['logo'])?>" alt="<?=htmlspecialchars($p['nom'])?>"/>
          <?php else: ?>
            <div class="partenaire-logo-ph">Logo à insérer</div>
          <?php endif; ?>
        </div>
        <p><?=htmlspecialchars($p['nom'])?><br><em><?=htmlspecialchars($p['ville'])?></em></p>
      </div>
      <?php endforeach; ?>
      <?php if(empty($partenaires)): ?><p style="color:#999;font-size:14px;font-style:italic">Aucun partenaire pour l'instant.</p><?php endif; ?>
    </div>
  </div>

  <!-- ════ PRESTATIONS – CONSULTATIONS ════ -->
  <div id="p-prestations-consultations" class="page">
    <h1 class="ptitle">Les consultations</h1>
    <p class="consult-intro">Pour adultes, femmes enceintes ou qui allaitent, enfants, sportifs (en loisir), personnes âgées, …</p>
    <div class="consult-raisons">
      <strong>Parce que :</strong><br>
      - vous vous posez des questions sur la nutrition<br>
      - vous souhaitez prendre soin de votre santé ou de celle de votre entourage<br>
      - on vient de vous diagnostiquer une pathologie en lien avec la nutrition (diabète, cholestérol, crise d'acide urique, …)<br>
      - vous êtes végétarien ou vous souffrez d'une intolérance alimentaire<br>
      - …
    </div>

    <div class="consult-grid">
      <div class="consult-item">
        <div class="consult-item-ph"><img src="equilibrer.jpg" alt="equilibrer-alimentation" /></div>
        <h3>Équilibrer votre alimentation</h3>
        <p>Lors de mes consultations vous trouverez des conseils simples à suivre pour allier plaisir et santé au quotidien, en tenant compte de vos habitudes de vie et de vos contraintes.</p>
      </div>
      <div class="consult-item">
        <div class="consult-item-ph"><img src="perdredupoids.jpg" alt="perdre-du-poids" /></div>
        <h3>Perdre du poids</h3>
        <p>Une perte de poids douce et durable, en apprenant à manger et à s'écouter. Une méthode sans frustration et à l'écoute de vos contraintes du quotidien (travail, famille, …).</p>
      </div>
      <div class="consult-item">
        <div class="consult-item-ph"><img src="croissance.jpg" alt="suivi-croissance" /></div>
        <h3>Suivi de croissance</h3>
        <p>À un âge d'apprentissage et de découverte de nouveaux goûts, donner de bons repères nutritionnels à nos enfants c'est construire leur santé de demain.</p>
      </div>
      <div class="consult-item">
        <div class="consult-item-ph"><img src="grossesse.jpg" alt="suivi-de-grossesse" /></div>
        <h3>Suivi de grossesse, allaitement, diabète gestationnel</h3>
        <p>Tout au long de votre grossesse mais aussi de l'allaitement, une alimentation appropriée vous permet non seulement de couvrir vos besoins nutritionnels mais aussi ceux de votre bébé, et favorise sa croissance harmonieuse.</p>
      </div>
    </div>

    <div class="consult-conclusion">
      Quelque soit votre raison de consulter, ma mission est de vous accompagner dans votre démarche, de vous encourager et de trouver des compromis entre équilibre alimentaire, vie quotidienne et plaisir de la table.
    </div>
  </div>

  <!-- ════ PRESTATIONS – ATELIERS ════ -->
  <div id="p-prestations-ateliers" class="page">
    <h1 class="ptitle">Les ateliers cuisine du quotidien</h1>
    <p class="atelier-lead">Découvrir les principes d'une alimentation équilibrée de manière agréable et ludique.</p>

    <div class="atelier-body">
      <div class="atelier-text">
        <p>Pendant cet atelier vous éplucherez, couperez, assaisonnerez, préparerez sous les conseils avisés d'une diététicienne, un plat + dessert ou une entrée + plat ou deux plats. Tous les participants mettent la main à la pâte.</p>
        <p><strong>Les thèmes possibles :</strong><br>
        - légumineuses<br>
        - légumes oubliés<br>
        - repas sur le pouce<br>
        - zéro gaspillage<br>
        - apéritif dînatoire<br>
        - … (liste non exhaustive)</p>
        <p><strong>Tarif :</strong><br>25 euros l'atelier /personne</p>
        <p><strong>Inscription et renseignements :</strong><br>
        06 47 99 41 31<br>
        cornu-vanessa@hotmail.fr</p>
      </div>
      <div class="atelier-photo">
        <div class="atelier-photo-ph"><img src="ateliers.jpg" alt="ateliers" /></div>
      </div>
    </div>

    <div class="atelier-info-grid">
      <div class="atelier-info-col">
        <h3>Pour qui ?</h3>
        <p>Les ateliers sont ouverts à tous, avec ou sans suivi nutritionnel en cours</p>
      </div>
      <div class="atelier-info-col">
        <h3>Quand ?</h3>
        <p>Un samedi matin par mois, de 10h30 à 12h30</p>
      </div>
      <div class="atelier-info-col">
        <h3>Où ?</h3>
        <p>A la salle Saint Donatien de Conquereuil (au minimum 8 participants – sur inscription)</p>
      </div>
    </div>
  </div>

  <!-- ════ PRESTATIONS – FORMATIONS ════ -->
  <div id="p-prestations-formations" class="page">
    <h1 class="ptitle">Formations, conférences, échanges, …</h1>
    <p class="forma-text">Vous êtes une entreprise, une association, une école, …<br>
    Vous souhaitez organiser une intervention sur le thème de la nutrition.<br>
    Contactez-moi ! Je vous proposerai une prestation adaptée à vos attentes et à votre budget.</p>

    <div class="forma-photo">
      <div class="forma-photo-ph"><img src="formations.jpg" alt="formations" /></div>
    </div>

    <div class="forma-themes">
      <h3>Thèmes couramment abordés</h3>
      <ul>
        <li>Équilibrer son alimentation</li>
        <li>Construire des menus équilibrés au quotidien</li>
        <li>Concevoir des menus équilibrés en collectivité</li>
        <li>Lire les étiquettes d'emballages alimentaires</li>
        <li>Diversifier l'alimentation du jeune enfant</li>
        <li>Bien manger pour bien grandir</li>
        <li>Bien manger pour bien vieillir</li>
        <li>Manger végétarien à la cantine</li>
        <li>Manger moins de viande, tout en mangeant équilibré</li>
        <li>Concilier alimentation et travail en horaires décalés</li>
        <li>… (liste non exhaustive)</li>
      </ul>
    </div>
  </div>

  <!-- ════ CABINET ════ -->
  <div id="p-cabinet" class="page">
    <h1 class="ptitle">Je consulte</h1>
    <div class="cabinet-item">
      <div class="cabinet-photo"><img src="cabinet-guéméné.jpg" alt="Cabinet Guémené-Penfao"/></div>
      <div class="cabinet-info">
        <h3>À la maison médicale de Guémené-Penfao</h3>
        <p>4 - 6 rue des Rochers<br>44290 Guémené-Penfao<br><br>Tel : 06 47 99 41 31<br>cornu-vanessa@hotmail.fr</p>
      </div>
    </div>
    <div class="cabinet-item">
      <div class="cabinet-photo"><img src="cabinet-grand-fougeray.jpg" alt="Cabinet Grand Fougeray"/></div>
      <div class="cabinet-info">
        <h3>À la maison médicale de Grand Fougeray</h3>
        <p>10 rue de la Personne<br>35390 Grand Fougeray<br><br>Tel : 06 47 99 41 31<br>cornu-vanessa@hotmail.fr</p>
      </div>
    </div>
    <div class="cabinet-item">
      <div class="cabinet-photo"><img src="téléconsultations-nozay.jpg" alt="Nozay"/></div>
      <div class="cabinet-info">
        <h3>En téléconsultation pour le secteur de Nozay</h3>
        <p>44170 Nozay<br><br>Tel : 06 47 99 41 31<br>cornu-vanessa@hotmail.fr</p>
      </div>
    </div>
  </div>

  <!-- ════ CONTACT ════ -->
  <div id="p-contact" class="page">
    <p class="contact-intro">Pour prendre rendez-vous ou pour des renseignements, contactez-moi</p>
    <?php if($mail_sent): ?>
      <div class="alert-ok">✅ Votre message a bien été envoyé. Je vous répondrai dans les meilleurs délais.</div>
    <?php elseif($mail_error): ?>
      <div class="alert-err">⚠️ <?=htmlspecialchars($mail_error)?></div>
    <?php endif; ?>
    <div class="contact-methods">
      <p>Par téléphone : <strong>06 47 99 41 31</strong></p>
      <p class="contact-or">OU</p>
      <p>Par e-mail : <a href="mailto:cornu-vanessa@hotmail.fr">cornu-vanessa@hotmail.fr</a></p>
      <p class="contact-or">OU</p>
      <p>Via le formulaire ci-dessous</p>
    </div>
    <form method="POST" action="<?=$_SERVER['PHP_SELF']?>?p=contact" class="contact-form">
      <div class="form-field">
        <label>Nom <span style="color:#c0392b">*</span></label>
        <input type="text" name="nom" value="<?=htmlspecialchars($_POST['nom']??'')?>" required/>
      </div>
      <div class="form-field">
        <label>E-mail <span style="color:#c0392b">*</span></label>
        <input type="email" name="email" value="<?=htmlspecialchars($_POST['email']??'')?>" required/>
      </div>
      <div class="form-field">
        <label>Message <span style="color:#c0392b">*</span></label>
        <textarea name="message" required><?=htmlspecialchars($_POST['message']??'')?></textarea>
      </div>
      <p class="form-note">Notre <a href="#">Politique de confidentialité</a> s'applique.</p>
      <button type="submit" name="contact_submit" class="btn-send">envoyer</button>
      <p class="form-note"><strong>Note :</strong> veuillez remplir les champs marqués d'un <span style="color:#c0392b">*</span>.</p>
    </form>
  </div>

</div><!-- /main-card -->

<!-- ── Sidebar ── -->
<aside class="sidebar">
  <div class="sidebar-box">
    <div class="logo-wrap">
      <img src="logo.png" alt="Diététicienne CORNU Vanessa" />
    </div>
    <div class="logo-sep"></div>
    <div class="sidebar-links">
      <a href="#" onclick="go('cabinet');return false;">Maison médicale de Guémené-Penfao</a>
      <a href="#" onclick="go('cabinet');return false;">Maison médicale de Grand Fougeray</a>
      <a href="#" onclick="go('cabinet');return false;">En téléconsultation pour le secteur de Nozay</a>
    </div>
    <div class="sidebar-contact">06 47 99 41 31<br>cornu-vanessa@hotmail.fr</div>
  </div>
</aside>

</div><!-- /page-wrapper -->

<footer>
  <div class="footer-links">
    <a href="#">Mentions légales</a><span>|</span>
    <a href="#">Politique de confidentialité</a><span>|</span>
    <a href="#">Politique des cookies</a><span>|</span>
    <a href="#">Plan du site</a>
  </div>
  <div>Reproduction interdite &nbsp;<a href="admin.php" class="admin-secret">©</a></div>
</footer>

<script>
const navMap = {
  'accueil':                   'nav-accueil',
  'qui-formation':             'nav-qui',
  'qui-confiance':             'nav-qui',
  'prestations-consultations': 'nav-prestations',
  'prestations-ateliers':      'nav-prestations',
  'prestations-formations':    'nav-prestations',
  'cabinet':                   'nav-cabinet',
  'contact':                   'nav-contact',
};

function go(id) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  const el = document.getElementById('p-' + id);
  if (el) el.classList.add('active');
  document.querySelectorAll('.nav-item > a').forEach(a => a.classList.remove('active'));
  const navEl = document.getElementById(navMap[id]);
  if (navEl) navEl.classList.add('active');
  window.scrollTo({top:0, behavior:'smooth'});
}

function toggleMenu() {
  const menu = document.getElementById('mobile-menu');
  const btn  = document.getElementById('hamburger');
  const open = menu.classList.toggle('open');
  btn.classList.toggle('open', open);
  document.body.style.overflow = open ? 'hidden' : '';
}

function goMobile(id) {
  go(id);
  const menu = document.getElementById('mobile-menu');
  const btn  = document.getElementById('hamburger');
  menu.classList.remove('open');
  btn.classList.remove('open');
  document.body.style.overflow = '';
}

// Fermer le menu si on clique en dehors
document.addEventListener('click', function(e) {
  const menu = document.getElementById('mobile-menu');
  const btn  = document.getElementById('hamburger');
  if (menu.classList.contains('open') && !menu.contains(e.target) && !btn.contains(e.target)) {
    menu.classList.remove('open');
    btn.classList.remove('open');
    document.body.style.overflow = '';
  }
});

// Lire la page depuis l'URL si formulaire contact soumis
const urlPage = new URLSearchParams(window.location.search).get('p');
if (urlPage) go(urlPage);
</script>
</body>
</html>
