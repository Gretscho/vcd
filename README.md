# Site Vanessa CORNU – Instructions de déploiement

## Structure des fichiers
```
/
├── index.php        ← Site public
├── admin.php        ← Interface admin (protégée)
├── data.json        ← Données (ateliers + partenaires)
└── uploads/         ← Logos partenaires (créé automatiquement)
```

## Déploiement sur OVH Mutualisé

1. Uploader les 3 fichiers via FTP (FileZilla ou gestionnaire OVH)
   dans le dossier `www/` ou le dossier dédié au domaine

2. Créer un sous-domaine si besoin (ex: vanessa-cornu.fr)
   via l'espace client OVH → Domaines → Sous-domaines

3. **Changer le mot de passe admin** dans admin.php ligne 9 :
   ```php
   define('ADMIN_PASSWORD', 'votre-mot-de-passe-ici');
   ```

4. Vérifier que le dossier `uploads/` est créable (permissions 755)
   → En général automatique sur OVH mutualisé

## Accès admin
- URL : https://votredomaine.fr/admin.php
- Mot de passe par défaut : vanessa2025 (À CHANGER !)

## Ce que Vanessa peut faire
- ✅ Ajouter / supprimer des dates d'ateliers cuisine
- ✅ Ajouter / supprimer des partenaires (avec ou sans logo)
- ❌ Pas d'accès au code → zéro risque de casse

## Photo de fond hero
Remplacer le fichier `hero.jpg` à la racine du site.
Taille recommandée : 1400 × 400 px
