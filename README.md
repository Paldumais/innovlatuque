# InnovLaTuque 4.4.0

Thème classique pour WordPress 5.8+ et PHP 7.4+. Vérifié sur WordPress 6.8.3 et PHP 8.4 avec SQLite. Le CSS compilé, la police et les illustrations sont inclus. Le serveur WordPress n’a besoin ni de Node.js ni de services externes pour afficher le thème.

![Accueil du thème avec des articles de démonstration](screenshot.png)

## Installation et mise à jour

1. Sauvegarder les fichiers et la base de données. Essayer la mise à jour en préproduction. Conserver le nom de dossier actuel du thème pour retrouver ses réglages.
2. Pour une nouvelle installation, placer les fichiers du thème dans `wp-content/themes/innovlatuquetheme/`. Les fichiers `style.css` et `index.php` doivent se trouver directement à ce niveau. La commande ci-dessous produit un ZIP pour **Apparence → Thèmes** à partir du dernier commit local.
3. Activer le thème. Sous **Réglages → Lecture**, choisir les derniers articles ou une page statique et une page distincte pour le blogue. La page statique affiche son contenu et les trois derniers articles. Le blogue affiche jusqu’à quatre articles dans un carrousel, puis une grille. Les articles épinglés passent en premier avant le calcul des pages.
4. Assigner le **Menu principal** dans **Apparence → Menus**. En l’absence de menu, des liens vers l’accueil, la une et le blogue éventuel apparaissent. L’ancre `#features` mène aux actualités de l’accueil. Le logo et les quatre zones de pied de page utilisent les réglages de WordPress.

```sh
git archive --format=zip --output=../innovlatuquetheme.zip --prefix=innovlatuquetheme/ HEAD -- ':(top,glob)*.php' style.css assets template-parts screenshot.png LICENSE
```

Le sélecteur FR/EN traduit les libellés du thème dans `assets/js/translations.json`. Les articles, les menus personnalisés et les messages de WordPress conservent leur langue. Le mode sombre suit le système jusqu’au premier choix dans l’en-tête. Le carrousel défile au toucher, au clavier ou avec les flèches et respecte la préférence de réduction des animations. Les images à la une de WordPress priment sur les illustrations de remplacement.

## Extension Gemini facultative 1.1.0

Le thème fonctionne seul. Pour utiliser l’assistant, copier `companion/innovlatuque-gemini.php` dans `wp-content/plugins/innovlatuque-gemini.php` et activer **InnovLaTuque Gemini**. **Lors d’une mise à jour, remplacer séparément le fichier de l’extension active** pour bénéficier de la limitation des appels.

Configurer la variable d’environnement `INNOVLATUQUE_GEMINI_API_KEY` chez l’hébergeur, puis ajouter cette ligne dans `wp-config.php` avant le chargement de WordPress. Ne jamais versionner une clé.

```php
define( 'INNOVLATUQUE_GEMINI_API_KEY', (string) getenv( 'INNOVLATUQUE_GEMINI_API_KEY' ) );
```

Une constante vide désactive l’assistant. Si elle est absente, l’extension reste compatible avec le réglage historique `gemini_api_key` du thème actif. Le champ de saisie dans le personnalisateur a été retiré. Une ancienne clé reste en clair dans la base tant qu’elle n’a pas été supprimée. Après vérification de la nouvelle clé côté serveur, retirer l’ancienne avec `wp theme mod remove gemini_api_key` sur le thème concerné et révoquer l’ancienne clé chez le fournisseur.

Le modèle par défaut est `gemini-3.1-flash-lite`. La constante facultative `INNOVLATUQUE_GEMINI_MODEL` accepte un autre identifiant compatible avec `generateContent`.

- Seuls les comptes connectés ayant la capacité `edit_posts` voient les outils sur l’accueil. Exclure les sessions connectées du cache de page.
- Le point d’accès `POST /innovlatuque/v1/generate` vérifie la capacité et le nonce REST. Les deux outils partagent une limite de **5 appels par compte et par site sur 60 secondes**, à partir du premier appel. Le filtre `innovlatuque_gemini_requests_per_minute` permet d’ajuster la limite. Une requête refusée reçoit le statut 429 et l’en-tête `Retry-After`.
- Chaque tentative transmise à Google compte, même en cas d’erreur. Une option non préchargée par compte utilisateur conserve seulement l’échéance et le compteur. Les réponses contenant du texte généré portent la directive `no-store`.
- Chaque demande transmet jusqu’à 2 000 caractères à Google et peut entraîner des frais. Configurer aussi les quotas du fournisseur. L’assistant propose des idées ou reformule un brouillon sans enregistrer ni soumettre de projet.

## Vérifications

Après modification de `assets/css/source.css` ou des classes Tailwind, reconstruire et versionner `assets/css/theme.min.css`. Le fichier `style.css` contient les métadonnées WordPress. Le sélecteur PostCSS de l’extension Typography est fixé à la version 6.1.6 pour corriger [GHSA-rj75-hqrm-r3gf](https://github.com/advisories/GHSA-rj75-hqrm-r3gf).

```sh
npm ci
npm run check
npm run build
npm audit
git ls-files -z '*.php' | xargs -0 -n 1 php -l
```

Depuis la racine du thème, utiliser WP-CLI sur un site de test avec au moins six articles publiés. Pour le test Gemini, activer l’extension sans constante de clé dans `wp-config.php`, laisser la limite par défaut et remplacer `LOGIN` par un compte ayant la capacité `edit_posts`. Les 15 scénarios utilisent une clé fictive et des appels HTTP simulés. Le test isole temporairement le compteur dans une transaction, puis l’annule. Utiliser une base transactionnelle.

```sh
wp eval-file tests/blog.php
wp eval-file tests/gemini.php --user=LOGIN
```

- Vérifier l’accueil, le blogue et sa deuxième page avec un ancien article épinglé. Chaque article doit apparaître une seule fois. Vérifier une archive, une recherche sans résultat et une page inexistante.
- Sur mobile, tester le menu et la recherche au clavier, Échap et le changement de langue. Recharger après avoir activé le mode sombre.
- Vérifier que les formulaires de rédaction sont absents en navigation privée. Désactiver le débogage en production.

## Retour arrière

Désactiver l’extension pour couper les appels à Google. Restaurer les fichiers sauvegardés du thème et de l’extension, puis purger le cache de page. Aucune migration de schéma n’est requise.

La police DM Sans provient de `@fontsource-variable/dm-sans` 5.3.1, jeu latin, graisses 400 à 850. Voir [la licence OFL](assets/fonts/OFL.txt) et [la licence Tailwind CSS](assets/css/LICENSE.tailwindcss).

Une création de [Pierre-Alexandre](https://pxlbase.com).
