# Système visuel CultPeak

Phase 10 introduit une direction sombre, cinématographique et orientée découverte, sans modifier le modèle MVC ni les règles métier.

- **Couleurs** : fond `#0d0d0d`, panneaux `#171717`, lignes discrètes `white/10`, texte chaud `#f4f1eb`, texte secondaire `#a6a19a`, accent or `#d7a84f`.
- **Typographie** : police système sans dépendance distante, titres fortement contrastés et tracking resserré pour les pages de découverte.
- **Composants** : `.cp-shell`, `.cp-panel`, `.cp-card`, `.cp-button`, `.cp-button-ghost`, `.cp-input` et `.cp-eyebrow` sont définis dans `resources/css/app.css`.
- **Navigation** : `resources/views/partials/navbar.blade.php` conserve les routes nommées et ajoute un menu mobile accessible avec `resources/js/app.js`.
- **Média** : les affiches conservent un ratio portrait, les albums et produits un ratio carré, avec `loading="lazy"` et un fallback explicite.
- **Accessibilité** : contrastes renforcés, focus rings sur les contrôles, texte alternatif et navigation clavier native.

Le redesign est volontairement limité à la présentation : formulaires, méthodes HTTP, autorisations, contrôleurs, services, schéma et routes existantes sont conservés.
