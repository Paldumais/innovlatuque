# InnovLaTuque 4.3.0

Thème classique pour WordPress 5.8+ et PHP 7.4+. Vérifié sur WordPress 6.8.3 et PHP 8.4 avec SQLite. Le CSS compilé est fourni. Le serveur WordPress n’a besoin ni de Node.js ni de services externes pour afficher le thème.

## Installation en préproduction

1. Sauvegarder le dossier du thème actuel et la base de données. Conserver son nom de dossier lors d’une mise à jour pour retrouver les réglages associés au thème.
2. Pour une nouvelle installation, placer le contenu du dépôt dans `wp-content/themes/innovlatuquetheme/`. Les fichiers `style.css` et `index.php` doivent se trouver directement à ce niveau. Pour le téléversement dans **Apparence → Thèmes**, compresser ce dossier en ZIP. Exclure `.git` et `node_modules`.
3. Activer le thème. Sous **Réglages → Lecture**, choisir les derniers articles ou une page statique et une page distincte pour le blogue. La page statique affiche son contenu et les trois derniers articles. Le blogue présente jusqu’à quatre articles du premier lot dans un carrousel et les autres en grille.
4. Assigner le **Menu Principal** dans **Apparence → Menus**. L’ancre `#features` mène aux actualités de l’accueil. Le logo et les quatre zones de pied de page utilisent les réglages de WordPress.

Le sélecteur FR/EN traduit les libellés du thème dans `assets/js/translations.json`. Les articles, les menus et les messages de WordPress conservent leur langue. Le mode sombre suit le système jusqu’au premier choix dans le pied de page.

## Extension Gemini facultative

Le thème fonctionne sans l’extension. Aucun répertoire d’organisations ni planificateur d’aventures n’est fourni dans ce dépôt.

1. Copier `companion/innovlatuque-gemini.php` dans `wp-content/plugins/innovlatuque-gemini.php` et activer **InnovLaTuque Gemini**. Mettre cette copie à jour séparément du thème.
2. Configurer la variable d’environnement `INNOVLATUQUE_GEMINI_API_KEY` chez l’hébergeur, puis ajouter la ligne suivante dans `wp-config.php` avant le chargement de WordPress. Ne jamais versionner une clé.

```php
// wp-config.php
define( 'INNOVLATUQUE_GEMINI_API_KEY', (string) getenv( 'INNOVLATUQUE_GEMINI_API_KEY' ) );
```

Si la constante est absente, l’extension utilise le réglage historique `gemini_api_key` du thème actif, modifiable sous **Apparence → Personnaliser → Paramètres InnovLaTuque** par un administrateur. Cette valeur est stockée en clair dans la base. Une constante vide désactive l’assistant. Le modèle par défaut est `gemini-3.1-flash-lite`. La constante facultative `INNOVLATUQUE_GEMINI_MODEL` permet de choisir un autre identifiant compatible avec `generateContent`.

Seuls les comptes connectés ayant la capacité `edit_posts` voient les outils sur l’accueil. Exclure les sessions connectées du cache de page. Le point d’accès `POST /innovlatuque/v1/generate` vérifie la capacité et le nonce REST. Chaque demande transmet jusqu’à 2 000 caractères à Google et peut entraîner des frais. Configurer les quotas chez le fournisseur. L’assistant génère des idées ou reformule un brouillon, sans enregistrer ni soumettre de projet.

## Vérifications

- Vérifier l’accueil, le blogue et sa deuxième page avec un article épinglé. Chaque article doit apparaître une seule fois. Vérifier aussi une archive, une recherche sans résultat et une page inexistante.
- Sur mobile, tester le menu au clavier, Échap et le changement de langue. Recharger après avoir activé le mode sombre.
- Vérifier que les formulaires sont absents en navigation privée et que les ressources locales répondent sans erreur. Sur le site de test, examiner `wp-content/debug.log` si la journalisation est activée. Désactiver le débogage en production.

**Lecture seule** — depuis la racine du thème, avec WP-CLI. Pour le dernier test, activer l’extension sur un site de test sans constante de clé et remplacer `LOGIN` par un compte ayant la capacité `edit_posts`. Les dix scénarios utilisent une clé fictive et des réponses HTTP simulées.

```sh
# wp-content/themes/innovlatuquetheme/
wp core version
wp theme list --skip-update-check
wp eval-file tests/gemini.php --user=LOGIN
```

**Modifie les fichiers locaux** — après modification des classes Tailwind, reconstruire le CSS depuis la racine du dépôt et versionner `assets/css/theme.min.css`.

```sh
# wp-content/themes/innovlatuquetheme/
npm ci
npm run check
npm run build
```

## Retour arrière

Désactiver l’extension pour couper les appels à Google. Retirer les constantes ajoutées si nécessaire. En cas de problème avec le thème, réactiver le dernier thème fonctionnel et restaurer ses fichiers sauvegardés, puis purger le cache de page. Aucune migration de base de données n’est requise. Éviter de réactiver la révision incomplète `c58e8e4`, qui charge deux fichiers absents.

Une création de [Pierre-Alexandre](https://pxlbase.com).
