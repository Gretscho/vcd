<?php
session_start();

define('ADMIN_PASSWORD', 'vanessa2025'); // ← À CHANGER
define('DATA_FILE', __DIR__ . '/data.json');
define('UPLOAD_DIR', __DIR__ . '/uploads/');

function readData(): array {
    if (!file_exists(DATA_FILE)) return ['ateliers'=>[],'partenaires'=>[]];
    return json_decode(file_get_contents(DATA_FILE), true) ?? ['ateliers'=>[],'partenaires'=>[]];
}
function saveData(array $d): void {
    file_put_contents(DATA_FILE, json_encode($d, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
}

$error = '';
if (isset($_POST['password'])) {
    if ($_POST['password'] === ADMIN_PASSWORD) $_SESSION['admin'] = true;
    else $error = 'Mot de passe incorrect.';
}
if (isset($_GET['logout'])) { session_destroy(); header('Location: admin.php'); exit; }

$message = '';
if (isset($_SESSION['admin'])) {
    $data = readData();

    // Ajouter atelier
    if (($_POST['action']??'') === 'add_atelier') {
        $v = trim($_POST['date_atelier']??'');
        if ($v) { $data['ateliers'][] = $v; saveData($data); $message = 'Date ajoutée.'; }
    }
    // Supprimer atelier
    if (($_POST['action']??'') === 'delete_atelier') {
        array_splice($data['ateliers'], (int)$_POST['index'], 1);
        saveData($data); $message = 'Date supprimée.';
    }
    // Ajouter partenaire
    if (($_POST['action']??'') === 'add_partenaire') {
        $nom   = trim($_POST['nom_partenaire']??'');
        $ville = trim($_POST['ville_partenaire']??'');
        $logo  = '';
        if (!empty($_FILES['logo']['name'])) {
            if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
            $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif','svg','webp'])) {
                $logo = uniqid('logo_').'.'.$ext;
                move_uploaded_file($_FILES['logo']['tmp_name'], UPLOAD_DIR.$logo);
            }
        }
        if ($nom) { $data['partenaires'][] = ['nom'=>$nom,'ville'=>$ville,'logo'=>$logo]; saveData($data); $message = 'Partenaire ajouté.'; }
    }
    // Supprimer partenaire
    if (($_POST['action']??'') === 'delete_partenaire') {
        $i = (int)$_POST['index'];
        $l = $data['partenaires'][$i]['logo']??'';
        if ($l && file_exists(UPLOAD_DIR.$l)) unlink(UPLOAD_DIR.$l);
        array_splice($data['partenaires'], $i, 1);
        saveData($data); $message = 'Partenaire supprimé.';
    }
    $data = readData();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Admin – Vanessa CORNU</title>
<style>
  :root{--bx:#7a1a1a;--bxl:#9b2a2a;--bg:#f4f2ef;--w:#fff;--bd:#ddd;--tx:#1a1a1a;--tl:#666;--gn:#2a7a2a;--rd:#c0392b;--sh:0 2px 12px rgba(0,0,0,.08)}
  *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
  body{font-family:system-ui,sans-serif;background:var(--bg);color:var(--tx);min-height:100vh}

  /* Login */
  .login-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center}
  .login-card{background:var(--w);padding:40px 44px;box-shadow:var(--sh);width:100%;max-width:360px;text-align:center}
  .login-card h1{font-size:1.3rem;color:var(--bx);margin-bottom:6px}
  .login-card p{font-size:13px;color:var(--tl);margin-bottom:24px}
  .login-card input[type=password]{width:100%;padding:10px 12px;border:1px solid var(--bd);font-size:15px;margin-bottom:14px;outline:none}
  .login-card input[type=password]:focus{border-color:var(--bx)}
  .error{color:var(--rd);font-size:13px;margin-top:10px}

  /* Layout admin */
  .admin-header{background:var(--bx);color:#fff;padding:0 32px;display:flex;align-items:center;justify-content:space-between;height:52px}
  .admin-header h1{font-size:1.05rem;font-weight:600}
  .admin-header a{color:rgba(255,255,255,.75);font-size:13px;text-decoration:none}
  .admin-header a:hover{color:#fff}
  .admin-body{max-width:820px;margin:36px auto 60px;padding:0 20px;display:flex;flex-direction:column;gap:28px}

  .card{background:var(--w);box-shadow:var(--sh);padding:28px 32px}
  .card h2{font-size:1.05rem;font-weight:700;margin-bottom:4px;color:var(--bx);display:flex;align-items:center;gap:8px}
  .card-desc{font-size:13px;color:var(--tl);margin-bottom:20px}

  /* Boutons */
  .btn{display:inline-block;padding:9px 22px;background:var(--bx);color:#fff;border:none;font-size:13.5px;cursor:pointer;font-family:inherit;border-radius:2px}
  .btn:hover{background:var(--bxl)}
  .btn-red{background:var(--rd)}
  .btn-red:hover{background:#a93226}
  .btn-sm{padding:5px 12px;font-size:12.5px}

  /* Liste items */
  .item-list{list-style:none;display:flex;flex-direction:column;gap:10px;margin-bottom:20px}
  .item-list li{display:flex;align-items:center;gap:12px;background:#faf9f7;border:1px solid var(--bd);padding:10px 14px}
  .item-text{flex:1;font-size:14px}
  .item-ville{font-size:12px;color:var(--tl);font-style:italic}
  .item-logo{width:60px;height:40px;object-fit:contain;border-radius:2px;flex-shrink:0}
  .logo-ph{width:60px;height:40px;background:#e8e4de;border-radius:2px;display:flex;align-items:center;justify-content:center;font-size:10px;color:#999;text-align:center;flex-shrink:0}
  .empty{font-size:13px;color:var(--tl);font-style:italic;margin-bottom:16px}

  /* Formulaire ajout */
  .add-form{background:#faf9f7;border:1px solid var(--bd);padding:16px 18px}
  .add-form h3{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--tl);margin-bottom:12px}
  .fields{display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap}
  .fg{display:flex;flex-direction:column;gap:5px;flex:1;min-width:160px}
  .fg label{font-size:11.5px;font-weight:700;color:var(--tl);text-transform:uppercase;letter-spacing:.04em}
  .fg input[type=text],.fg input[type=file]{padding:8px 10px;border:1px solid var(--bd);font-size:13.5px;font-family:inherit;background:#fff;outline:none}
  .fg input:focus{border-color:var(--bx)}

  /* Flash */
  .flash{background:#e8f5e9;border-left:4px solid var(--gn);padding:10px 14px;font-size:14px;color:var(--gn);margin-bottom:4px}
  .back-link{font-size:13px;color:var(--bx);text-decoration:none}
  .back-link:hover{text-decoration:underline}

  /* Grille preview partenaires */
  .preview-note{font-size:12px;color:var(--tl);margin-bottom:10px;font-style:italic}

  @media(max-width:600px){.card{padding:18px 14px}.fields{flex-direction:column}}
</style>
</head>
<body>

<?php if(!isset($_SESSION['admin'])): ?>
<div class="login-wrap">
  <div class="login-card">
    <h1>🥗 Espace administration</h1>
    <p>Vanessa CORNU – Diététicienne</p>
    <form method="POST">
      <input type="password" name="password" placeholder="Mot de passe" autofocus/>
      <button type="submit" class="btn" style="width:100%">Se connecter</button>
    </form>
    <?php if($error): ?><p class="error"><?=htmlspecialchars($error)?></p><?php endif; ?>
  </div>
</div>

<?php else: ?>
<div class="admin-header">
  <h1>🥗 Administration – Vanessa CORNU</h1>
  <a href="admin.php?logout=1">Déconnexion</a>
</div>

<div class="admin-body">

  <?php if($message): ?><div class="flash">✅ <?=htmlspecialchars($message)?></div><?php endif; ?>
  <a href="index.php" class="back-link">← Voir le site</a>

  <!-- ── Ateliers cuisine ── -->
  <div class="card">
    <h2>📅 Ateliers cuisine – dates à venir</h2>
    <p class="card-desc">Ces dates apparaissent sur la page d'accueil du site, en rouge.</p>

    <?php if(empty($data['ateliers'])): ?>
      <p class="empty">Aucune date pour l'instant.</p>
    <?php else: ?>
      <ul class="item-list">
        <?php foreach($data['ateliers'] as $i=>$d): ?>
        <li>
          <span class="item-text">📌 <?=htmlspecialchars($d)?></span>
          <form method="POST" onsubmit="return confirm('Supprimer cette date ?')">
            <input type="hidden" name="action" value="delete_atelier"/>
            <input type="hidden" name="index" value="<?=$i?>"/>
            <button type="submit" class="btn btn-red btn-sm">Supprimer</button>
          </form>
        </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <div class="add-form">
      <h3>Ajouter une date</h3>
      <form method="POST">
        <input type="hidden" name="action" value="add_atelier"/>
        <div class="fields">
          <div class="fg">
            <label>Texte affiché sur le site</label>
            <input type="text" name="date_atelier" placeholder="ex : le samedi 20 septembre 2025"/>
          </div>
          <button type="submit" class="btn">Ajouter</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ── Ils me font confiance ── -->
  <div class="card">
    <h2>🤝 Ils me font confiance – partenaires</h2>
    <p class="card-desc">Ces logos apparaissent en grille 3 colonnes sur la page "Ils me font confiance". Vous pouvez ajouter un logo (image) ou laisser vide, seul le nom sera affiché.</p>

    <?php if(empty($data['partenaires'])): ?>
      <p class="empty">Aucun partenaire pour l'instant.</p>
    <?php else: ?>
      <ul class="item-list">
        <?php foreach($data['partenaires'] as $i=>$p): ?>
        <li>
          <?php if(!empty($p['logo'])): ?>
            <img src="uploads/<?=htmlspecialchars($p['logo'])?>" class="item-logo" alt="logo"/>
          <?php else: ?>
            <div class="logo-ph">Pas de<br>logo</div>
          <?php endif; ?>
          <span class="item-text">
            <strong><?=htmlspecialchars($p['nom'])?></strong>
            <?php if(!empty($p['ville'])): ?><br><span class="item-ville"><?=htmlspecialchars($p['ville'])?></span><?php endif; ?>
          </span>
          <form method="POST" onsubmit="return confirm('Supprimer ce partenaire ?')">
            <input type="hidden" name="action" value="delete_partenaire"/>
            <input type="hidden" name="index" value="<?=$i?>"/>
            <button type="submit" class="btn btn-red btn-sm">Supprimer</button>
          </form>
        </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <div class="add-form">
      <h3>Ajouter un partenaire</h3>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add_partenaire"/>
        <div class="fields">
          <div class="fg">
            <label>Nom du partenaire *</label>
            <input type="text" name="nom_partenaire" placeholder="ex : Centre Hospitalier de Nozay"/>
          </div>
          <div class="fg">
            <label>Ville / département</label>
            <input type="text" name="ville_partenaire" placeholder="ex : Nozay (44)"/>
          </div>
          <div class="fg">
            <label>Logo (optionnel)</label>
            <input type="file" name="logo" accept="image/*"/>
          </div>
          <button type="submit" class="btn">Ajouter</button>
        </div>
      </form>
    </div>
  </div>

</div>
<?php endif; ?>
</body>
</html>
