### Utilisation de l'IA

L'intelligence artificielle est utilisée comme outil d'assistance au développement.

Selon les phases, elle peut servir à :

- expliquer des concepts techniques ;
- proposer une structure de code ;
- aider au débogage ;
- préparer des tests ;
- reformuler ou compléter la documentation ;
- générer des tâches répétitives après validation humaine.

Les choix fonctionnels, UX et architecturaux restent décidés et validés par l'équipe.

Le code généré ou suggéré par IA est relu, testé et adapté avant intégration au projet.

Lorsque l'IA intervient de manière importante dans une phase, son rôle est précisé dans le journal de développement.

L’IA est également utilisée pour générer et rédiger les synthèses de ce journal à partir de la lecture du code, de la documentation et des différences Git du dépôt local, dans les limites des permissions d’accès accordées aux dossiers du projet. Les synthèses sont proposées pour ajout manuel ou écrites directement dans le fichier à la demande de Steve. Elles s’appuient aussi sur les échanges de la séance et distinguent les vérifications effectuées par l’IA des tests navigateur rapportés par Steve. Leur relecture et leur validation avant commit restent sous la responsabilité de l’équipe.

### Organisation Git au début du projet

Pendant la construction de la première base frontend, Steve travaillait directement sur `main`.

Alexandre et Ange travaillaient sur `dev`, principalement dans leurs dossiers de prototypes respectifs.

Le regroupement du développement sur `dev`, avec un travail isolé par membre avant intégration, était alors envisagé. La répartition actuelle des branches est décrite dans le [plan de développement](plan_dev.md).

### 13/10/2026 — Réorganisation du scaffold frontend

**Objectif :** établir une structure claire avant de commencer l’intégration des wireframes.

**Modifications et décisions :**

- Déplacement du scaffold initial de `public/` vers `frontend/public/`.
- Regroupement des sept pages HTML directement dans `frontend/public/`.
- Conservation des ressources dans `assets/css/`, `assets/js/` et `assets/images/`.
- Conservation de `.gitkeep` pour permettre à Git de suivre le dossier d’images encore vide.
- Ajout de `includes/header.html` et `includes/footer.html` comme fichiers préparatoires pour les éléments communs.
- Conservation des chemins relatifs `assets/css/style.css` et `assets/js/main.js`, compatibles avec l’emplacement final des pages.
- Aucune modification de `.gitignore` : aucun fichier nécessitant une exclusion n’a été introduit.

**Vérifications :**

- Présence des sept pages et des ressources CSS/JavaScript confirmée.
- Cohérence des chemins vers les ressources vérifiée dans chaque page.
- Vérification de la structure uniquement ; aucun test visuel ou fonctionnel dans le navigateur à cette étape.

**État actuel et limites :**

Les pages restent des placeholders. Les fichiers header/footer contiennent encore des squelettes de documents HTML ; ils devront être transformés en fragments réutilisables. Aucun mécanisme d’inclusion n’est encore implémenté. Aucun backend PHP ni aucune base de données ne sont présents.

**Prochaine étape :**

Construire progressivement `fluxparrain.html` à partir du wireframe : structure sémantique, en-tête, cartes de demandes, titres, boutons, zone d’actualités et pied de page. La zone d’actualités sera uniquement une réservation visuelle pour une fonctionnalité ultérieure.

Chaque étape sera expliquée, vérifiée et documentée avant de réutiliser les mêmes principes sur les autres pages.

**Rôle de l’IA :**

Relecture des documents et du scaffold, vérification des chemins et proposition de documentation. Réorganisation réalisée manuellement par Steve ; aucune modification directe des fichiers par l’IA pendant la revue initiale.

**Finalisation documentaire avant commit :**

- README conservé à la racine du dépôt pour son affichage sur la page principale GitHub ; référence aux pages corrigée vers `frontend/public/`.
- Ancienne arborescence et ancien état de la phase 1 retirés du plan de développement et remplacés par un renvoi aux sections 5 et 8 pour éviter les informations contradictoires et les doublons à maintenir.
- Corrections documentaires appliquées par l’IA à la demande de Steve et consignées dans ce journal ; aucun fichier applicatif modifié.

### 13/10/2026 — Première structure HTML du flux parrain

- Construction manuelle de la structure de `fluxparrain.html` : emplacements pour l’en-tête et le pied de page, contenu principal, section des demandes et section des actualités.
- Conservation des métadonnées, du lien CSS et du chargement JavaScript ; mise à jour du titre de l’onglet.
- Ajout d’une carte de demande illustrative avec un nom, une description, une liste de centres d’intérêt et deux boutons désactivés.
- Utilisation d’une hiérarchie de titres `h1`, `h2`, `h3` et de relations `aria-labelledby` pour nommer les sections et la carte.
- Choix de l’identifiant `request-1-title`, indépendant du prénom affiché et unique dans la page.
- Ajout des classes `request-card`, `tag-list` et `request-actions` pour préparer le CSS.
- Relecture du code et vérification Git des espaces effectuées ; aucun test navigateur réalisé par l’IA.
- Aucun style ni comportement applicatif ajouté. Les inclusions header/footer et les données dynamiques restent à implémenter.
- IA utilisée pour expliquer les éléments HTML, proposer les extraits et relire les modifications réalisées par Steve.

**Prochaine étape :** appliquer les premiers styles CSS à cette structure.

### 13/10/2026 — Base CSS commune et approche mobile-first

Ajout de variables CSS dans :root pour centraliser la police, les couleurs provisoires et la largeur maximale du contenu.

Application de box-sizing: border-box pour inclure les espacements internes et les bordures dans les dimensions déclarées.

Définition de la typographie générale, de l’interligne et du fond de page ; héritage explicite de la police pour les boutons et champs de formulaire.

Mise en place d’un contenu principal fluide, avec marges latérales automatiques, espacements internes et largeur maximale de 60rem.

Suppression des marges par défaut des titres et paragraphes, puis définition d’espacements communs sous les titres et entre les sections.

Adoption d’une approche mobile-first : flux normal du document, aucune position absolue ni hauteur fixe de contenu. Les adaptations aux écrans plus larges seront ajoutées selon les besoins.

Conservation d’une feuille CSS courte et commune. Les choix graphiques restent provisoires et modifiables via les variables.

Aucun fichier de police ajouté : utilisation de polices système à cette étape.

Vérifications : affichage confirmé par Steve dans l’inspecteur au format iPhone SE, 375 × 667. Relecture du CSS et contrôle Git des espaces effectués par l’IA ; les autres dimensions restent à vérifier.

Rôle de l’IA : explication des règles, proposition des extraits et relecture du code saisi par Steve.

Prochaine étape : styliser la carte de demande, les tags et les boutons. Mise à jour du plan de développement prévue en fin de journée.

### 13/10/2026 — Styles de la carte, des tags et des boutons

- Ajout de variables pour les couleurs des surfaces, bordures et actions, ainsi que les arrondis des cartes et contrôles.
- Mise en page de la carte de demande avec Flexbox en colonne, espacements internes et séparation régulière de ses éléments.
- Présentation des centres d’intérêt sous forme de tags pouvant passer à la ligne selon la largeur disponible.
- Ajout des classes réutilisables `button` et `button--secondary` aux actions HTML.
- Disposition flexible des actions : partage de l’espace disponible et retour à la ligne sur les petites largeurs.
- Définition d’une hauteur minimale des boutons, sans hauteur fixe limitant leur contenu.
- Préparation des styles de survol, de focus clavier et d’état désactivé. Les boutons restent désactivés en attendant leur implémentation fonctionnelle.
- Conservation du flux normal, sans positionnement absolu ni media query nécessaire à cette étape.

**Vérifications :** affichage responsive confirmé par Steve dans le navigateur. Cohérence HTML/CSS relue par l’IA et contrôle Git des espaces réussi. Les états de survol et de focus des boutons activés restent à tester.

**Rôle de l’IA :** proposition et explication du code, puis relecture des modifications réalisées manuellement par Steve.

**Prochaine étape :** construire l’en-tête et le pied de page communs, puis expliquer leur intégration.

### 13/10/2026 — Chargement de l’en-tête partagé

- Transformation de `includes/header.html` en fragment HTML contenant le lien d’accueil et le nom provisoire du projet.
- Ajout de la classe `site-header` et de l’identifiant `site-header` au conteneur de `fluxparrain.html`.
- Conservation d’un lien de secours dans la page, utilisable sans JavaScript ou si le chargement échoue.
- Ajout de la fonction asynchrone `loadHeader()` dans `main.js` : recherche du conteneur, arrêt s’il est absent, requête du fragment avec `fetch`, contrôle du statut HTTP, lecture du contenu et insertion dans l’en-tête.
- Gestion des erreurs avec `try/catch` et message dans la console.
- Chargement limité pour le moment à la page parrain ; les autres pages ne possèdent pas encore le conteneur ciblé.
- Reformatage du bouton « Refuser » sans modification fonctionnelle.
- Aucun style d’en-tête ajouté à cette étape.

**Vérifications :** utilisation de Live Server par Steve et requête `header.html` observée dans le panneau Réseau avec un statut 304 correspondant à la validation du cache. Relecture du code, contrôle de syntaxe JavaScript et contrôle Git des espaces réussis. Les cas d’échec restent à tester dans le navigateur.

**Rôle de l’IA :** proposition du code, explication détaillée du JavaScript et revue des modifications saisies par Steve.

**À la reprise :** relire et discuter l’explication JavaScript avant de poursuivre : déclaration et appel de fonction, `const`, `!`, `return`, `async/await`, `fetch`, `response.ok`, `innerHTML` et `try/catch`. Ensuite, styliser l’en-tête, puis construire le pied de page partagé.

### 13/10/2026 — Note pédagogique sur le chargement de l’en-tête

- Ajout initial de la note `javascript_header.md` à la demande de Steve pour conserver l’explication détaillée du JavaScript (support retiré du dépôt ensuite, voir la décision de séparation en fin de journal).
- Documentation des fonctions, variables, conditions, opérations asynchrones, erreurs, chemins relatifs et du remplacement du lien de secours.
- Explication du cache HTTP et distinction entre la réussite de la requête réseau et celle de l’insertion dans la page.
- Test visuel avec modification temporaire du texte du fragment confirmé réussi par Steve : le chargement et l’insertion fonctionnent.
- Note rédigée par l’IA à partir du code actuel ; aucun fichier applicatif modifié pendant cette étape.

**Prochaine étape :** styliser l’en-tête. La note reste disponible pour réviser le JavaScript au rythme de Steve.

### 13/10/2026 — Mise en forme de l’en-tête partagé

- Ajout du conteneur `site-header__inner` dans le fragment partagé et dans le contenu de secours pour conserver une structure identique avant et après le chargement JavaScript.
- Application d’un fond et d’une bordure sur toute la largeur de l’en-tête.
- Alignement du contenu intérieur avec le contenu principal grâce à la même largeur maximale, aux marges automatiques et aux espacements latéraux.
- Mise en forme du lien d’accueil : taille, graisse, couleur, retour à la ligne et états de survol et de focus clavier.
- Modification des variables communes : surface grise `#D9D9D9` et bordure noire `#000000`. Ces valeurs s’appliquent également aux composants qui les utilisent, notamment les cartes et le fond du bouton secondaire.
- Conservation d’un en-tête dans le flux normal, sans hauteur fixe ni positionnement absolu.

**Vérifications :** Steve confirme l’adaptation de l’en-tête aux dimensions du navigateur, l’application des variables et le fonctionnement du lien vers `index.html`. Relecture HTML/CSS et contrôle Git des espaces réussis. Le focus clavier reste à vérifier.

**Rôle de l’IA :** proposition et explication du code, puis relecture des modifications réalisées par Steve.

**Prochaine étape :** construire et intégrer le pied de page partagé.

### 13/10/2026 — Intégration du pied de page et chargeur de fragments réutilisable

- Mise à jour de la note pédagogique JavaScript : ancienne fonction `loadHeader()` explicitement identifiée comme historique, ajout du code actuel `loadPartial(containerId, filePath)` et d’une explication pas à pas des paramètres et arguments.
- Documentation des renommages, des deux appels indépendants, du message d’erreur incluant le chemin et des limites liées aux chemins relatifs.
- Requêtes de l’en-tête et du pied de page observées dans les résultats réseau partagés par Steve ; rechargement du pied de page confirmé par Steve.
- Documentation rédigée par l’IA à la demande de Steve pour permettre une révision différée du JavaScript pendant la poursuite du travail UX/UI. Aucun fichier applicatif modifié par l’IA lors de cette mise à jour.
- Création du fragment `includes/footer.html` avec navigation vers l’accueil et le profil, et texte provisoire pour les futures rubriques.
- Ajout du conteneur `site-footer` et de son contenu de secours dans `fluxparrain.html`.
- Remplacement de `loadHeader()` par `loadPartial(containerId, filePath)` et ajout de deux appels pour charger séparément l’en-tête et le pied de page.
- Pied de page conservé sans styles spécifiques pour ce checkpoint.
- Apparente disparition du pied de page résolue avec « Fit to window » dans DevTools : aperçu tronqué, aucune correction du code nécessaire.

**Prochaine étape :** styliser le pied de page et documenter le bilan de son intégration avant commit.

### 13/10/2026 — Styles du pied de page partagé

- Mutualisation de la largeur maximale, du centrage et des espacements internes des conteneurs header/footer avec un sélecteur commun.
- Ajout du fond et de la bordure supérieure via les variables CSS existantes.
- Organisation du contenu du footer en colonne avec un espacement régulier.
- Présentation des liens avec Flexbox et retour à la ligne lorsque la largeur disponible diminue ; suppression des puces et marges de liste.
- Définition d’une hauteur minimale des zones cliquables, du décalage du soulignement et des styles de survol et de focus clavier.
- Correction d’une virgule manquante entre les sélecteurs partagés, qui empêchait l’application des espacements à l’en-tête.

**Décision de mise en page :** le footer reste dans le flux normal, immédiatement après le contenu. Un espace libre peut apparaître en dessous sur les écrans hauts. Le placement en bas du viewport sera réévalué lors de l’intégration des pages courtes, notamment la connexion et l’inscription. Aucune règle de hauteur de page ni position fixe ajoutée.

**Vérifications :** rendu de base confirmé par Steve ; relecture CSS et contrôle Git des espaces réussis. Le parcours clavier des liens et les cas d’échec restent à vérifier explicitement.

**Rôle de l’IA :** explication des styles, diagnostic du comportement sur les écrans hauts et relecture des modifications manuelles.

### 13/10/2026 — Première structure de la page de connexion

- Remplacement des titres placeholders par un document structuré avec titre d’onglet « Connexion — Parrainage étudiant », en-tête partagé, contenu principal et deux sections nommées.
- Ajout des classes `auth-page`, `auth-form` et `form-field` pour préparer les styles spécifiques, non implémentés à cette étape.
- Création des champs nom d’utilisateur et mot de passe avec labels reliés par `for`/`id`, noms de données, types adaptés, attributs `autocomplete` et `required`.
- Formulaire déclaré en POST, décrit par un message de maquette avec `aria-describedby`. Aucune destination d’authentification configurée ; bouton de soumission désactivé. Aucun compte vérifié ni aucune donnée enregistrée.
- Section d’inscription préparée ; les deux choix étudiant/parrain restent à ajouter.
- Pied de page public simplifié conservé directement dans la page, sans `id="site-footer"` : le chargeur le laisse intact et n’insère pas le lien « Mon profil ». Duplication temporaire assumée en attendant les choix de navigation.
- En-tête doté de son identifiant, donc chargé par la fonction commune. Liens CSS/JS et métadonnées conservés ; mise en forme du HTML harmonisée par Steve.

**Vérifications :** Steve confirme l’affichage responsive, le focus obtenu en cliquant sur les labels, le masquage visuel du mot de passe et le bouton désactivé. Ces vérifications ne valident pas une authentification : le backend n’existe pas encore.

**Rôle de l’IA :** proposition et explication des extraits, relecture du code saisi par Steve, puis rédaction de cette synthèse à partir des fichiers et des échanges.

### 13/10/2026 — Bilan documentaire de fin de journée

- README actualisé : état réel des pages, démarrage avec le serveur local existant et liens vers les documents.
- Plan actualisé : intégration partielle des wireframes, base commune et début de connexion terminés, tâches restantes et décisions reportées explicites.
- Documentation technique fonctionnelle relue et conservée : aucune modification du périmètre produit nécessaire aujourd’hui.
- Journal complété pour la connexion et les vérifications du footer ; titre de la base CSS harmonisé et titre de l’intégration footer précisé. Les entrées historiques sont conservées comme états datés.
- Création de la synthèse pédagogique du jour, avec interactions entre fichiers, explications et instantanés commentés du code. Ce bilan est préparé lors de la revue EOD, sans automatisation planifiée ; il a ensuite été retiré du dépôt pour conservation personnelle.
- Note JavaScript actualisée pour mentionner les styles du footer désormais présents et le footer public local de la connexion.
- Contrôles EOD réussis : syntaxe JavaScript, chemins locaux des liens et ressources des sept pages, unicité des IDs, cibles des labels et références ARIA, liens documentaires, clôture des blocs de code et correspondance des six instantanés avec les fichiers. Ces contrôles structurels ne remplacent pas un validateur HTML complet ni les tests navigateur.
- Revue et documentation effectuées par l’IA dans les limites de l’accès accordé au dépôt ; aucun fichier applicatif modifié par l’IA pendant cette clôture. Relecture et commit laissés à Steve.

- Regroupement de la note JavaScript dans `docs/apprentissage/` par Steve ; références du README, du plan, du journal et du bilan pédagogique corrigées par l’IA après vérification du déplacement.

**Reprise :** styles des champs et du formulaire de connexion, puis choix d’inscription. Garder les actions désactivées tant que leur traitement n’est pas implémenté.

### 13/10/2026 — Revue de la méthode de travail avec le support enseignant

- Comparaison de notre pratique avec la méthode de Yannis Delmas (septembre 2026) fournie par Steve : documentation assistée par IA, responsabilité humaine, progression expliquée et vérifications explicites.
- Ajout au plan de règles de travail accompagné, de critères de validation par page et d’une distinction entre revue du code et recette utilisateur. Les lacunes de vérification restent visibles ; aucune conformité globale déclarée.
- Clarification du rôle de chaque document et limitation des futures notes aux nouveautés pour éviter la répétition quotidienne des mêmes explications.
- Écart avec GitHub Flow consigné pour discussion en équipe, sans changement de branches.
- Révision pédagogique demandée par Steve sur les notions ayant suscité des questions : ARIA, paramètres, conditions, chargement asynchrone, remplacement des fallbacks et comportement responsive. Compréhension à vérifier par reformulation, pas présumée acquise.
- Synthèse et mises à jour documentaires rédigées par l’IA ; aucun fichier applicatif modifié.

### 13/10/2026 — Séparation des supports d’apprentissage et de la documentation projet

- Steve a retiré les deux supports pédagogiques du dépôt pour les conserver personnellement. Les explications approfondies et synthèses quotidiennes continueront d’être fournies séparément, hors du dépôt.
- Arborescence et règles documentaires du plan actualisées ; liens vers les fichiers retirés supprimés du README et du journal. Les entrées historiques restent conservées comme trace des étapes précédentes.
- Mise à jour documentaire réalisée par l’IA ; aucun changement applicatif ni modification de `.gitignore`. Révision de compréhension reportée à la prochaine séance avec Steve.

### 14/10/2026 — Styles du formulaire de connexion et choix d’inscription

- Ajout des variables de largeur maximale du formulaire (`32rem`) et de fond des champs, distinct du gris des surfaces communes.
- Mise en page du formulaire et des groupes label/champ en colonnes Flexbox, avec espacements, champs fluides, hauteur minimale et focus visible.
- Ajout des liens d’inscription étudiant et parrain vers `createprofile.html`, avec les paramètres `role=etudiant` et `role=parrain`. La page cible reste un placeholder et ne lit pas encore ces valeurs ; aucune attribution de droits ni création de compte n’est implémentée.
- Réutilisation de `.button` sur les liens : centrage avec `inline-flex`, suppression du soulignement par défaut et sélecteur de survol `:not(:disabled)` compatible avec liens et boutons actifs.
- Choix d’inscription empilés pour le mobile ; soumission de connexion conservée désactivée.
- Normalisation de la casse de la couleur `#d9d9d9`, sans changement de rendu. Commentaire CSS vide retiré du sélecteur de focus lors de la revue.

**Vérifications :** Steve confirme les contrôles proposés : affichage aux petites largeurs et sur desktop, focus clavier, labels cliquables, liens vers la page de création avec le paramètre attendu et bouton de connexion inactif. Revue des différences et contrôle Git des espaces effectués par l’IA. L’authentification et la prise en compte du rôle restent à implémenter.

**Rôle de l’IA :** proposition et explication du code saisi par Steve, revue, suppression du commentaire vide et rédaction du journal. Commit demandé par Steve. README et plan restent réservés au bilan EOD.

**Prochaine étape :** construire la page de création de compte en réutilisant les styles de formulaire, puis traiter explicitement le choix du rôle. Révision JavaScript reportée après la progression UI à la demande de Steve.

### 14/10/2026 — Formulaire statique de création de compte

- Remplacement des placeholders de `createprofile.html` par le formulaire de création de compte : nom d’utilisateur, e-mail et confirmation, mot de passe et confirmation, labels associés et attributs d’autocomplétion adaptés.
- Réutilisation du header partagé, du footer public local et des classes de formulaire. Titre de page actualisé et lien de retour vers la connexion ajouté.
- Ajout d’un sélecteur obligatoire de type de compte, utilisable également lors d’un accès direct à la page. Les valeurs `etudiant` et `parrain` correspondent aux paramètres des liens de connexion, mais aucune présélection depuis l’URL n’est encore implémentée.
- Extension des styles et du focus des champs aux éléments `select` via les sélecteurs partagés.
- Soumission conservée désactivée : aucune création de compte, vérification de concordance des confirmations ni attribution de droits implémentée.
- Correction par l’IA, à la demande de Steve, de l’imbrication du champ rôle : rôle et nom d’utilisateur sont désormais deux groupes frères directement dans le formulaire, avec l’espacement prévu entre les champs.

**Vérifications :** Steve confirme le rendu et les interactions proposés lors des étapes précédentes. Relecture HTML/CSS et contrôle des espaces effectués par l’IA ; le rendu après correction de l’imbrication reste à confirmer par Steve.

**Rôle de l’IA :** proposition et explication du code, revue, correction ciblée autorisée et rédaction du journal. Staging et commit laissés à Steve ; README et plan seront actualisés à EOD.

**Prochaine étape :** poursuivre les écrans du wireframe ; conserver la présélection du rôle et la validation des confirmations comme tâches explicites à traiter ultérieurement.

### 14/10/2026 — Écart visuel identifié sur les formulaires

- Relecture visuelle du wireframe V1 à la demande de Steve : la connexion présente deux conteneurs gris arrondis séparés, autour de l’identifiant et du mot de passe. La création de compte présente un conteneur identifiant, un groupe e-mail/confirmation et un groupe mot de passe/confirmation.
- Les formulaires actuels disposent des champs et de leurs styles, mais pas encore de ces surfaces de regroupement. Leur structure visuelle reste donc partielle ; les checkpoints précédents ne constituent pas une validation de fidélité complète au wireframe.
- À prévoir lors de la prochaine passe des formulaires : une classe de panneau réutilisable, utilisant les variables de surface, bordure et arrondi existantes ; regrouper chaque paire de confirmation au lieu d’ajouter une seule carte autour de tout le formulaire. Conserver une disposition mobile-first et les labels accessibles.
- L’icône de profil au-dessus des champs est également absente et reste à intégrer ou à arbitrer. Le placement des labels et les proportions seront revus avec la maquette ; aucune couleur ou dimension finale n’est figée.
- Constat et note rédigés par l’IA après comparaison visuelle ; aucun fichier applicatif modifié. La construction des autres écrans peut continuer en conservant ces écarts ouverts.

### 14/10/2026 — Informations personnelles du profil

- Entrée rédigée après le commit `b2e23a5` pour compléter le journal sans modifier l’historique Git.
- Remplacement des placeholders de `profileconfiguration.html` par un formulaire : nom affiché, pays d’origine, parcours d’études et description multiligne ; header partagé et footer public local réutilisés.
- Labels reliés aux champs et aides textuelles associées avec `aria-describedby`. Champs obligatoires non définis à ce stade, en attente de décision produit.
- Extension des styles communs et du focus aux `textarea`, avec redimensionnement vertical. Virgule manquante entre les sélecteurs `select` et `textarea` signalée en revue puis corrigée par Steve avant commit.
- Soumission désactivée et absence d’enregistrement explicites. Centres d’intérêt, besoins et icône de profil restent à construire ; cet écran est encore partiel.

**Vérifications :** Steve a confirmé le fonctionnement de la première version, puis signalé la correction CSS et son commit. Présence de la virgule vérifiée dans le fichier sauvegardé ; pas de nouveau test navigateur réalisé par l’IA.

**Rôle de l’IA :** proposition et explication du code, revue ciblée et rédaction différée du journal. Code applicatif et commit réalisés par Steve.

**Prochaine étape :** ajouter les panneaux gris des formulaires de connexion et de création de compte, puis poursuivre les éléments manquants des wireframes.

### 14/10/2026 — Synthèse du retour de Yannis Delmas

Notes de Steve prises lors du retour enseignant, synthétisées sans ajout de recommandations de l’IA :

- Appréciation générale positive ; CSS jugé peu chargé.
- `aria-labelledby` à revoir : l’utiliser seulement lorsque son utilité est justifiée. Utilité de `<nav aria-label="Navigation de pied de page">` également à revoir.
- Utiliser des flowcharts Mermaid dans les documents Markdown.
- Remarque sur « class button for an ID button » : jugé inutile ou trop chargé.
- Préférer les inclusions du header/footer en PHP côté serveur ; réserve sur le référencement avec leur chargement en JavaScript.
- Garder JavaScript pour les interactions et AJAX ; support de cours fourni à ce sujet.
- Éviter les liens transformés visuellement en boutons, notamment la classe `button` sur les liens ; distinguer la soumission d’un formulaire.
- Curseurs des boutons et textes à revoir (`pointer` / `inherit`, selon les notes prises).
- Soulignement des boutons à revoir. Référence partagée : https://cssbuttons.io/.
- Définir les espacements standards en variables avec des multiples simples : unité, demi-unité et double, pour gérer marges et paddings.
- Simplifier `*::before` et `*::after` en `::before` et `::after`.

**Modification documentaire effectuée :** conversion par l’IA des sept schémas de processus du plan en Mermaid ; arborescences conservées en texte et caractère `x` isolé retiré. Contrôle des références de nœuds et des espaces effectué ; rendu Mermaid à vérifier dans un aperçu compatible.

**Décision de Steve, distincte du retour enseignant :** conserver le script JavaScript comme inclusion côté client pour cette phase et reporter PHP. Hormis Mermaid, les suggestions sont consignées pour être revisitées, sans modification applicative pour le moment. Aucun staging ni commit réalisé par l’IA.

### 14/10/2026 — Panneaux du formulaire de connexion

- Réutilisation de la règle `.form-panel` déjà ajoutée par Steve dans le CSS : fond gris, bordure, arrondi et espacements fondés sur les variables existantes.
- Ajout par l’IA, à la demande de Steve, d’un panneau distinct autour de chacun des deux groupes label/champ de `login.html`, conformément au regroupement du wireframe.
- Conservation des labels, identifiants, attributs de saisie et du bouton désactivé. Message de maquette et soumission restent hors des panneaux.
- Vérification structurelle des deux panneaux et de leurs champs, puis contrôle Git des espaces. Rendu mobile et focus clavier après cette modification à confirmer dans le navigateur par Steve.
- Panneaux de création de compte encore à intégrer. Aucun ajustement issu du retour enseignant appliqué lors de cette étape ; revue différée maintenue. Staging et commit laissés à Steve.

### 14/10/2026 — Extension des panneaux et silhouette de profil

- Rendu des panneaux de connexion confirmé par Steve avant extension.
- Création de compte : panneaux distincts pour le rôle et le nom d’utilisateur, puis regroupement e-mail/confirmation et mot de passe/confirmation dans deux panneaux. Le panneau de rôle correspond au sélecteur ajouté au parcours, absent du dessin initial.
- Configuration du profil : panneaux pour le nom affiché, le groupe pays/parcours et la description. Les champs restent empilés pour cette passe mobile-first ; la disposition côte à côte du wireframe n’est pas encore reproduite.
- Réutilisation de `.form-panel`, sans duplication de ses styles. Indentation du contenu principal de la création de compte harmonisée pour rendre les groupes lisibles.
- Ajout d’une silhouette SVG locale commune dans `assets/images/avatar-default.svg`, affichée au-dessus des formulaires de connexion, création de compte et configuration. Style `.auth-avatar` centré, largeur de 4rem, hauteur proportionnelle et largeur maximale de 100 %.
- Image décorative avec `alt=""` : aucun compte réel ni photo utilisateur représenté, aucun téléversement implémenté. Dimensions HTML indiquées pour réserver la place de l’image.
- Champs, labels et descriptions conservés ; soumissions toujours désactivées. Les retours enseignant restent différés, sans passage à PHP.

**Vérifications :** contrôle structurel des groupes, de l’imbrication HTML, des identifiants et références label/ARIA, de la présence de l’image et des soumissions désactivées sur les trois pages ; syntaxe XML du SVG et contrôle Git des espaces réussis. Steve confirme ensuite le bon fonctionnement lors de sa vérification navigateur avant commit.

**Rôle de l’IA :** modifications applicatives et documentation réalisées à la demande de Steve. Staging et commit laissés à Steve.

### 14/10/2026 — Actualisation du README

- Mise à jour par l’IA, à la demande de Steve, du bilan des sept pages après le commit des panneaux et de la silhouette : quatre écrans développés partiellement, trois placeholders.
- Distinction entre la stack utilisée et le backend prévu ; rappel des soumissions désactivées, de la présélection du rôle et des confirmations non implémentées.
- Ajout d’un schéma Mermaid des fichiers partagés et explication de la différence entre le footer chargé par JavaScript sur le flux parrain et les footers publics locaux des formulaires.
- Prochaine étape indiquée : centres d’intérêt et besoins du profil. Revue différée des retours enseignant maintenue.
- Aucun fichier applicatif modifié. Plan de développement et documentation technique laissés pour le bilan de fin de journée.

**Vérifications :** contenu confronté aux pages et au chargeur JavaScript existants ; contrôle Git des espaces. Rendu graphique Mermaid non vérifié dans cette passe. Commit laissé à Steve.

### 14/10/2026 — Clarification du schéma et synchronisation du plan

- Capture fournie par Steve : Mermaid est bien rendu, mais le schéma présente deux branches déconnectées. Simplification en un seul graphe des dépendances communes, avec des libellés courts ; image et footers publics expliqués dans le texte voisin.
- Même schéma ajouté dans la section 5 du plan de développement, à la demande de Steve. Mise à jour de l’arborescence avec le SVG, du périmètre des inclusions et de l’état d’avancement au 14/10 pour correspondre au README.
- Checklist actualisée : formulaires, panneaux et silhouette présents ; intérêts/besoins, présélection du rôle et confirmations restent à traiter. Aucun changement applicatif ni application des retours enseignant différés.

**Vérifications :** schémas identiques dans les deux documents et contrôle Git des espaces ; nouvel aperçu graphique à confirmer. Modifications documentaires réalisées par l’IA, commit laissé à Steve.

### 14/10/2026 — Centres d’intérêt et besoins du profil

- Code HTML/CSS et présente entrée du journal générés et écrits par l’IA à la demande de Steve, pour consultation et validation humaine avant commit.
- Remplacement du commentaire d’attente dans `profileconfiguration.html` par deux groupes natifs `fieldset` / `legend` : six centres d’intérêt et sept besoins, issus des exemples de la documentation technique. Liste provisoire, sans catalogue métier définitif.
- Cases à cocher indépendantes, chacune imbriquée dans son `label` pour rendre le texte cliquable sans ajouter d’identifiant ni d’ARIA redondant. Noms `interests[]` et `needs[]` prévus pour transmettre plusieurs valeurs à PHP ultérieurement ; aucun traitement serveur ajouté.
- Réutilisation de `form-panel` et des variables existantes, sans nouvelle classe CSS. Trois règles ciblées ajoutées : neutralisation de la marge et de la largeur minimale des fieldsets, légende en gras, labels alignés avec espacement et hauteur minimale de 2.75rem. Les cases conservent leur apparence et leur focus natifs, hors des règles de saisie pleine largeur de `form-field`.
- Couleur provisoire `--color-surface: #FBB609` modifiée par Steve avant cette intervention et conservée ; elle s’applique aussi au header/footer et aux autres composants qui utilisent cette variable.
- Aucune option imposée ou présélectionnée. Le groupe des besoins décrit actuellement l’étudiant accompagné ; adaptation aux domaines d’aide du parrain différée avec la gestion du rôle. Soumission toujours désactivée, aucune sauvegarde ni nouvelle logique JavaScript.

**Vérifications :** imbrication HTML, labels des treize cases, unicité des identifiants et valeurs par groupe, et bouton de soumission désactivé contrôlés ; contrôle Git des espaces réussi. Rendu mobile et navigation clavier à vérifier par Steve, sans validation navigateur revendiquée par l’IA. README et plan à synchroniser lors du prochain bilan après validation. Commit laissé à Steve.

### 14/10/2026 — Titres des groupes à l’intérieur des cartes

- Après la capture de Steve montrant les légendes sur la bordure native des fieldsets, déplacement de `form-panel` vers un `div` entourant chacun des deux groupes. La carte porte désormais le fond, la bordure et le padding ; `fieldset` et `legend` conservent leur rôle sémantique à l’intérieur.
- Modification des règles CSS existantes : fieldsets sans bordure ni padding, disposition en colonne avec un écart de 1rem ; légendes sans padding avec une marge basse de 1rem. Aucune nouvelle classe, couleur ou logique JavaScript ; choix et labels inchangés.
- Correction et entrée du journal générées et écrites par l’IA à la demande de Steve. Contrôle des deux wrappers et des espaces Git ; rendu navigateur à confirmer par Steve. Commit laissé à Steve.

### 14/10/2026 — Références de la documentation technique

- Relecture du document fonctionnel et ajout d’un court bloc précisant son rôle : périmètre cible, scénarios et lots prévus, distincts de l’état d’implémentation.
- Ajout des liens relatifs vers README, plan, journal et wireframes, avec leur fonction respective ; lien PDF explicite également dans la section maquette. Date de mise à jour actualisée, sans modification des scénarios ni des lots.
- Modification et résumé générés et écrits par l’IA à la demande de Steve, sans duplication du suivi détaillé. Cibles des liens locaux et espaces Git vérifiés. Aucun code applicatif modifié ; commit laissé à Steve.

### 14/10/2026 — Mini-cartes de sélection des tags

- À la demande de Steve, remplacement de la présentation en listes par des mini-cartes sélectionnables pour les intérêts et besoins. Clarification retenue : fond jaune via `--color-surface` sur chaque option, sans grande carte derrière le groupe ; titres et instructions sur le fond de page.
- Suppression des deux wrappers `form-panel` autour des fieldsets et ajout d’un conteneur `tag-options` autour des choix de chaque groupe. Une seule nouvelle classe, réutilisée pour les deux groupes ; fieldsets, légendes, labels et treize cases natives conservés.
- Disposition Flexbox avec retour à la ligne ; styles des labels adaptés en réutilisant les variables de surface, bordure et arrondi. Sélection signalée par la coche native et un contour intérieur CSS (`:has(input:checked)`), sans changement de dimensions. Focus du groupe label signalé par un contour extérieur (`:focus-within`). Aucun JavaScript ni traitement PHP ajouté.
- Code et présente entrée générés et écrits par l’IA à la demande de Steve. Contrôle Git des espaces réussi ; présentation mobile, sélection multiple et navigation clavier à confirmer dans le navigateur par Steve. Commit laissé à Steve.

### 19/10/2026 — Bilan documentaire différé de la séance du 14/10

- Relecture du code actuel et de l’historique : mini-cartes présentes dans le commit `74e419e`, suivi de `bf442fc` ; arbre de travail propre avant cette mise à jour. Aucun commit effectué par l’IA.
- README et état d’avancement du plan synchronisés : intérêts et besoins statiques présents, six et sept choix respectivement ; adaptation au rôle parrain, présélection du rôle, comparaison des confirmations et soumissions restent ouverts. Remplacement de la mention périmée des panneaux gris par la surface provisoire actuelle.
- Prochaine étape proposée : flux étudiant du wireframe, sans démarrage applicatif dans cette passe. Revues enseignant du 14/10 maintenues en attente, inclusions JavaScript conservées.
- Journal relu comme historique : les étapes intermédiaires (listes puis wrappers puis mini-cartes) restent datées, sans réécriture rétrospective. Le bon affichage de la correction des légendes avait été confirmé par Steve ; aucun résultat de test navigateur supplémentaire des mini-cartes n’est déduit du seul commit.
- Documentation technique relue : son rôle de spécification cible et ses liens restent adaptés ; aucune duplication du bilan d’implémentation ajoutée.
- Résumé personnel Markdown de la séance du 14/10 généré hors dépôt, dans l’espace local de fichiers de cette conversation : composants, formulaires, accessibilité, variables, Flexbox, sélection CSS et rappel détaillé du chargeur JavaScript, avec questions de compréhension. Aucun lien personnel ajouté au dépôt.

**Rôle de l’IA :** revue et rédaction documentaire réalisées à la demande de Steve le 19/10. Vérification des liens Markdown locaux et contrôle Git des espaces ; aucun test navigateur effectué pendant cette passe. Aucun code applicatif modifié ; commit laissé à Steve.

### 20/10/2026 — Première structure du flux étudiant

- Remplacement du placeholder de `fluxetudiant.html` par un écran statique après relecture visuelle du wireframe V1 : titre d’accueil, trois suggestions de parrains, possibilité de demander d’autres profils et réservation des actualités.
- Profils explicitement fictifs (Vincent, Sarah, Amine), parcours et tags illustratifs. Chaque profil est un `article` avec titre, silhouette décorative commune et liste de tags. Les données ne proviennent pas d’un moteur de suggestion.
- Réutilisation de `request-card`, `tag-list`, `request-actions` et des boutons existants, sans nouvelle classe ni modification CSS. Première présentation empilée ; proportions et disposition finale du wireframe à revoir après consultation navigateur.
- Actions explicites « Demander un parrainage », « Écarter ce profil » et « Voir d’autres profils », toutes désactivées et de type `button` ; aucune interaction, recherche ou demande réelle implémentée.
- Ajout du header/footer partagés avec leur contenu de secours, en conservant le chargeur JavaScript existant et le même footer que le flux parrain. Cela ne constitue pas un contrôle de session ou de rôle. Titre du document et indentation harmonisés.
- Code HTML et présente entrée générés et écrits par l’IA au démarrage de l’étape autorisée par Steve. README et plan à synchroniser au prochain bilan après validation.

**Vérifications :** imbrication HTML, chemins locaux, unicité des identifiants, trois articles, sept boutons désactivés et conteneurs des fragments contrôlés ; espaces Git vérifiés. Rendu mobile, clavier et chargement effectif des fragments à vérifier dans le navigateur par Steve. Aucun test navigateur effectué par l’IA ; staging et commit laissés à Steve.

### 20/10/2026 — Silhouette commune sur le flux parrain

- Ajout de `avatar-default.svg` avant le nom dans la carte de demande de `fluxparrain.html`, avec les mêmes dimensions 64 × 64 et `alt=""` décoratif que sur le flux étudiant, pour harmoniser les deux écrans.
- Modification HTML et présente entrée générées et écrites par l’IA à la demande de Steve. Aucune nouvelle classe ni modification CSS ou JavaScript. Chemin de l’image et espaces Git vérifiés ; rendu navigateur à confirmer par Steve. Commit laissé à Steve.

### 20/10/2026 — Premières pages accueil et profil

- Remplacement des deux derniers placeholders à la demande de Steve. Aucun écran dédié à l’accueil ou au profil dans le wireframe V1 : structures proposées à partir du périmètre fonctionnel, à valider ; aucune fidélité à une maquette inexistante revendiquée.
- Accueil : présentation du service, liens de connexion/création de compte, étapes du parcours prévu et accès explicitement présentés comme démonstrations aux deux flux. Distinction visible entre le fonctionnement cible et les capacités statiques actuelles.
- Profil : exemple fictif de Lucia, rôle étudiant accompagné, pays, parcours, présentation, silhouette décorative, intérêts et besoins. Aucun contact personnel affiché. Lien vers le formulaire existant, avec précision qu’il n’est pas prérempli et n’enregistre rien ; aucune liaison de données implémentée.
- Header partagé avec contenu de secours sur les deux pages ; footer public local à l’accueil et footer commun chargé sur le profil. Aucune gestion de session ou de rôle introduite.
- Réutilisation de `form-panel`, `tag-list` et des styles communs ; liens de navigation textuels. Aucun ajout de classe, de CSS, de JavaScript ou de dépendance. Titres des documents, contenu principal et hiérarchie des titres définis pour les deux pages.
- README et plan synchronisés avec le flux étudiant déjà construit et les deux nouvelles pages : sept structures initiales présentes, diagrammes et périmètre des footers actualisés. Revue des écrans/navigation proposée ensuite ; choix produit, retours enseignant et validation navigateur restent ouverts. Spécification technique inchangée.

**Vérifications :** imbrication HTML, titre principal unique, identifiants, références, chemins locaux et conteneurs des fragments contrôlés sur les deux pages ; liens documentaires, concordance des diagrammes et espaces Git vérifiés. Aucun test navigateur effectué par l’IA ; responsive, navigation clavier et chargement des fragments à confirmer par Steve.

**Rôle de l’IA :** rédaction des pages et des mises à jour documentaires à la demande de Steve. Staging et commit laissés à Steve.

### 20/10/2026 — Actions et cartes de tags accueil/profil

- À la demande de Steve après consultation, présentation des liens principaux de l’accueil et du profil avec les classes existantes `button`, `button--secondary` et `request-actions`. Les éléments restent des liens `a` avec destination, regroupés en lignes flexibles avec retour à la ligne. Libellé du lien de configuration raccourci en « Configurer mon profil » ; avertissement de formulaire non prérempli conservé.
- Ajout d’un wrapper `form-panel` autour de chacune des listes d’intérêts et de besoins du profil : fond jaune partagé derrière les pastilles `tag-list`, dont le fond était identique à celui de la page et donc peu distinct. Titres de section conservés hors des cartes.
- Choix explicite de Steve d’utiliser ici les liens visuellement présentés en boutons ; la remarque enseignant sur ce sujet reste consignée et à revoir. Aucune nouvelle classe, variable ou modification CSS/JavaScript.
- Correction HTML et présente entrée générées et écrites par l’IA à la demande de Steve. Espaces Git et destinations locales vérifiés ; rendu mobile à confirmer par Steve. Commit laissé à Steve.

### 20/10/2026 — Suppression du soulignement des boutons

- Après validation de l’accueil/profil par Steve, suppression de la règle `.button:not(:disabled):hover` qui ajoutait `text-decoration: underline`. La règle commune `.button` contient déjà `text-decoration: none` : aucune surcharge, classe ou variable ajoutée. Le soulignement observé pendant le clic venait de l’état de survol maintenu par le pointeur.
- Focus clavier, styles désactivés et liens ordinaires conservés. Les éléments qui naviguent restent des liens `a`, les actions des boutons `button` ; aucune interaction JavaScript ajoutée.
- Plan actualisé pour distinguer ce point désormais traité des autres suggestions enseignant différées. Code et résumé générés et écrits par l’IA à la demande de Steve ; espaces Git vérifiés. Rendu du survol à confirmer par Steve.
- Les modifications accueil/profil étaient encore non commitées au contrôle de départ ; aucun staging ni commit effectué par l’IA.

### 20/10/2026 — Retour visuel à la pression des boutons

- À la demande de Steve, ajout d’une seule règle partagée `.button:not(:disabled):active` avec `filter: brightness(0.85)` : assombrissement temporaire pendant la pression, sans soulignement ni déplacement. Les couleurs restent issues des variables existantes ; aucune nouvelle classe, variable, transition ou logique JavaScript.
- `:active` représente l’état pressé, pas une sélection persistante après clic ; les boutons désactivés sont exclus et le focus clavier existant est conservé.
- CSS et présente entrée générés et écrits par l’IA à la demande de Steve. Contrôle Git des espaces réussi ; effet visuel à vérifier dans le navigateur par Steve. Commit laissé à Steve.

### 20/10/2026 — Répartition PHP/JavaScript et transfert de contexte

- Steve réaffirme la priorité au serveur PHP pour les traitements qui lui reviennent ; JavaScript vanilla réservé aux interactions client et éventuels appels AJAX. Plan complété pour rendre la décision explicite, y compris rendu/inclusions, rôle, validation serveur, sessions, accès et données. CSS conserve la présentation et ses états.
- Le chargeur JavaScript des fragments reste temporaire pendant la phase statique ; aucune migration PHP engagée. La proposition antérieure de commencer par une présélection du rôle en JavaScript est à revoir selon cette décision.
- Handoff Markdown généré hors dépôt pour la prochaine conversation : état des pages, méthode pédagogique, responsabilités techniques, retours enseignant, vérifications restantes et changements non commitées au contrôle de départ. Aucun nouveau document de contexte ajouté au dépôt.
- Documentation et fichier de transfert générés et écrits par l’IA à la demande de Steve ; espaces Git vérifiés. Aucun changement applicatif lors de cette étape, commit laissé à Steve.

### 20/10/2026 — Revue globale avant changement de conversation

- Relecture des sept pages, fragments communs, CSS, JavaScript, SVG et documents du dépôt. Aucun problème bloquant relevé pour le scaffold statique dans les contrôles effectués ; aucune validation fonctionnelle PHP ou conformité globale d’accessibilité déclarée.
- Contrôles des sept pages : imbrication, unicité des identifiants, titre principal et structure principale, labels associés aux contrôles, références ARIA, attributs alt, chemins des liens/ressources et présence des conteneurs attendus. Liens Markdown locaux et clôture des blocs de code contrôlés ; XML du SVG valide.
- Syntaxe JavaScript contrôlée avec Node ; simulation isolée du chargeur couvrant absence de conteneur, remplacement réussi, erreur HTTP et échec réseau. Contenu de secours conservé dans les deux cas d’erreur simulés. Ces contrôles ne sont pas des essais navigateur.
- CSS relu : variables utilisées toutes définies et accolades équilibrées. Aucun parseur CSS complet disponible dans cette passe ; pas de nouvelle dépendance installée. Styles de pression/focus et retours à la ligne restent à confirmer visuellement.
- Ajustements documentaires limités : date de l’arborescence, intégration provisoire des éléments communs et bilan de la phase UI dans le plan ; rappel de la répartition PHP/JavaScript dans le README. Historique du journal et périmètre fonctionnel conservés.
- Restent ouverts : revue mobile/clavier et échec réel des fragments, choix de navigation/rôle, configuration parrain, présélection du rôle et confirmations, environnement PHP puis données/sessions. Aucun nouveau code applicatif ajouté lors de cette revue. `.gitignore` inchangé : aucun nouveau fichier à exclure identifié.
- Revue, corrections documentaires et actualisation du fichier de transfert hors dépôt générées par l’IA à la demande de Steve ; espaces Git vérifiés. Aucun staging ni commit réalisé par l’IA.

### 26/10/2026 — Afficher et masquer le mot de passe de connexion

- Première interaction client ajoutée dans la phase JavaScript souhaitée avant PHP : bouton natif de type `button` associé au champ par `aria-controls`, avec les classes CSS existantes. Soumission de connexion toujours désactivée.
- `setupPasswordToggle()` retrouve le champ et le bouton, quitte la fonction si un élément est absent, puis enregistre un écouteur de clic. Celui-ci alterne le type `password` / `text` et actualise le libellé avec `textContent`. Aucun traitement serveur ni nouvelle règle CSS.
- Code proposé et expliqué ligne par ligne par l’IA, saisi manuellement par Steve. Relecture des sources et rédaction de cette entrée réalisées par l’IA ; fonctionnement confirmé par Steve dans le navigateur. Aucun essai navigateur effectué par l’IA ; activation clavier de ce nouveau bouton non confirmée séparément.
- Steve a également confirmé les vérifications précédemment proposées sur les mini-cartes de configuration, notamment leur fonctionnement au clavier ; ne pas les considérer comme de nouveaux essais réalisés par l’IA.
- Suite proposée : rendre la fonction réutilisable pour les champs de création de compte, progressivement et sans duplication du traitement. Aucun staging ni commit effectué par l’IA ; notes pédagogiques conservées hors dépôt.

### 26/10/2026 — Réutilisation et boutons de révélation à l’inscription

- Steve a saisi la fonction paramétrée par identifiants et confirmé son fonctionnement sur la connexion. Lors du contrôle suivant, le bouton d’inscription ciblait correctement le premier champ mais se trouvait après les deux groupes ; la confirmation ne disposait pas encore de bouton ni d’appel dédié. Aucun défaut de correspondance des identifiants du premier bouton trouvé ; la cause de l’échec signalé par Steve n’est donc pas établie.
- À la demande explicite de Steve, l’IA a déplacé le premier bouton dans son `form-field`, ajouté le bouton de confirmation dans le sien et connecté ce dernier à la fonction partagée. Chaque bouton contrôle uniquement son champ.
- Deux paramètres de libellé avec valeurs par défaut permettent de conserver les appels existants tout en distinguant « Afficher/Masquer la confirmation du mot de passe ». Aucun changement CSS, serveur ou activation des soumissions.
- Vérifications IA : syntaxe JavaScript et simulation Node avec éléments simplifiés issus des identifiants HTML, couvrant les trois boutons, deux clics successifs, indépendance des champs, restauration des libellés, conservation des valeurs et absence des éléments propres à l’autre page. Contrôle Git des espaces réussi. Aucun essai navigateur effectué par l’IA ; rendu et comportement réels de l’inscription à confirmer par Steve. Aucun staging ni commit effectué.

### 26/10/2026 — Cohérence documentaire avant commit et suite pédagogique

- À la demande de Steve, revue des quatre fichiers Markdown du dépôt : README, plan, journal et documentation technique. README et plan actualisés pour les boutons de révélation, les contrôles des mini-cartes déjà confirmés par Steve et l’ordre d’apprentissage JavaScript avant PHP demandé par l’enseignant selon Steve. Schémas des dépendances synchronisés pour inclure l’interaction de mot de passe.
- Documentation technique inchangée : elle décrit toujours le produit cible et non l’inventaire des réalisations. Anciennes entrées du journal et bilan daté du 20/10 conservés comme historique ; les compléments du 26/10 précisent l’état actuel. Aucune validation navigateur supplémentaire déduite du seul accord pour préparer le commit.
- Prochain exercice proposé, non implémenté : aide immédiate à la correspondance des confirmations, d’abord mot de passe puis e-mail, sans activer les soumissions ni remplacer la future validation PHP. Un compteur pour la description du profil pourra ensuite introduire le traitement des chaînes et l’événement `input`, après définition de son utilité et de ses critères.
- Demande de Steve confirmée : premiers exemples saisis manuellement, explications détaillées et fiche d’apprentissage de fin de journée hors dépôt, centrée sur les interactions entre fichiers, événements/callbacks, paramètres/arguments, valeurs par défaut, portée des variables et vérifications. Fiche complète à préparer au bilan de séance ; aucun support personnel ajouté au dépôt.
- Mises à jour documentaires réalisées par l’IA. Contrôle des liens Markdown locaux, clôtures des blocs de code, concordance des schémas README/plan et espaces Git ; pas de nouvel essai navigateur. Message de commit proposé, staging et commit laissés à Steve.
- Suite confirmée par Steve : poursuivre les fonctionnalités JavaScript et conserver la matière des exercices pour une fiche personnelle détaillée, comme pour HTML/CSS et le chargeur initial. Une préparation de structure PHP/SQL et un transfert vers un nouvel agent sont envisagés ensuite ; aucun transfert ni travail backend engagé. Prochain petit ajout guidé : zone de retour associée au champ de confirmation du mot de passe, à saisir par Steve avant de connecter les événements JavaScript.

### 26/10/2026 — Zone de retour pour la confirmation du mot de passe

- À la demande de Steve de réaliser cet ajout, l’IA a ajouté un paragraphe vide `register-password-feedback` immédiatement après le champ de confirmation, avant son bouton de révélation, et l’a associé au champ avec `aria-describedby`.
- Cette étape prépare uniquement la destination du message ; comparaison et écouteurs JavaScript restent à implémenter. Aucune modification CSS ni activation de la soumission.
- Vérifications IA : identifiant unique, correspondance de la référence descriptive et emplacement dans le même `form-field` contrôlés dans les sources ; espaces Git vérifiés. Aucun essai navigateur ni commit effectué par l’IA. Explications de l’exercice à reprendre dans la fiche personnelle hors dépôt au bilan.

### 26/10/2026 — Comparaison JavaScript des mots de passe

- Code ajouté par l’IA à la demande de Steve : `setupPasswordConfirmation()` retrouve les deux champs et le paragraphe de retour, avec arrêt si l’un manque. Sa fonction interne `updateFeedback()` lit les valeurs exactes, efface le message si la confirmation est vide et indique correspondance ou différence autrement. Aucun retrait des espaces ni modification des valeurs saisies.
- Les deux champs écoutent l’événement `input` et partagent le même callback ; un appel initial synchronise le message avec les valeurs présentes lors du chargement. Pas de nouvelle règle CSS, de soumission activée, d’enregistrement ou de validation serveur. La correspondance ne mesure pas la robustesse du mot de passe.
- Vérifications IA : syntaxe et simulation Node réussies pour état initial, confirmation vide, différence, correspondance, modification de chaque champ, espace supplémentaire, effacement et éléments absents. Contrôle Git des espaces réussi. Aucun essai navigateur effectué par l’IA ; consignes de test fournies à Steve. README et checklist du plan précisés ; comparaison e-mail encore à faire. Aucun staging ni commit effectué.
- Notions à détailler dans la fiche personnelle de fin de journée hors dépôt : événement `input`, propriété `value`, comparaison stricte, fonction interne et portée des variables, référence de callback sans parenthèses et appel initial avec parenthèses.
- Steve confirme ensuite le bon fonctionnement dans le navigateur. README et checklist du plan synchronisés par l’IA ; cette confirmation ne constitue pas un essai navigateur réalisé par l’IA. Steve propose un commit puis un indicateur de robustesse : prochaine étape consignée, critères encore à définir et code non ajouté à ce stade. Contrôle Git des espaces réussi ; staging et commit laissés à Steve.

### 26/10/2026 — Première étape de l’indicateur de robustesse

- Après accord de Steve pour poursuivre, l’IA ajoute le paragraphe vide `register-password-strength` après le premier champ de mot de passe, avant son bouton, et l’associe au champ par `aria-describedby`. Cette étape HTML prépare le retour ; aucun calcul ni indicateur fonctionnel ajouté pour l’instant.
- Référence consultée : [OWASP, contrôles de robustesse des mots de passe](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html#implement-proper-password-strength-controls). Le choix de l’estimation reste à expliquer avant le JavaScript ; une simple longueur ou une liste de catégories de caractères ne suffira pas à déclarer un mot de passe sûr.
- Référence descriptive et identifiant contrôlés dans les sources, espaces Git vérifiés. Aucun essai navigateur, staging ou commit effectué par l’IA. Liens entre HTML, calcul et retour visuel à reprendre dans la fiche personnelle hors dépôt.

### 26/10/2026 — Conseil de mot de passe en JavaScript, sans CSS

- À la demande de Steve, ajout par l’IA de deux fonctions courtes : `getPasswordGuidance(password)` renvoie un texte sans modifier le DOM ; `setupPasswordGuidance()` retrouve le champ et le paragraphe, protège leur absence et actualise le texte au chargement et sur `input`.
- Ordre des contrôles : vide → aucun message ; présence d’une des six suites courantes ou répétition d’un seul caractère → conseil sur les motifs ; longueur inférieure à 15 caractères → conseil de longueur ; sinon → longueur suffisante pour ce repère, sans déclarer le mot de passe sûr. Liste volontairement limitée, sans dictionnaire exhaustif ni vérification des mots de passe compromis. Référence OWASP consultée à l’étape précédente ; seuil utilisé comme conseil client, pas comme validation serveur.
- Notions pour la fiche personnelle hors dépôt : fonction qui retourne une valeur, tableau et `some`, callback avec paramètre, `toLowerCase` et `includes`, expression régulière `^(.)\1+$` (un caractère répété), `Array.from(...).length` pour compter les points de code Unicode, séparation calcul/affichage. Les graphèmes composés peuvent contenir plusieurs points de code.
- Aucun ajout ni changement CSS. Indentation d’un attribut HTML corrigée ; README et plan synchronisés. Aucun mot de passe enregistré, affiché dans le message, transmis ni journalisé ; soumission inchangée.
- Vérifications IA : syntaxe et simulation Node réussies pour champ vide, seuil de longueur (dont Unicode), motifs courants insensibles à la casse, répétition, mise à jour par événement, effacement et éléments absents. Espaces Git vérifiés. Aucun essai navigateur par l’IA ; tests à effectuer par Steve. Code et documentation écrits par l’IA, aucun staging ni commit effectué.
- Steve confirme ensuite le bon fonctionnement dans le navigateur. En bref : la première fonction calcule un message, la seconde l’affiche sur l’événement `input` ; HTML fournit le paragraphe lié au champ par `aria-describedby`, sans CSS ajouté. Cette confirmation humaine complète les simulations, sans constituer un test navigateur réalisé par l’IA.
- Point d’arrêt JavaScript proposé : préparation d’un transfert hors dépôt pour cadrer PHP/SQL avant implémentation. Comparaison e-mail et compteur de description restent différés. Fiche personnelle détaillée JavaScript toujours à produire au bilan ; notes des notions conservées dans les entrées précédentes. Transfert et mises à jour documentaires rédigés par l’IA, aucun agent backend lancé ni code backend créé.

### 26/10/2026 — Fiche personnelle de révision JavaScript

- À la demande de Steve, fiche Markdown téléchargeable rédigée par l’IA hors dépôt : relations HTML/DOM/JavaScript, révélation réutilisable, paramètres et valeurs par défaut, événements et callbacks, portée et fermetures, comparaison des champs, calcul/affichage du conseil, tableaux, regex et Unicode, tests et questions corrigées.
- Sources actuelles relues ; les quatre fonctions reproduites dans la fiche correspondent au code actuel et les extraits JavaScript ont une syntaxe valide. Limites du conseil et distinction entre simulations IA et essais navigateur de Steve précisées. Aucun code applicatif changé, aucun staging ni commit effectué.

### 26/10/2026 — Inventaire local et proposition de cadrage PHP/SQL

- À la demande de Steve, lecture des deux copies du handoff hors dépôt, du README, du plan, de la spécification fonctionnelle, des dernières entrées du journal et des sources concernées. Handoff traité comme contexte à vérifier. État confirmé : sept pages HTML, fragments chargés par JavaScript, interactions de mot de passe et boutons de soumission désactivés ; aucun code PHP/SQL applicatif. Le dossier `backend/` existe mais est vide ; `.gitignore` est vide. Aucune instruction `AGENTS.md` trouvée dans le dépôt ou ses répertoires parents contrôlés.
- Git au départ : arbre propre sur `main`, sans avance/retard affiché par rapport à la référence locale `origin/main` ; dernier commit local `ec807df` (conseil de mot de passe). Aucun accès distant Git effectué : cela ne confirme pas l’état actuel du serveur GitHub.
- Vérifications en lecture seule par l’IA : PHP CLI 8.3.14 disponible via `C:/wamp64/bin/php/php8.3.14/php.exe`, configuration CLI chargée depuis son `php.ini`, pilotes PDO `mysql` et `sqlite` annoncés. Avertissement Xdebug : ouverture de son fichier de journal impossible ; les commandes PHP ont néanmoins retourné version et pilotes. Aucun réglage corrigé.
- Wampserver présent avec répertoires MySQL 9.1.0, MariaDB 11.5.2 et Apache 2.4.62.1. Versions des clients MySQL/MariaDB confirmées par leurs exécutables ; clients absents du PATH. Ports déclarés dans les configurations : MySQL 3306, MariaDB 3307. Les hôtes virtuels Apache lus ciblent d’autres projets, pas ce dépôt. Extension VS Code Live Server 5.7.10 présente, cohérente avec le lancement documenté ; aucun essai HTTP ni navigateur effectué pendant cette passe.
- Limites : inventaires des services et des ports en écoute refusés par l’environnement ; aucune connexion SQL, version du serveur en fonctionnement, base, identité SQL ou disponibilité effective du service validée. Aucun service démarré, aucune installation, aucun identifiant recherché ou utilisé.
- Proposition seulement : conserver `frontend/public/` comme racine HTTP ; placer progressivement les inclusions PHP dans `backend/includes/`, la configuration locale dans `backend/config/`, la connexion PDO dans `backend/db.php` et le schéma dans `backend/sql/schema.sql`. Ne créer ces éléments qu’au moment de leur utilisation. Exclure la configuration contenant des secrets de Git avant de la créer. Le chargeur de fragments actuel reste conservé jusqu’à une migration PHP délibérée ; la racine du dépôt ne devra pas être exposée par le futur serveur PHP.
- Modèle initial proposé, non validé ni créé : `users` (identifiant, username/e-mail uniques, empreinte de mot de passe, rôle étudiant/parrain), `profiles` (clé primaire également étrangère vers users), `interests` et `profile_interests`, `help_domains` et `profile_help_domains`, puis `mentorship_requests` (étudiant, parrain, statut, dates). Clés composées des associations pour éviter les doublons ; domaines partagés, interprétés comme besoins ou aide proposée selon le rôle. Une demande acceptée représente d’abord la relation, sans table de parrainage dupliquant son état. Rôles des participants et autorisation de consulter le contact à contrôler côté PHP. Langues, photo et autres champs prévus au MVP restent à détailler dans un incrément du modèle ; règles de nouvelle demande après refus, cumul/changement des rôles et fin de relation à arbitrer avant leur implémentation.
- Première étape proposée à saisir par Steve : une page PHP d’exercice isolée générant une phrase HTML, sans base ni conversion de page existante. Le serveur intégré PHP avec racine explicite pourra être utilisé lorsque cette étape sera choisie ; aucune commande de lancement exécutée. Critères futurs : phrase rendue dans le navigateur, code PHP absent de la réponse HTML, pages statiques et fragments toujours accessibles. Référence technique consultée : [manuel PHP, serveur intégré et option de racine publique](https://www.php.net/manual/en/features.commandline.webserver.php).
- Inventaire, proposition et présente entrée rédigés par l’IA ; aucun code applicatif, support pédagogique détaillé, staging ou commit créé pendant ce cadrage. Seul le journal est modifié. Vérification documentaire et contrôle Git des espaces effectués ; aucun test fonctionnel PHP/SQL revendiqué. Steve conserve la saisie des premiers exemples et tous les staging/commits.

### 26/10/2026 — Création du scaffold backend

- À la demande explicite de Steve, création par l’IA des dossiers `backend/includes/`, `backend/config/` et `backend/sql/`, avec `header.php`, `footer.php`, `database.local.php.example`, `database.local.php` et `schema.sql`, ainsi que `backend/db.php`.
- Fichiers réservés aux prochaines étapes : commentaires explicatifs uniquement, sans rendu, chargement de configuration, connexion PDO ni instruction SQL exécutable. Aucun identifiant ajouté. Le modèle de configuration `.example` est versionnable ; la copie locale `backend/config/database.local.php` est exclue par une règle précise ajoutée à `.gitignore`.
- Aucun fichier frontend modifié : pages HTML, fragments, chargement JavaScript, formulaires désactivés et prévisualisation Live Server conservés. Aucun serveur démarré ni installation effectuée. Les premiers exemples fonctionnels restent à saisir par Steve.
- Vérifications IA : syntaxe des cinq fichiers PHP contrôlée avec `php -n -l` (configuration locale PHP non chargée pour ce contrôle), exclusion de la configuration locale confirmée par `git check-ignore`, absence de différence frontend et contrôle Git des espaces réussis. Aucun essai navigateur, connexion SQL ni exécution de schéma. Fichiers et présente entrée écrits par l’IA ; aucun staging ni commit effectué.

### 26/10/2026 — Critères de sécurité intégrés au plan

- Steve demande de prendre en compte la sécurité dès le début du développement. L’IA ajoute au plan une rubrique transversale associant protections et vérifications à chaque étape : racine publique/secrets, PDO et droits SQL, validation et encodage des sorties, CSRF, mots de passe et limitation des tentatives, sessions et autorisations, uploads et déploiement. La revue finale est conservée comme complément.
- Références officielles OWASP (injection SQL, CSRF) et PHP (sessions) consultées et liées dans le plan. Critères marqués comme futurs, sans déclarer ces protections implémentées. Sécurité et performance distinguées ; aucune abstraction ni installation ajoutée.
- Plan et présente entrée rédigés par l’IA. Différence documentaire relue et contrôle Git des espaces réussi. Aucun code applicatif modifié, test de sécurité exécuté, staging ou commit effectué ; prévisualisation actuelle conservée.

### 26/10/2026 — Hébergement différé et accompagnement pédagogique

- À la demande de Steve, discussion Azrael/Vercel consignée dans le plan comme point à revoir. Exigence Azrael rapportée par Steve ; caractéristiques du serveur encore inconnues. Hébergement précoce de test proposé, sans décision ni déploiement. Références Vercel consultées pendant la discussion précédente conservées dans le plan.
- Méthode pédagogique précisée pour PHP/SQL : expliquer l’utilité et les dépendances de chaque fichier, puis chaque ligne des premiers exemples avant saisie par Steve et vérification progressive. Bilan quotidien détaillé hors dépôt, en complément des explications pendant la séance.
- Documentation rédigée par l’IA ; différence relue et contrôle Git des espaces réussi. Aucun fichier applicatif créé ou modifié, aucun test navigateur/PHP/SQL, staging ou commit effectué lors de cette étape. L’exercice PHP proposé reste à saisir.

### 26/10/2026 — Essai de palette jaune et bleu marine

- À la demande de Steve, conservation de la surface jaune principale `#FBB609` et modification des variables existantes : texte `#252A34`, fond de page blanc chaud `#FAF9F6`, bordures `#736344`, actions et focus bleu marine `#203653`. Blanc des champs et du texte sur les actions conservé, notation harmonisée en `#FFFFFF`.
- Aucun ajout de classe, variable, règle CSS ou dépendance ; répercussion sur les composants qui consomment ces valeurs, y compris header/footer, cartes et boutons. Palette provisoire à consulter dans le navigateur ; couleurs des boutons désactivés toujours atténuées par leur opacité existante.
- CSS et présente entrée générés et écrits par l’IA à la demande de Steve. Contrôle Git des espaces effectué ; rendu et validation des contrastes restent à confirmer. Autres modifications documentaires déjà présentes conservées ; commit laissé à Steve.

### 26/10/2026 — Contraste visuel renforcé du header/footer

- Après le premier essai jugé trop subtil par Steve, application du bleu marine au header/footer et de texte blanc chaud, en conservant les cartes et choix jaunes et le fond de page blanc chaud.
- Deux variables ajoutées pour les éléments communs : `--color-header-footer`, initialement liée à `--color-action`, et `--color-on-header-footer`. Les couleurs du header/footer peuvent désormais évoluer indépendamment des surfaces des cartes.
- Marque et liens du footer héritent de la couleur de leur conteneur. Contours de focus correspondants en `currentColor` pour rester visibles sur le fond sombre. Aucune modification HTML/JavaScript ou de disposition.
- CSS et présente entrée générés et écrits par l’IA à la demande de Steve. Différence et espaces Git contrôlés ; rendu à consulter par Steve avant validation. Palette toujours provisoire ; commit laissé à Steve.

### 26/10/2026 — Statut provisoire de la direction visuelle

- Steve précise que la palette jaune/bleu actuelle reste un essai, sans validation définitive : l’intention est une interface moderne, accueillante, tournée vers les interactions sociales entre jeunes étudiants, avec de futurs visuels cartoon dans un esprit Discord.
- Le jaune reste la couleur principale souhaitée. Le bleu marine testé et sa répartition sont à réévaluer ; aucune nouvelle couleur ou illustration ajoutée lors de cette clarification.
- Changements CSS limités à la palette et à son application : valeurs centralisées dans `:root`, deux variables dédiées au header/footer, héritage de leur texte et contours de focus adaptés. Aucun changement de disposition ou de JavaScript dans cet essai visuel.
- Steve travaille également sur PHP en parallèle. Cette entrée concerne uniquement la direction visuelle ; elle ne décrit ni ne valide l’avancement PHP. Aucun fichier PHP ni autre travail parallèle modifié pendant cette mise à jour.
- Entrée générée et écrite par l’IA à la demande de Steve. Contrôle Git des espaces effectué ; commit laissé à Steve.

### 26/10/2026 — Essai visuel plus ludique bleu vif / jaune doux

- Steve autorise une direction plus expressive, y compris la révision du jaune. Remplacement des seules valeurs existantes dans `:root` : texte bleu nuit `#25264B`, fond légèrement lavande `#F5F4FF`, surfaces jaune doux `#FFE179`, bordures bleu violacé `#454783`, actions `#454BCE`, header/footer bleu vif `#5056DF` avec texte blanc. Le header/footer utilise désormais une valeur distincte de celle des actions.
- Aucune classe, variable ou règle supplémentaire ; mise en page, typographie, états et logique conservés. Essai de palette pour consultation, sans nouvelle illustration ni décision de direction artistique définitive.
- Calcul des contrastes des couleurs opaques : texte/fond 13.22:1, texte/carte 11.18:1, blanc/action 6.67:1, blanc/header-footer 5.62:1 et texte secondaire/jaune 5.17:1. Ces cinq couples dépassent 4.5:1 ; cela ne constitue pas une validation globale d’accessibilité, des états filtrés ou des boutons désactivés.
- CSS et présente entrée générés et écrits par l’IA à la demande de Steve. Espaces Git vérifiés ; rendu navigateur à consulter par Steve. Travail PHP parallèle laissé séparé et inchangé ; commit laissé à Steve.

### 26/10/2026 — Retour à la palette précédente

- Steve ne retient pas l’essai bleu vif / jaune doux et demande son retrait. Restauration des seules valeurs de couleur antérieures : jaune `#FBB609`, bleu marine `#203653`, fond blanc chaud `#FAF9F6`, texte `#252A34`, bordures `#736344` ; header/footer à nouveau liés à la couleur d’action avec texte blanc chaud.
- L’essai précédent reste dans le journal comme historique, sans constituer une direction validée. Couleur du fond et équilibre général de la palette à reconsidérer avant un prochain essai.
- Restauration CSS et présente entrée générées et écrites par l’IA à la demande de Steve. Espaces Git vérifiés. Aucun changement de disposition, de JavaScript ni du travail PHP parallèle ; commit laissé à Steve.

### 26/10/2026 — Bleu vif rétabli avec le jaune original

- Après clarification, Steve choisit de restaurer les couleurs de l’essai bleu vif tout en conservant le jaune original `#FBB609` pour les surfaces.
- Valeurs existantes actualisées : texte `#25264B`, fond lavande très pâle `#F5F4FF`, bordures `#454783`, actions `#454BCE`, header/footer `#5056DF` et texte blanc. Aucun ajout de règle, variable ou classe ; travail PHP parallèle inchangé.
- Modification CSS et présente entrée générées et écrites par l’IA à la demande de Steve. Espaces Git vérifiés ; combinaison à consulter dans le navigateur. Les mesures de contraste de l’essai précédent sur le jaune doux ne décrivent pas ce jaune rétabli. Commit laissé à Steve.

### 26/10/2026 — Texte sombre sur les surfaces jaunes

- Steve conserve la combinaison bleu vif / fond lavande pâle / jaune original, mais demande un texte noir plutôt que bleu sur le jaune. Variable `--color-text` ramenée au quasi-noir `#222222` et texte de `.button--secondary` relié à cette variable plutôt qu’à la couleur d’action.
- Texte courant, champs et tags suivent ainsi la même couleur sombre. Texte blanc sur les actions bleues et le header/footer conservé ; bordures et focus bleus inchangés. Aucune nouvelle variable, classe ou règle.
- CSS et présente entrée générés et écrits par l’IA à la demande de Steve. Espaces Git vérifiés ; travail PHP parallèle inchangé et commit laissé à Steve.

### 26/10/2026 — Essai de la palette de référence cartoon

- À la demande de Steve après partage de sa palette précédente, essai des couleurs proposées : fond crème `#E9E6DD`, cartes jaunes `#E4CF72`, actions vertes `#64CE80`, header/footer saumon `#CB5A52`, texte et bordures quasi-noirs `#111113`. Champs blancs conservés ; rose et bleu de la référence non ajoutés.
- Modification des valeurs de couleur existantes. Bordure des boutons, contours de focus des contrôles et contour des tags sélectionnés reliés à `--color-border` plutôt qu’au vert d’action pour conserver des repères sombres sur les fonds clairs. Aucun ajout de classe, variable ou règle, aucune modification des épaisseurs, arrondis, disposition, HTML ou JavaScript.
- Contrastes calculés des couples opaques : texte/fond 15.11:1, texte/jaune 12.10:1, texte/vert 9.59:1, texte/saumon 4.60:1 et texte/champ blanc 18.86:1. Ces cinq couples dépassent 4.5:1 ; états désactivés et filtrés non couverts par ces mesures, sans déclaration de conformité globale.
- CSS et présente entrée générés et écrits par l’IA à la demande de Steve. Différence et espaces Git contrôlés ; rendu navigateur à consulter avant validation. Travail PHP parallèle inchangé ; commit laissé à Steve.

### 26/10/2026 — Header/footer charbon pour équilibrer la palette

- Steve conserve le fond crème, les cartes jaunes et les actions vertes, mais ne retient pas le saumon. Modification des deux seules variables header/footer : fond charbon `#242426` et texte crème `#E9E6DD`.
- Avant commit, Steve précise que le charbon reste à reconsidérer : cette teinte n’est pas validée définitivement. Note ajoutée par l’IA à sa demande.
- Les liens et contours de focus du header/footer suivent déjà leur couleur de texte par héritage et `currentColor`. Aucun autre style, HTML, JavaScript ou travail PHP modifié.
- CSS et présente entrée générés et écrits par l’IA à la demande de Steve. Espaces Git vérifiés ; rendu à consulter par Steve. Commit laissé à Steve.

### 26/10/2026 — Revue de cohérence frontend avant poursuite PHP

- Après le commit palette `843666b`, contrôle des sept pages : structure, titres principaux, labels, identifiants et références ARIA (dont contrôles des mots de passe), chemins locaux, classes présentes dans la feuille commune et soumissions désactivées. Aucun écart bloquant relevé dans ces contrôles sources.
- Contenus de secours header/footer comparés aux fragments partagés : cohérents sur toutes les pages qui les chargent. Palette commune crème/jaune/vert/charbon et texte sombre appliqués via variables ; charbon toujours à reconsidérer. États de focus et de sélection distincts des couleurs de remplissage.
- Syntaxe du JavaScript actuel vérifiée, y compris les interactions de mots de passe ajoutées dans le travail parallèle. Variables CSS définies, accolades équilibrées, SVG XML, liens documentaires et clôture des blocs Markdown contrôlés. Aucun nouveau test navigateur ni validation CSS complète pendant cette revue.
- Écarts de périmètre conservés : pas de navigation conditionnée par session/rôle ; profil fictif non relié au formulaire ; configuration encore orientée étudiant ; e-mails non comparés. Le bloc daté du 20/10 du plan reste un instantané antérieur et ne décrit pas les nouvelles interactions du 26/10 ; sa mention de surface partagée avec le header/footer a été dépassée par les essais de palette consignés ci-dessus.
- Fichiers préparatoires PHP/SQL désormais visibles dans `backend/` : existence constatée seulement, sans lecture des configurations privées ni revue ou modification de ce travail parallèle. L’état PHP et les prochains changements de routes/inclusions sont à documenter dans cette étape séparée ; cette revue ne les valide pas.
- Revue et présente entrée générées et écrites par l’IA à la demande de Steve. Aucun changement applicatif réalisé ; espaces Git vérifiés, commit laissé à Steve.

### 27/10/2026 — Confirmation des e-mails et réutilisation du JavaScript

- Après reprise demandée par Steve, arbre Git propre constaté avant modification. Lecture du JavaScript et des groupes de formulaire actuels ; fichiers préparatoires backend repérés, sans modification ni revue de leurs configurations.
- L’IA remplace `setupPasswordConfirmation()` par `setupFieldConfirmation(inputId, confirmationId, feedbackId, matchMessage, mismatchMessage)`. Le mécanisme est conservé : références DOM, garde-fou si élément absent, message vide pour confirmation vide, comparaison exacte et écoute de `input` sur les deux champs. Deux appels fournissent les identifiants et textes propres aux mots de passe et aux e-mails, sans duplication du traitement.
- Ajout du paragraphe `register-email-feedback` après la confirmation e-mail, associé par `aria-describedby`. Aucune normalisation de casse ni modification des valeurs ; le message décrit seulement l’égalité des saisies, pas la validité du format ni la possession de l’adresse. Validation serveur et soumissions désactivées conservées. Aucun CSS ajouté.
- Code et documentation rédigés par l’IA. Syntaxe et simulations Node réussies : vide, différence, correspondance, modification de chaque champ, casse, espaces, effacement, indépendance des paires, fonctionnement des révélations et du conseil de mot de passe, éléments absents. Identifiants HTML uniques et références ARIA contrôlés, espaces Git vérifiés. Aucun nouvel essai navigateur effectué par l’IA ; consignes fournies à Steve.
- README et checklist du plan synchronisés, fiche personnelle JavaScript complétée hors dépôt pour expliquer les cinq paramètres et la conservation du comportement. Compteur de description et filtrage proposés ensuite, sans implémentation dans cette étape. Aucun staging ni commit effectué par l’IA.
- Steve confirme ensuite que les interactions fonctionnent toujours dans le navigateur. Statut du README et de la checklist actualisé par l’IA avant le commit laissé à Steve ; aucun nouvel essai navigateur réalisé par l’IA. Prochain exercice : compteur de description sans limite métier arbitraire ; champ existant relu, aucun code de compteur ajouté dans ce commit.

### 27/10/2026 — Compteur de description du profil

- Steve a saisi le paragraphe `profile-description-count` et sa référence `aria-describedby` sur le textarea. Au contrôle initial, seul ce fichier HTML était modifié. L’IA ajoute `setupCharacterCounter(inputId, counterId)` : recherche des éléments, garde-fou, calcul sur `input` et initialisation immédiate.
- `Array.from(input.value).length` compte les points de code Unicode, espaces et retours à la ligne compris. Le ternaire choisit le libellé singulier/pluriel et un littéral de gabarit compose le texte. Ce compteur ne compte pas les graphèmes composés ; aucune limite de longueur ni règle métier ajoutée. Aucun CSS ou backend modifié, aucune sauvegarde ou soumission activée.
- Vérifications IA : syntaxe, référence HTML unique et simulation Node réussies pour contenu prérempli, zéro/un/plusieurs caractères, changement équivalent à un collage, effacement, espaces, retours à la ligne, emoji simple, accent combiné, valeurs conservées et éléments absents. Espaces Git vérifiés ; aucun essai navigateur effectué par l’IA. Tests réels de saisie/collage/effacement à confirmer par Steve.
- Attribution : HTML saisi par Steve ; JavaScript et mises à jour documentaires par l’IA. README/plan et fiche personnelle hors dépôt actualisés. Aucun staging ni commit effectué par l’IA.

### 27/10/2026 — Essai de saumon pâle pour le header/footer

- À la demande de Steve, remplacement de la couleur actuellement jaune du header/footer par un saumon très clair `#F2D6D0` dans la variable partagée ; texte quasi-noir `#111113` déjà présent et conservé.
- Cartes jaunes, actions vertes, fond crème et autres styles conservés. Liens et contours de focus suivent la couleur de texte existante par héritage et `currentColor` ; aucune nouvelle règle, classe ou variable.
- CSS et présente entrée générés et écrits par l’IA à la demande de Steve. Espaces Git vérifiés ; rendu à consulter avant validation. Modifications parallèles déjà présentes conservées et aucun fichier PHP modifié ; commit laissé à Steve.

### 27/10/2026 — Ajustement léger du saumon

- À la demande de Steve, saumon du header/footer légèrement foncé : `--color-header-footer` passe de `#F2D6D0` à `#EBC3BA`. Texte et reste de la palette conservés.
- Modification de cette seule valeur CSS et note générées par l’IA ; espaces Git vérifiés, autres travaux parallèles inchangés. Rendu à consulter par Steve ; commit laissé à Steve.

### 27/10/2026 — Limite de 500 pour la description

- Steve confirme avoir commité le compteur avec ses changements de palette ; arbre propre constaté au départ. L’entrée du compteur était déjà présente dans le journal. Il choisit explicitement une limite de 500.
- L’IA ajoute `maxlength="500"` au textarea et adapte le compteur en `nombre / limite caractères`. JavaScript lit `input.maxLength`, ce qui garde la valeur HTML comme référence pour la limite. Le HTML initial affiche `0 / 500 caractères`.
- `input.value.length` remplace `Array.from(input.value).length` pour compter les mêmes unités UTF-16 que le `maxlength` natif ; un emoji simple tel que 🙂 compte désormais pour deux unités. Le navigateur gère la limite de saisie, JavaScript affiche le compte sans tronquer la valeur ni masquer un dépassement provenant d’un autre script. Validation serveur future nécessaire ; soumission toujours désactivée. Aucun CSS ni backend modifié.
- Référence consultée : [MDN — maxlength](https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/maxlength). Simulations IA réussies : initialisation, vide, un caractère, 499/500, dépassement assigné par script, Unicode, changement de limite et absence des éléments ; syntaxe et espaces Git contrôlés. Saisie et collage au-delà de la limite restent à tester dans le navigateur par Steve ; aucun essai navigateur effectué par l’IA.
- Code et documentation actualisés par l’IA, fiche personnelle complétée hors dépôt. Aucun staging ni commit effectué par l’IA.

### 27/10/2026 — Hiérarchie typographique et unité d’espacement

- À la demande de Steve, première passe de typographie/espacement avant une prochaine revue du header/footer. Police système existante conservée, sans téléchargement de fonte ni ajout de dépendance.
- Tailles explicites : h1 fluide via `clamp` de 1.75rem à 2.5rem, h2 de 1.25rem à 1.5rem, h3 à 1.125rem. Interligne des titres à 1.2, texte courant de 1.5 à 1.6 ; ligne des boutons inchangée à 1.5. Les titres peuvent revenir à la ligne et ne reçoivent pas de hauteur fixe.
- Ajout d’une seule variable `--space: 1rem`, réutilisée dans marges, paddings et gaps existants avec `var` et `calc`. Valeurs numériques des espacements existants conservées, y compris fractions 0.25/0.5/0.75/1.25/1.5 ; padding fin de 0.625rem des contrôles laissé en place. Tailles de police, rayons, dimensions d’avatar et hauteurs minimales ne dépendent pas de cette unité.
- Ajout d’une marge au paragraphe qui suit directement une `request-card`, pour séparer la dernière suggestion du message « Aucun de ces profils… ». Aucune classe supplémentaire, aucun changement de palette, HTML, JavaScript ou travail PHP.
- Point du plan sur les variables d’espacement marqué traité pour la mise en page ; autres retours enseignant conservés ouverts. Le header/footer consomme la même unité pour ses espacements existants, sans refonte de son contenu ni de sa disposition.
- CSS et documentation générés et écrits par l’IA à la demande de Steve. Références de variables, accolades et espaces Git contrôlés. Bornes de tailles vérifiées par calcul à 375, 768 et 1440px avec racine 16px ; ce calcul ne remplace pas une vérification navigateur. Rendu mobile/desktop et zoom à consulter par Steve avant validation ; commit laissé à Steve.

### 27/10/2026 — Alignement responsive du header/footer

- Avant intervention, arbre Git propre et commit `ac9cfc3` constatés. Les entrées « Limite de 500 pour la description » et « Hiérarchie typographique et unité d’espacement » décrivent séparément les changements JavaScript/HTML et CSS ; aucun chevauchement de responsabilité relevé dans leur contenu.
- À la demande de Steve de poursuivre sur le header/footer, modification CSS seulement : `.site-brand` passe en `inline-flex` avec centrage vertical et hauteur minimale de 2.75rem pour agrandir la cible du lien d’accueil sans imposer une hauteur fixe au texte.
- Footer : remplacement de la colonne forcée par une ligne flexible avec retour à la ligne, centrage vertical et répartition de l’espace. Navigation et texte peuvent partager une ligne si la place suffit, sinon reviennent à la ligne naturellement. Gap existant fondé sur `--space` conservé, sans media query ni classe supplémentaire ; footer toujours dans le flux normal.
- Conservation des classes et du découpage HTML actuel : la mise en page s’applique aussi aux futurs fragments inclus par PHP. Aucun changement au chargeur JavaScript, aux formulaires, aux liens ni au travail PHP parallèle ; migration des inclusions toujours à réaliser dans cette étape séparée.
- CSS et présente entrée générés et écrits par l’IA à la demande de Steve. Différence, références de variables, accolades et espaces Git contrôlés ; affichage sur petites/grandes largeurs et clic/focus du lien à confirmer dans le navigateur par Steve. Commit laissé à Steve.

### 27/10/2026 — Ombre franche des boutons

- À la demande de Steve après partage d’une référence visuelle, ajout de `box-shadow: 3px 3px 0 var(--color-border)` dans la règle commune `.button`. Décalage de 3px vers la droite et le bas, sans flou, pour un relief graphique similaire à la référence.
- Une seule déclaration ajoutée, couleur de bordure existante réutilisée ; aucune nouvelle classe ou variable. Bordure, arrondi et disposition conservés. Effet commun aux boutons et liens `.button`, y compris la variante secondaire ; l’opacité des contrôles désactivés atténue aussi leur ombre.
- Aucune nouvelle animation de clic : effet de pression existant conservé, raffinement interactif reporté à la demande de Steve. Aucun HTML, JavaScript ou fichier PHP modifié.
- CSS et présente entrée générés et écrits par l’IA à la demande de Steve. Différence et espaces Git contrôlés ; rendu et absence de débordement à vérifier dans le navigateur par Steve. Commit laissé à Steve.

### 27/10/2026 — Relief commun des cartes et boutons

- À la demande de Steve, extension de l’ombre franche aux cartes de profils/demandes (`request-card`), panneaux (`form-panel`) et mini-cartes de sélection (`tag-options label`), via une règle groupée sans nouvelle classe. Pastilles de lecture `tag-list` conservées sans relief supplémentaire.
- Ajout d’une variable partagée `--shadow-raised: 3px 3px 0 var(--color-border)` et réutilisation sur les boutons : modification du relief désormais centralisée. État sélectionné des mini-cartes adapté pour cumuler le contour intérieur existant et l’ombre extérieure, sans effacer cette dernière.
- CSS et présente entrée générés et écrits par l’IA à la demande de Steve. Différence et espaces Git contrôlés ; rendu mobile et état sélectionné à vérifier dans le navigateur. Aucun HTML, JavaScript ou travail PHP parallèle modifié ; commit laissé à Steve.

### 27/10/2026 — Navigation principale conservée dans le footer

- Steve confirme que la navigation principale reste dans le footer pour le moment. Header limité à l’identité du projet et au lien d’accueil ; variantes selon connexion/rôle et destinations détaillées encore à définir, avec rendu prévu côté PHP.
- Décision ajoutée au plan et présente synthèse rédigées par l’IA. Aucun changement applicatif ou de positionnement du footer ; espaces Git vérifiés. Commit laissé à Steve.

### 27/10/2026 — Navigation persistante mobile différée

- Après discussion d’une barre de navigation toujours visible en bas sur mobile, Steve demande de mettre l’idée en attente et d’y revenir ultérieurement. Point de suivi ajouté au plan ; footer conservé dans le flux normal, sans modification CSS/HTML/JavaScript ou PHP.
- Note et mise à jour documentaire rédigées par l’IA à la demande de Steve ; espaces Git vérifiés. Commit laissé à Steve.

### 27/10/2026 — Sélections des intérêts et besoins : compteur et désélection

- À la demande de Steve, ajout de `profile-interests` et `profile-needs` sur les deux fieldsets, d’un paragraphe de statut et d’un bouton natif « Tout désélectionner » dans chacun. Fieldsets, légendes et treize cases natives avec leurs noms/valeurs sont conservés ; la formulation du deuxième groupe reste orientée étudiant, sans nouvelle gestion du rôle.
- `setupTagSelection(groupId)` prépare une interaction indépendante par groupe : sélection DOM limitée au fieldset, compteur des cases `:checked`, singulier/pluriel et bouton désactivé lorsque rien n’est coché. Un écouteur `change` sur le groupe reçoit les changements remontés depuis les cases. Le bouton parcourt les cases avec `forEach`, affecte `checked = false`, replace le focus sur la première case puis recalcule le statut. L’appel initial prend aussi en compte d’éventuelles cases précochées.
- La modification de `.checked` par script ne déclenche pas automatiquement `change` : l’actualisation est appelée explicitement après la boucle. Pas de limite de sélection, de sauvegarde, de requête réseau ou de CSS supplémentaire. Apparence existante réutilisée ; validation et enregistrement futurs restent côté PHP. Filtrage des profils réservé à PHP/SQL après clarification de Steve, proposition JavaScript antérieure abandonnée.
- Vérifications IA : syntaxe et simulations Node réussies pour zéro/une/plusieurs sélections, préselection, groupes indépendants, désélection, toutes les options, décochage manuel, cible du focus et éléments manquants. Treize noms/valeurs de cases comparés à la version Git, boutons de type `button`, statuts et soumission toujours désactivée contrôlés. La remontée réelle des événements, le focus clavier et le rendu restent à vérifier dans le navigateur par Steve ; aucun essai navigateur réalisé par l’IA.
- JavaScript, HTML, mises à jour README/plan et nouvelle fiche pédagogique Markdown hors dépôt rédigés par l’IA. Explications et checklist fournies à Steve ; message de commit proposé, aucun staging ni commit effectué. Les modifications documentaires de navigation déjà présentes au départ sont conservées.

### 27/10/2026 — Sélection de toutes les options par groupe

- À la demande de Steve, ajout d’un bouton natif « Tout sélectionner » avant « Tout désélectionner » dans chacun des deux groupes. Conteneur `request-actions` existant réutilisé pour l’alignement horizontal avec retour à la ligne selon la largeur ; aucune nouvelle règle CSS.
- Traitement partagé par `setSelection(checked)` : `true` coche toutes les cases du groupe, `false` les décoche. Les deux boutons appellent cette fonction ; focus sur la première case et actualisation du statut conservés. « Tout sélectionner » se désactive lorsque toutes les cases sont cochées ; « Tout désélectionner » lorsque rien n’est coché. Les changements manuels réactualisent les deux états.
- Vérifications IA : syntaxe et simulations Node réussies pour sélection/désélection complète, état partiel, préselection, groupes indépendants, cible du focus et contrôles manquants. Présence des deux boutons dans le même conteneur flexible contrôlée dans le HTML. Disposition réelle, retour à la ligne et clavier restent à confirmer par Steve dans le navigateur ; aucun essai navigateur effectué par l’IA.
- HTML, JavaScript, README/plan et complément de fiche hors dépôt rédigés par l’IA. Aucune modification PHP, CSS ou activation des soumissions ; espaces Git vérifiés, aucun staging ni commit effectué.

### 27/10/2026 — Synchronisation documentaire après revue globale

- À la demande de Steve, correction documentaire sans modification applicative : arborescence versionnée du plan actualisée au 27/10 avec les placeholders backend, et précision que la configuration locale est exclue de Git. Suppression de la phrase annonçant ces dossiers comme futurs.
- Consolidation des anciens bilans 20/10 et 26/10 du plan en un état actuel unique : confirmations, compteur limité à 500, actions de sélection groupée, styles partagés, soumissions désactivées et scaffold backend non fonctionnel. Prochaines étapes périmées retirées ; essais navigateur restant à effectuer conservés ouverts. Historique détaillé maintenu dans les entrées antérieures du journal.
- README aligné sur les couleurs/espacements/ombres actuels, l’existence des placeholders backend et le footer textuel présent. Schémas README/plan synchronisés avec un nœud compact pour les interactions des formulaires. Reprise du footer et navigation persistante restent différées, sans nouveau développement.
- Documentation technique fonctionnelle relue et laissée inchangée : pas de décision produit à modifier. Aucun fichier d’apprentissage personnel ajouté au dépôt.
- Vérifications de la revue précédente : structure, labels/références, chemins et classes des sept pages, parité des fallbacks, variables/accolades CSS, SVG et syntaxe JavaScript ; simulations des interactions et du chargeur réussies. Placeholders PHP exécutables lintés sans chargement du php.ini, exclusion de la configuration locale confirmée ; aucune connexion SQL ni configuration privée lue. Aucun essai navigateur ni validation CSS complète effectué par l’IA.
- Mises à jour et présente entrée rédigées par l’IA à la demande de Steve. Liens documentaires locaux, blocs de code, concordance des schémas, arborescence et espaces Git vérifiés. Seuls README, plan et journal modifiés ; staging et commit laissés à Steve.

### 28/10/2026 — Pression des boutons cohérente avec le relief

- À la demande de Steve, remplacement du simple assombrissement dans la règle `.button:not(:disabled):active` par un décalage vers le bas/droite et la suppression temporaire de l’ombre. Le bouton rejoint ainsi la position de son ombre pendant la pression, puis reprend son aspect au relâchement.
- Une seule variable ajoutée, `--shadow-offset: 3px`, partagée par les deux décalages de `--shadow-raised` et la translation du bouton. Couleurs, géométrie des cartes et classes existantes conservées ; aucun nouvel écouteur JavaScript, temporisation ou règle de transition. La transformation visuelle ne réorganise pas les éléments voisins.
- Liens `.button` toujours sans soulignement grâce à la déclaration commune existante `text-decoration: none`. Focus clavier conservé, contrôles désactivés exclus de l’effet. Liens ordinaires du header/footer inchangés.
- Personnalisation des cases à cocher réservée à l’étape suivante : leur apparence native n’est pas modifiée dans cette passe.
- CSS et présente entrée générés et écrits par l’IA à la demande de Steve. Références de variables, différence et espaces Git contrôlés ; pression/relâchement, focus clavier et petits écrans à confirmer dans le navigateur par Steve. Aucun HTML ni travail PHP/JavaScript parallèle modifié ; commit laissé à Steve.

### 28/10/2026 — Retour à la connexion présenté en bouton

- Steve confirme les tests du nouvel effet de pression des boutons avant cette étape ; aucun essai navigateur supplémentaire effectué par l’IA.
- À sa demande, remplacement du paragraphe contenant le lien de connexion dans `createprofile.html` par un lien portant les classes existantes `button button--secondary`, avec le libellé « Déjà un compte ? Connecte-toi » et la destination `login.html` conservée. Il reste sémantiquement un lien de navigation.
- Apparence, focus, absence de soulignement et effet de pression réutilisés sans nouvelle déclaration CSS ni JavaScript. Disposition en colonne du formulaire conservée. Personnalisation et interaction visuelle des choix de listes à traiter à l’étape suivante.
- HTML et présente entrée générés et écrits par l’IA à la demande de Steve. Destination locale et espaces Git vérifiés ; rendu du lien à confirmer par Steve. Aucun travail PHP parallèle modifié ; commit laissé à Steve.

### 28/10/2026 — États visuels des mini-cartes de sélection

- Après le commit des boutons par Steve, personnalisation CSS des choix intérêts/besoins à sa demande : `accent-color` des cases natives reliée au texte sombre pour remplacer l’accent bleu par défaut ; aucune reconstruction du contrôle ni masquage de la case.
- Une mini-carte cochée prend le fond vert `--color-action`, en conservant son texte sombre, le contour intérieur et l’ombre partagée. Carte non cochée toujours jaune. Les sélections effectuées par les boutons de groupe utilisent aussi ce rendu puisque le CSS lit l’état natif `:checked`.
- Sélecteur `.tag-options label:has(input:enabled):active` ajouté à la règle de pression existante des boutons : translation selon `--shadow-offset` et retrait temporaire de l’ombre. Sa spécificité permet de conserver l’effet pressé même sur une carte déjà cochée. Aucune transition ou animation JavaScript ajoutée ; focus clavier existant conservé. Le rendu exact de la coche native reste dépendant du navigateur.
- Aucun ajout de classe ou variable ; seules une règle d’accent natif, une déclaration de fond sélectionné et l’extension du sélecteur de pression sont nécessaires. HTML, logique de sélection/compteurs, JavaScript et PHP inchangés.
- CSS et présente entrée générés et écrits par l’IA à la demande de Steve. Variables, accolades, différence et espaces Git contrôlés ; clic sur case/texte, décochage, sélection groupée, Tab/Espace et état pressé à vérifier dans le navigateur par Steve. Commit laissé à Steve.

### 28/10/2026 — Sélection groupée : défilement et retour tactile

- Steve signale un retour en haut du groupe et un effet pressé peu visible après alternance des actions en émulation mobile Chrome ; comportement desktop correct selon ses essais. La couleur bleu clair apparaît au tap sur mobile.
- Cause du déplacement identifiée dans `setSelection` : focus explicite sur la première case. Ajout de `{ preventScroll: true }` à cet appel pour conserver le focus existant sans demander son défilement dans le viewport. Référence : [MDN — focus et preventScroll](https://developer.mozilla.org/en-US/docs/Web/API/HTMLElement/focus).
- Ajout d’une seule déclaration `-webkit-tap-highlight-color: transparent` dans `.button` pour retirer la surbrillance tactile native susceptible de masquer le retour visuel personnalisé. Extension navigateur ciblée, sans remplacement du focus clavier ni nouvel écouteur tactile ; source : [MDN — tap highlight](https://developer.mozilla.org/en-US/docs/Web/CSS/Reference/Properties/-webkit-tap-highlight-color). La sélection se produit toujours au clic et le bouton concerné devient désactivé lorsque son action n’est plus applicable ; l’état `:active` reste limité à la pression.
- Correction JS minimale, CSS et présente entrée rédigés par l’IA. Syntaxe et trois cycles sélectionner/désélectionner simulés avec états des boutons et option preventScroll contrôlés ; espaces Git vérifiés. Défilement réel et effet pressé répété restent à confirmer par Steve dans Chrome mobile émulé. Aucune affirmation de reproduction ou de résolution complète de l’affichage mobile par l’IA ; aucun HTML/PHP modifié, commit laissé à Steve.

### 28/10/2026 — Préparation des icônes SVG de navigation

- À la demande de Steve, création de `assets/images/icons/navigation.svg` : sprite local contenant cinq symboles originaux en tracés vectoriels (Accueil, FAQ, Démarches, Menu, Profil), chacun avec un viewBox commun `0 0 24 24`, traits arrondis et dessin contenu dans la grille.
- Symboles conçus pour une référence `svg` / `use` : couleur héritée par `currentColor`, épaisseur héritée du SVG qui les utilise, dimensions contrôlables par CSS. Aucun bitmap, fonte, script, bibliothèque ou générateur d’image ajouté. Un affichage de 24px est distinct de la cible interactive, qui devra rester suffisamment grande.
- Préparation de l’asset seulement : aucun footer, HTML de page, CSS, JavaScript ou PHP modifié. Intégration prévue progressivement, en commençant par Accueil et Profil après consultation. Libellés accessibles à fournir par les liens/contrôles lors de cette étape.
- Aperçu autonome de deux couleurs/épaisseurs généré hors dépôt pour consultation. XML, cinq identifiants uniques et viewBoxes contrôlés ; aucun essai navigateur effectué par l’IA. Asset et présente entrée rédigés par l’IA, commit laissé à Steve.

### 28/10/2026 — Style et couleur communs des icônes

- Après validation de l’aperçu par Steve, sprite conservé dans `assets/images/icons/navigation.svg` et ajout d’une classe CSS réutilisable `.icon` : dimensions 1.5rem, absence de rétrécissement en Flexbox, épaisseur 1.8 et couleur issue de la nouvelle variable unique `--color-icon`.
- Variable reliée par défaut à `--color-text` ; les tracés du sprite consomment cette couleur via `currentColor`. Couleur des cinq icônes modifiable à un seul endroit ; taille et épaisseur dans une seule règle partagée, sans classes par dessin.
- CSS et présente entrée rédigés par l’IA à la demande de Steve. Asset préparé et styles définis, sans intégration ni modification du footer, du HTML des pages, du JavaScript ou du PHP. Références de variables et espaces Git vérifiés ; commit laissé à Steve.

### 28/10/2026 — Première icône intégrée : Accueil

- À la demande de Steve de poursuivre progressivement, ajout du seul symbole `#home` au lien Accueil du fragment footer et de ses copies de secours sur les deux flux et le profil. Texte « Accueil » et destination `index.html` conservés ; SVG décoratif avec `aria-hidden` et `focusable="false"`, dimensions 24 × 24 et classe `.icon`.
- Une seule déclaration CSS ajoutée au lien de footer : gap d’une demi-unité pour séparer icône et texte. Couleur/épaisseur déjà gérées par le style partagé. Autres icônes, footer public, JavaScript et PHP inchangés.
- HTML/CSS et présente entrée rédigés par l’IA. Symbole, imbrication, présence dans le lien et concordance fragment/fallbacks vérifiés ; espaces Git contrôlés. Test via Live Server sur un flux ou le profil à effectuer par Steve : dessin, couleur, clic vers l’accueil et focus clavier. Aucun test navigateur effectué par l’IA ; commit laissé à Steve.

### 28/10/2026 — Deuxième icône intégrée : Mon profil

- Steve confirme le bon affichage de l’icône Accueil, avec texte conservé à côté. À sa demande, ajout du symbole `#profile` au lien Mon profil du fragment footer et des mêmes copies de secours sur les deux flux et le profil.
- Classe `.icon`, dimensions 24 × 24, SVG décoratif et espacement déjà définis réutilisés ; libellé visible et destination `profil.html` conservés. Aucune nouvelle règle CSS, classe ou logique JavaScript ; autres icônes et travail PHP inchangés.
- HTML et présente entrée rédigés par l’IA. Symbole, destination, unicité de l’utilisation et concordance fragment/fallbacks contrôlés ; espaces Git vérifiés. Rendu, couleur, clic et focus du lien Mon profil à confirmer par Steve dans le navigateur. Aucun test navigateur effectué par l’IA ; commit laissé à Steve.

### 28/10/2026 — Accueil sans texte visible avant checkpoint

- Steve confirme le fonctionnement de l’icône Mon profil. À sa demande, retrait du seul texte visible Accueil dans le fragment et les trois copies de secours ; ajout d’`aria-label="Accueil"` au lien pour conserver un nom accessible. SVG toujours décoratif ; destination inchangée. Texte Mon profil conservé.
- Ajout de `min-width: 2.75rem` à la règle existante des liens footer pour que le lien Accueil réduit à une icône garde une cible large, en complément de sa hauteur minimale existante. Aucune nouvelle classe/variable ou logique JavaScript.
- Checkpoint prévu avec les deux icônes avant tout élargissement aux autres pages. Footers publics inchangés ; accès selon connexion/rôle à définir et faire respecter côté PHP, sans afficher par anticipation le profil sur les formulaires publics.
- HTML/CSS et présente entrée rédigés par l’IA. Nommage accessible, concordance fragment/fallbacks et espaces Git vérifiés ; rendu final sans texte à confirmer par Steve. Aucun travail PHP modifié ; commit laissé à Steve.

### 28/10/2026 — Accueil dans les footers publics

- Après le commit `995c510`, extension du seul lien Accueil à icône vers les footers locaux de l’accueil, connexion, inscription et configuration du profil. Nom accessible, destination, SVG et classe `.icon` identiques à ceux déjà testés sur les flux.
- Mon profil reste limité aux deux flux et au profil, avec texte encore visible. Aucun lien profil ajouté aux pages publiques ; il s’agit d’une répartition provisoire par page, pas d’une protection d’accès. Sessions, autorisations et choix de navigation selon rôle restent prévus en PHP.
- Aucun changement CSS, JavaScript ou backend. Footers publics conservés sans identifiant de chargement du fragment complet ; FAQ/démarches/menu toujours en attente et footer non fixe.
- README et état du plan synchronisés avec l’intégration progressive, arborescence complétée avec le sprite. HTML et documentation rédigés par l’IA à la demande de Steve ; structures, variantes et liens documentaires contrôlés sur sept pages, espaces Git vérifiés. Rendu des quatre pages publiques à confirmer par Steve dans le navigateur ; commit laissé à Steve.

### 28/10/2026 — Contrôles du footer : style et centrage à traiter ensemble

- Steve confirme le fonctionnement de l’extension Accueil aux pages publiques, puis signale une cible cliquable décalée vers la droite et un pictogramme non centré dans son espace. Cause non encore diagnostiquée.
- Il souhaite désormais présenter les contrôles du footer comme des cartes/boutons avec le même style que les boutons communs. Décision : regrouper cette évolution et la correction du centrage dans une seule prochaine étape, plutôt que corriger l’alignement séparément.
- Point de suivi ajouté au plan et présente note rédigés par l’IA à sa demande. Aucun HTML, CSS, JavaScript ou PHP modifié ; espaces Git vérifiés. Commit laissé à Steve.

### 28/10/2026 — Essai du bouton Accueil centré dans le footer

- À la demande de Steve de traiter un contrôle à la fois, ajout des seules classes existantes `button button--secondary` au lien Accueil des sept pages et du fragment footer. Icône, destination et nom accessible conservés ; Mon profil laissé inchangé pour comparaison.
- Diagnostic dans les styles : le lien précédent avait une largeur minimale mais aucun centrage horizontal. La classe `.button` apporte déjà `justify-content: center`, padding équilibré, bordure, arrondi, fond jaune, ombre et effet pressé. Aucune déclaration CSS, variable ou classe supplémentaire nécessaire.
- HTML et présente entrée rédigés par l’IA. Imbrication, présence des classes, nom/destination et concordance fragment/fallbacks vérifiés ; espaces Git contrôlés. Centrage réel, cible cliquable, pression et focus à confirmer par Steve en mobile/desktop avant extension du style à Mon profil. Aucun JavaScript ni travail PHP modifié ; commit laissé à Steve.

### 28/10/2026 — Bouton Mon profil cohérent avec Accueil

- Steve valide le rendu et la cible cliquable du bouton Accueil. À sa demande de poursuivre, ajout des classes existantes `button button--secondary` au lien Mon profil du fragment et des copies de secours sur les deux flux et le profil.
- Icône, texte visible et destination conservés ; aucun lien profil ajouté aux quatre pages publiques. Style, centrage et effet pressé réutilisés sans nouveau CSS, JavaScript ou changement PHP.
- HTML et présente entrée rédigés par l’IA. Classes, concordance fragment/fallbacks et séparation des footers publics vérifiées ; espaces Git contrôlés. Rendu/cible/focus de Mon profil à confirmer par Steve ; commit laissé à Steve.

### 28/10/2026 — Page Aide / FAQ et contact de démonstration

- Steve confirme le fonctionnement du bouton Mon profil avant cette étape. À sa demande, création de `frontend/public/aide.html` : cinq questions/réponses fondées sur les scénarios et fonctionnalités de la documentation technique (public visé, rôles, informations du profil, demande de parrainage et accès aux moyens de contact après acceptation). Une introduction distingue le parcours prévu de la maquette statique actuelle.
- Ajout d’un formulaire de contact de démonstration : nom, e-mail et message avec labels explicites, champs natifs et bouton Envoyer désactivé. Aucun envoi, stockage ou traitement serveur ; aucune liste de catégories ajoutée à ce stade.
- Réutilisation exclusive des classes de cartes, panneaux, champs et boutons existantes. Aucun ajout ou changement CSS, JavaScript ou PHP ; pas de nouvelle dépendance. En-tête partagé et pied de page public local sur la nouvelle page.
- Lien Aide / FAQ avec symbole SVG `#help` et texte visible ajouté aux huit footers et au fragment commun, avec synchronisation des trois copies de secours. Ancien texte FAQ « à venir » retiré ; démarches, menu et mentions légales restent à construire. Mon profil reste absent des footers publics ; aucune gestion de session introduite.
- README et plan synchronisés : huit pages, arborescence, schémas de dépendances et état de la FAQ. Documentation technique fonctionnelle conservée sans extension du périmètre.
- HTML et documentation générés et écrits par l’IA à la demande de Steve. Contrôles source réussis sur les huit pages : imbrication, identifiants, références des labels/ARIA, destinations locales et symboles SVG, soumissions désactivées, concordance fragment/fallbacks et variantes publiques. Schémas README/plan concordants et espaces Git contrôlés. Aucun essai navigateur effectué par l’IA : rendu mobile/desktop, navigation FAQ et parcours clavier restent à confirmer par Steve. Aucun staging ni commit effectué.

### 28/10/2026 — Limite du message de contact et jaune des boutons

- Après le commit de la FAQ par Steve, ajout de `maxlength="500"` au message de contact et d’un compteur associé par `aria-describedby`. Un seul appel supplémentaire à `setupCharacterCounter` réutilise la fonction du profil : HTML limite la saisie, JavaScript affiche la longueur, sans logique dupliquée. Comptage natif en unités UTF-16 ; l’envoi reste désactivé et la validation serveur reste à implémenter avec PHP.
- À la demande de Steve d’un jaune plus vif que les cartes pour les boutons jaunes, ajout de `--color-button-secondary` et utilisation dans la seule règle `.button--secondary`. Première proposition `#F2D65C`, puis accentuation à `#FFD52A` à sa demande pour un jaune plus visible. Cartes toujours `#E4CF72`, texte sombre, actions vertes et états de pression inchangés. Aucune nouvelle classe ni règle CSS ; couleur modifiable à un seul endroit.
- HTML, JavaScript, CSS et présente entrée générés et écrits par l’IA. Syntaxe JavaScript et simulations du compteur vérifiées : initialisation, saisie, 500 unités, effacement, emoji et contrôles absents. Espaces Git contrôlés. Limitation réelle à la saisie/au collage et rendu des couleurs mobile/desktop à confirmer par Steve dans le navigateur ; aucun essai navigateur effectué par l’IA. Aucun fichier PHP modifié, staging et commit laissés à Steve.

### 28/10/2026 — Essai d’inversion des jaunes

- À la demande de Steve, permutation des deux variables : `--color-surface: #FFD52A` pour les cartes, panneaux et mini-cartes non sélectionnées ; `--color-button-secondary: #E4CF72` pour les boutons secondaires. Essai visuel, sans décision de direction artistique définitive.
- Seules ces deux valeurs CSS modifiées ; styles, textes et interactions conservés. Modification et présente note rédigées par l’IA ; espaces Git contrôlés, rendu navigateur à consulter par Steve. Aucun commit effectué.
- Après consultation, Steve demande d’annuler cet essai : valeurs restaurées à `--color-surface: #E4CF72` et `--color-button-secondary: #FFD52A`. Retour effectué par l’IA ; cartes de nouveau atténuées et boutons secondaires jaune vif.

### 28/10/2026 — Cartes saumon et header/footer jaune atténué

- Après le commit `7bb87e8` (limite et compteur du message de contact, boutons jaunes plus vifs), Steve inverse lui-même les couleurs des surfaces et du header/footer : `--color-surface: #EBC3BA` et `--color-header-footer: #E4CF72`. Il confirme apprécier cette combinaison. Les boutons secondaires restent jaune vif `#FFD52A` ; actions et sélections vertes, fond crème, textes sombres, bordures et ombres conservés.
- La variable de surface s’applique aux cartes, panneaux et mini-cartes non sélectionnées ; la variable header/footer s’applique aux deux zones communes. Deux valeurs existantes modifiées, sans nouvelle classe, règle ou variable. Direction artistique toujours provisoire.
- À sa demande, revue des différences et de la chronologie par l’IA : FAQ, compteur et précédente couleur des boutons déjà commités, sans autre changement applicatif en attente. Deux lignes vides supplémentaires retirées du CSS ; descriptions de palette du README et du plan synchronisées. Présente synthèse rédigée par l’IA, modification des couleurs réalisée par Steve. Espaces Git contrôlés ; appréciation visuelle rapportée par Steve, sans essai navigateur effectué par l’IA. Commit laissé à Steve.

### 28/10/2026 — Contrôle Démarches dans le footer des espaces de démonstration

- À la demande de Steve de poursuivre le footer progressivement, ajout du symbole existant `#documents` dans un bouton natif désactivé, libellé « Démarches — à venir ». Contrôle placé entre FAQ et Mon profil dans le fragment commun et ses trois copies de secours (deux flux et profil). Retrait du doublon Démarches dans la ligne de texte sous la navigation.
- Classes existantes `button button--secondary` et `icon` réutilisées : aucune modification CSS, JavaScript ou PHP. Aucun lien sans destination ni page supplémentaire ; footers publics inchangés. Burger menu et contenu Démarches restent à construire ; aucune gestion de session ajoutée.
- HTML et présente entrée rédigés par l’IA. Présence unique, état désactivé, symbole et concordance fragment/fallbacks contrôlés ; espaces Git vérifiés. Rendu et retour à la ligne sur mobile à confirmer par Steve, sans essai navigateur effectué par l’IA. Commit laissé à Steve.

### 28/10/2026 — Diagnostic du footer tronqué et changement de serveur de prévisualisation

- Steve signale un footer complet visible brièvement puis remplacé par deux icônes incomplètes. Vérification IA : fragment et trois fallbacks identiques sur disque ; le chargement JavaScript remplace normalement le fallback par la réponse HTTP.
- Lecture de la réponse de Live Server sur `http://127.0.0.1:5500/frontend/public/includes/footer.html` : scripts de rechargement injectés aux fermetures SVG, réponse coupée avant la fin du fragment. Lecture du code de l’extension installée confirmant la détection des fermetures SVG pour l’injection et l’ajustement de longueur. Cause liée à l’outil de prévisualisation, pas à une divergence des copies HTML ; hypothèse initiale de cache non retenue après ce contrôle.
- Prévisualisation déplacée vers le serveur de développement PHP local, racine `frontend/public`, adresse `http://127.0.0.1:8000`. Steve confirme que le footer s’affiche correctement après ce changement. Aucun changement de JavaScript, de PHP applicatif ou de fallback pour ce diagnostic ; aucune migration des inclusions ni activation du backend. Fallbacks conservés pour les échecs de chargement. README actualisé avec la commande et le rafraîchissement manuel.
- Capture mobile fournie par Steve (iPhone 16, même constat sur SE) : les libellés entraînent une navigation répartie sur trois lignes. Compacité du footer à revoir à la prochaine étape ; aucune correction de mise en page engagée dans ce checkpoint.
- Diagnostic et présente synthèse rédigés par l’IA ; réponse HTTP et code de l’outil inspectés par l’IA, essai navigateur réussi rapporté par Steve. Espaces Git vérifiés. Commit laissé à Steve : contrôle Démarches, copies de secours et documentation ; aucun staging effectué.

### 28/10/2026 — Footer compact à icônes seules

- À la demande de Steve de corriger l’empilement mobile, retrait des libellés visibles FAQ, Démarches et Mon profil dans les footers concernés. Noms accessibles conservés par `aria-label` ; SVG décoratifs inchangés. Même présentation FAQ appliquée aux footers publics, sans y ajouter profil ou démarches. Fragment et trois fallbacks synchronisés.
- Remplacement des anciennes règles de liens footer par une seule règle `.footer-links .button` : largeur/hauteur 2.75rem (44px à la taille de base) et padding d’une demi-unité. Styles communs de couleur, centrage, ombre, pression et focus réutilisés ; règles hover/focus locales redondantes supprimées. Flexbox et retour à la ligne conservés pour les largeurs insuffisantes ; footer toujours dans le flux normal. Aucune variable/classe ajoutée, aucun JavaScript ou PHP modifié.
- Vérification IA dans le navigateur intégré via le serveur PHP, sur flux parrain après chargement du fragment : quatre contrôles de 44 × 44px sur une ligne à 375px, puis une ligne sans débordement horizontal à environ 393px et à 1280px. Noms accessibles présents dans l’arbre du navigateur, Démarches toujours désactivé. Cela ne constitue pas un essai sur iPhone physique ni une validation complète du clavier.
- Contrôles source des noms accessibles sur les huit footers et concordance des trois fallbacks réussis ; espaces Git vérifiés. README/plan actualisés sur les libellés et le contrôle Démarches. Code et présente synthèse rédigés par l’IA ; confirmation visuelle par Steve attendue, commit laissé à Steve.

### 28/10/2026 — Carte de réservation des actualités

- À la demande de Steve, ajout d’un conteneur `div.request-card` autour du message d’attente des actualités sur les deux flux. Titre « La vie étudiante » conservé au-dessus ; aucun contenu fictif ni fonctionnalité de chargement ajouté.
- Réutilisation des styles communs : fond saumon, bordure, arrondi, ombre et espacement existants. Aucune nouvelle classe ou règle CSS, aucun changement JavaScript/PHP.
- HTML et présente note rédigés par l’IA. Différences et espaces Git contrôlés ; rendu des deux flux à confirmer par Steve dans le navigateur. Aucun staging ni commit effectué.

### 28/10/2026 — Revue documentaire et navigation avant discussion backend

- À la demande de Steve, vérification source des huit pages : destinations locales et fragments SVG existants, identifiants uniques, variantes de footer cohérentes et fragment commun identique aux trois fallbacks. Accueil et FAQ accessibles partout ; profil limité aux espaces de démonstration ; Démarches désactivé, mentions légales en attente. Les formulaires restent sans soumission active.
- Limites conservées explicitement : paramètres de rôle dans les liens de connexion non exploités pour présélectionner l’inscription, profil fictif non relié à la configuration, absence de sessions et d’autorisation. Aucun parcours authentifié complet revendiqué. Liens documentaires locaux et clôture des blocs de code des quatre fichiers Markdown contrôlés.
- README/plan synchronisés : carte d’attente des actualités, compteur de contact à 500, résolution du dimensionnement footer confirmée par Steve et serveur PHP déjà utilisé uniquement pour la prévisualisation. Documentation technique relue : périmètre fonctionnel visé inchangé, aucune réécriture nécessaire.
- Piste de contrôle profil selon connexion consignée dans le plan pour la future authentification PHP ; burger différé faute de contenu défini. Passage au backend encore en discussions préliminaires, sans migration ou implémentation engagée dans cette revue. Placeholders PHP/SQL relus, toujours non fonctionnels ; configuration privée non consultée.
- Synthèse et corrections documentaires rédigées par l’IA. Contrôles source et espaces Git vérifiés ; aucune nouvelle recette navigateur exhaustive effectuée. Changements applicatifs de ce checkpoint limités aux cartes d’attente des deux flux ; aucun staging ni commit effectué par l’IA.

### 28/10/2026 — Revue des dépendances et proposition de migration PHP progressive

- À la demande de Steve, relecture des huit pages, fragments, JavaScript, CSS, sprite de navigation, scaffold backend public, README, périmètre fonctionnel et sections pertinentes du plan/journal. Configuration locale privée non consultée. Git propre au départ sur `main`, sans divergence affichée avec la référence locale `origin/main` ; aucun accès distant Git.
- Vérifications source IA : aucune ressource locale manquante ni ID dupliqué dans les huit pages ; cartographie des liens et concordance des trois footers de secours avec le fragment commun, après normalisation des espaces. Syntaxe de `main.js` valide. Deux variantes de footer confirmées, rôle GET ignoré, profil/configuration non reliés à des données, soumissions inactives. Les interactions client actuelles sont conservables après changement d’extension si leurs éléments/attributs sont préservés.
- Après refus réseau dans le contexte restreint, requêtes HTTP locales en lecture seule effectuées avec autorisation : les huit pages, les deux fragments, JavaScript, CSS et sprite répondent 200 sur le serveur existant `127.0.0.1:8000`, avec contenu identique au disque. Aucun serveur démarré/reconfiguré. Ces contrôles ne simulent pas les clics, l’exécution JavaScript, le focus ou le rendu mobile ; aucun nouvel essai navigateur pendant cette revue.
- Point de vigilance : `loadPartial` remplace tout contenu des cibles `site-header`/`site-footer`, y compris un futur rendu PHP si ces cibles restent présentes. Plan enrichi d’une migration graduelle avec exercice isolé, inclusion privée fixe, inscription pilote, bascule coordonnée des liens entrants, conservation des variantes de footer et suppression du chargeur seulement après migration complète. Anciennes copies HTML à éliminer/protéger avant introduction de données privées. Aucune migration automatique des pages engagée.
- Références officielles PHP `require` et `__DIR__` consultées ; plan et présente entrée rédigés par l’IA. Contrôle Git des espaces réussi, seules ces deux documentations modifiées. Premiers exemples applicatifs laissés à Steve après explication ligne par ligne ; aucun staging ni commit effectué par l’IA.

### 28/10/2026 — Proposition de logo vectoriel pour le header

- Après questions préalables, Steve choisit deux personnages accueillants et joueurs, la palette actuelle et le maintien du texte « Parrainage étudiant ». Création par l’IA de `assets/images/logo.svg` : duo original jaune/saumon, expressions souriantes, geste de rencontre, étincelle verte et contours/ombres sombres. Aucun asset Discord repris, bitmap, fonte ou bibliothèque ajouté.
- SVG autonome avec viewBox `0 0 128 96`, groupes nommés pour chaque personnage, visage, geste et étincelle ; utilisable directement en aperçu et par référence externe `use`. Couleurs issues des variables CSS existantes avec valeurs de secours pour l’aperçu autonome. Pas de variable de palette supplémentaire.
- Intégration dans le fragment header et les huit fallbacks, à côté du texte conservé dans un span. SVG décoratif masqué à l’accessibilité ; texte et destination Accueil inchangés. CSS limité à un gap dans `.site-brand` et une règle commune pour le SVG (4rem × 3rem, sans rétrécissement).
- Préparation pour une animation future seulement : groupes séparés, aucun mouvement ni JavaScript ajouté. L’accès individuel aux parties via CSS/JS depuis la page nécessitera une intégration inline ou une animation définie dans le SVG ; la référence externe actuelle évite de dupliquer le dessin dans les pages. Compatible avec une future inclusion PHP.
- Vérifications IA : XML, identifiants uniques, viewBox et concordance des huit fallbacks ; aperçu navigateur sur accueil aux largeurs desktop et 375px, logo 64 × 48px et absence de débordement horizontal, nom du lien conservé. README/arborescence du plan complétés ; espaces Git contrôlés. Code et présente entrée rédigés par l’IA ; appréciation artistique par Steve attendue. Modifications documentaires déjà présentes conservées, aucun fichier backend modifié, aucun commit effectué.

### 28/10/2026 — Agrandissement du logo et préparation des mascottes

- Steve valide le duo proposé et demande un agrandissement de 50 % : dimensions CSS du logo header passées de 4 × 3rem à 6 × 4.5rem (96 × 72px à la taille de base). Dimensions HTML de secours alignées dans le fragment et les huit pages ; viewBox, proportions et dessin conservés.
- Il souhaite ensuite attribuer les rôles étudiant/parrain aux personnages, disposer d’un SVG autonome pour chacun et les réutiliser près de certains titres comme accompagnateurs visuels. Choix des rôles demandé avant extraction ; placements à définir avec parcimonie. Aucun personnage individuel ni décoration de titre intégré dans cette étape.
- Modification et présente synthèse rédigées par l’IA. Espaces Git contrôlés ; aucun JavaScript/PHP ajouté, aucun commit effectué.

### 28/10/2026 — Rôles des mascottes et premiers titres accompagnés

- Steve attribue le personnage jaune au parrain et le saumon à l’étudiant. Extraction depuis le dessin du duo vers `mascot-parrain.svg` et `mascot-etudiant.svg`, chacun avec viewBox portrait `0 0 72 96`, groupe racine référençable et parties nommées. Petit bras de salutation complété pour une présentation autonome ; couleurs, contours et ombres cohérents avec le logo. SVG autonomes consultables directement, sans image matricielle.
- Premiers placements : parrain près du titre du flux parrain, étudiant près de celui du flux étudiant et duo près du titre Aide et FAQ. Dessins décoratifs avec `aria-hidden`, titres textuels conservés. Une classe partagée `.title-with-mascot` et deux règles CSS : alignement flexible, espacement existant et cadre SVG de 4rem. Aucune animation, logique de session ou dépendance ajoutée.
- Vérification IA dans le navigateur intégré à 375px : header agrandi à 96 × 72px, trois pages sans débordement horizontal ; titres et lien d’accueil toujours nommés. Aperçu visuel du flux parrain consulté. XML des deux assets, références externes et concordance des huit headers contrôlés ; espaces Git vérifiés. README et arborescence du plan actualisés. Code et présente synthèse rédigés par l’IA ; appréciation des placements par Steve attendue, aucun commit effectué.

### 28/10/2026 — Retrait du duo dans le titre de la FAQ

- Après consultation, Steve valide les mascottes mais demande de retirer le duo du titre Aide et FAQ, trop semblable au logo déjà présent dans le header. Retour à un simple `h1` textuel ; personnages des deux flux et logo commun conservés. Aucun nouveau dessin de duo créé.
- HTML, synchronisation du README et présente note rédigés par l’IA. Aucun CSS, JavaScript ou PHP modifié ; référence du logo limitée au header sur cette page et espaces Git contrôlés. Commit laissé à Steve.

### 28/10/2026 — Lettrage du header et nom provisoire Bino

- Steve précise que la demande de style concerne le texte de marque près du logo, puis choisit « Bino » comme nom provisoire avant validation du groupe. Remplacement dans le fragment header, ses huit copies, les titres des onglets et le titre d’accueil. Description du service conservée ; README/plan précisent le statut provisoire, documentation technique non renommée avant décision collective.
- Lettrage du header ajusté dans les règles existantes : taille fluide 1.375 à 1.75rem, graisse 900, interligne 1.1 et espacement des lettres légèrement resserré. Une règle pour le span ajoute une ombre franche saumon avec `--shadow-offset` et `--color-surface` existants. Police système conservée, aucune fonte, variable ou dépendance ajoutée ; titres des pages non restylisés dans cette étape.
- Code et présente note rédigés par l’IA. Avant renommage, aperçu du lettrage avec l’ancien nom vérifié à 375px et 1280px sans débordement, respectivement 22px et 28px. Concordance des headers et remplacement du nom contrôlés après renommage ; espaces Git vérifiés. Aucun PHP/JavaScript modifié, aucun staging ni commit effectué ; nom et direction artistique restent provisoires.

### 28/10/2026 — Marque centrée et mascottes à droite des titres

- À la demande de Steve, déplacement du SVG après le texte du titre principal dans chacun des deux flux. Même classe, tailles et espacements ; aucune décoration supplémentaire sur les sous-titres des sections.
- Marque du header en colonne, centrée horizontalement, texte Bino sous le logo. Taille du texte augmentée à 1.75–2.25rem ; remplissage saumon via `--color-surface`, contour jaune vif via `--color-button-secondary` avec `-webkit-text-stroke` et `paint-order`. Ancienne ombre du texte remplacée par ce contour ; logo et palette globale inchangés. Gap réduit à un quart de `--space`, aucune variable/classe ajoutée.
- HTML, CSS, synchronisation du README et présente note rédigés par l’IA. Contrôle navigateur du flux parrain à 375px : empilement centré, mascotte à droite, aucun débordement horizontal ; absence de débordement également contrôlée à 1280px. Ordre des éléments vérifié sur les deux flux, espaces Git contrôlés. Aucun JavaScript/PHP modifié, appréciation visuelle par Steve attendue ; aucun commit effectué.

### 28/10/2026 — Binó : lettrage noir, contour saumon et retour à gauche

- À la demande de Steve, ajout d’un accent aigu sur le o : nom provisoire « Binó » dans les headers, titres d’onglet, accueil, README et plan. Historique des propositions antérieures conservé dans le journal.
- Texte de marque noir via `--color-text`, contour saumon de 4px via `--color-surface` au lieu du contour jaune de 2px. Bloc logo/nom replacé à gauche dans le header ; disposition en colonne conservée, texte centré sous le logo. Taille du logo et mascottes des flux inchangées.
- Modifications et présente note rédigées par l’IA. Concordance des headers, variables et espaces Git contrôlés ; aucun ajout de classe, variable, JavaScript ou PHP. Nom toujours en attente d’approbation collective ; aucun commit effectué.

### 28/10/2026 — Accent circonflexe et mascottes de contenu agrandies

- Steve précise l’accent souhaité : nom corrigé en « Binô » (o circonflexe) sur les huit pages, le fragment header et les références actuelles du README/plan. Historique des anciennes graphies conservé.
- À sa demande, dimensions des deux mascottes de titre multipliées par quatre : cadre de 4rem à 16rem, soit 256 × 256px à la taille de base, dimensions HTML alignées. Header conservé à 96 × 72px, avatars de profils à 64 × 64px. Flex-wrap ajouté au titre et marge logique automatique sur la mascotte pour permettre un retour sous le texte, aligné à droite, quand la largeur manque. Aucun dessin vectoriel redimensionné dans son code source.
- Code et présente synthèse rédigés par l’IA. Contrôle navigateur du flux parrain à 375px : cadre mascotte 256 × 256px, header et avatar inchangés, aucun débordement horizontal. Tailles déclarées sur les deux flux, concordance des huit headers et espaces Git contrôlés. Aucun JavaScript/PHP ajouté ; appréciation des nouvelles proportions par Steve attendue, aucun commit effectué.

### 28/10/2026 — Centrage des mascottes après retour à la ligne

- À la demande de Steve, centrage de la mascotte lorsqu’elle passe sous le titre : retrait de sa marge automatique, ajout de `justify-content: center` au conteneur flexible et d’une règle `flex-grow: 1` sur le texte. Sur une ligne commune, le texte occupe l’espace disponible et la mascotte reste à sa droite ; seule sur la ligne suivante, elle est centrée. Tailles et alignement du header inchangés.
- CSS, synchronisation du README et présente note rédigés par l’IA. Espaces Git contrôlés ; aucun JavaScript/PHP modifié, commit laissé à Steve.

### 28/10/2026 — Compacité des titres et lettrage final partagé

- Steve signale un espace excessif après agrandissement des mascottes. Hauteur fixe de 256px remplacée par `clamp(6rem, 25vw, 16rem)` : 96px sur petit écran, maximum 256px sur grand écran. Largeur automatique, ratio 16/19 ; canvas des deux SVG et viewBoxes des références recadrés à `4 12 64 76`, sans modifier les tracés. Titres flexibles sur une base de 12rem, gap d’une demi-unité et marge basse d’une unité. Retour centré toujours possible. Padding vertical du header réduit à 0.5rem ; footer et logo inchangés.
- Style des H1 travaillé avec Steve : essai initial de graisse forte, ombre saumon et soulignement jaune ; ombre retirée pour éviter le flou, puis soulignement retiré à sa demande. Choix retenu : remplissage saumon, contour noir de 3px et absence d’ombre/soulignement. À sa demande, même traitement appliqué au nom Binô sous le logo, toujours à gauche et centré sous les personnages. Tailles fluides et police système conservées.
- Nettoyage CSS : graisse 900, espacement des lettres -0.035em, couleur, contour et ordre de peinture réunis dans une seule règle `h1, .site-brand span`. Règle séparée de lettrage du header et déclarations dupliquées supprimées ; marge nulle du lien, déjà valeur par défaut, retirée. Pas de classe, variable, fonte ou dépendance ajoutée. Trois règles partagées pour les titres avec mascotte ; aucune copie spécifique à un flux.
- Couleurs des mascottes confirmées : parrain via `--color-button-secondary`, étudiant via `--color-surface`, contours/ombres via `--color-border`, étincelle du duo via `--color-action`. Valeurs hexadécimales des SVG comme secours d’aperçu autonome. Variables partagées avec les composants du site ; palette indépendante à introduire seulement si nécessaire.
- Steve signale des traits sur le contour des deux personnages du logo, puis accepte de conserver les marques du geste de connexion. Dessin du duo laissé intact ; aucune correction de tracé revendiquée.
- Vérifications IA pendant cette étape : deux flux à 375px sans débordement, titre et mascotte côte à côte, zone de titre d’environ 101px contre environ 350px après l’agrandissement fixe ; flux étudiant à 1280px avec mascotte haute de 256px. Avant nettoyage final, huit pages parcourues à 375px : un H1 par page et aucun débordement ; FAQ aussi vérifiée à 1280px. XML, viewBoxes, accolades et espaces Git contrôlés. Ces vérifications ne constituent pas une recette exhaustive.
- Après nettoyage final, contrôle navigateur du flux parrain à 375px et 1280px sans débordement. H1 et nom Binô : même saumon calculé, contour noir de 3px, aucune ombre ni décoration de texte.
- HTML/SVG/CSS, README et présente synthèse rédigés par l’IA à la demande de Steve. Entrées intermédiaires non commitées regroupées pour éviter les répétitions tout en conservant les décisions et essais. Aucun JavaScript/PHP modifié, aucun staging ni commit effectué ; commit laissé à Steve.

### 28/10/2026 — Style partagé des H2

- À la demande de Steve de poursuivre les titres, ajout de quatre déclarations dans la règle H2 existante : graisse 800, lettres légèrement resserrées, petit bord logique gauche jaune de 0.25rem et padding d’une demi-unité. Taille fluide, texte sombre hérité et marge basse existants conservés ; pas de contour de lettres ni soulignement pour garder un niveau visuel secondaire aux H1.
- Police toujours héritée de `--font-body`, y compris pour les contrôles via `font: inherit`. Couleurs des mascottes toujours modifiables dans les variables partagées : `--color-button-secondary` pour le parrain, `--color-surface` pour l’étudiant, `--color-border` pour les contours et `--color-action` pour l’étincelle du duo. Aucun asset modifié dans cette étape ; changement de ces variables affectant aussi les composants qui les utilisent.
- CSS et présente note rédigés par l’IA. Règle unique et variables contrôlées ; espaces Git vérifiés. Aucun nouveau sélecteur, classe, variable, fonte, JavaScript ou PHP ; aucun commit effectué.

### 28/10/2026 — H3 et paragraphes : hiérarchie et lecture

- Après validation des H2 par Steve, ajustement de la seule règle H3 : taille fluide de 1.125 à 1.25rem, graisse 800, lettres légèrement resserrées et lignes équilibrées par `text-wrap: balance`. Texte sombre hérité, sans contour, ombre, accent ou soulignement supplémentaire.
- Une règle partagée de paragraphe limite la largeur à 65ch, améliore les retours de ligne avec `text-wrap: pretty` et autorise la coupure de chaînes trop longues via `overflow-wrap: anywhere`. Taille 1rem, interligne 1.6 et couleur hérités du body conservés ; pas de marges ajoutées qui doubleraient les gaps existants des cartes/formulaires. Carte et formulaire gardent leur largeur propre : seule la mesure du texte est limitée.
- CSS, résumé du README et présente note rédigés par l’IA. FAQ consultée dans le navigateur à 375px et 1280px sans débordement : H3 respectivement 18px et 20px, interligne des paragraphes 25.6px. Équilibrage des H3 ajouté après cet aperçu pour éviter une ligne finale réduite à un point d’interrogation. Police et couleurs restent centralisées ; aucun HTML, asset, JavaScript ou PHP modifié. Espaces Git contrôlés, commit laissé à Steve.

### 28/10/2026 — Badges des tags affichés sur les profils

- À la demande de Steve, style de `.tag-list > li` partagé par le profil et les deux flux : fond jaune vif `--color-button-secondary`, bordure sombre, arrondi `--radius-control` et graisse 600. Padding existant conservé ; largeur limitée au conteneur et coupure des longues chaînes pour éviter les débordements.
- Tags conservés comme éléments de liste informatifs : aucun curseur pointeur, focus, effet de pression ou action ajouté. Choix à cocher `.tag-options` et leurs états de sélection inchangés. Modification dans la seule règle existante, sans classe ou variable supplémentaire.
- CSS et présente note rédigés par l’IA. Profil vérifié dans le navigateur à 375px et 1280px sans débordement, tags courts et besoins longs contrôlés ; fond jaune et absence de curseur de bouton confirmés. Espaces Git contrôlés, aucun HTML/SVG/JavaScript/PHP modifié, commit laissé à Steve.

### 28/10/2026 — Tags distincts des boutons

- Steve juge les badges précédents trop carrés et trop proches des boutons. Retour à la forme de pilule (rayon 1rem), retrait de la bordure et remplacement du jaune vif par le jaune atténué `--color-header-footer`. Graisse 600, padding et gestion des longues chaînes conservés ; aucune ombre ou interaction ajoutée.
- Seule la règle `.tag-list > li` ajustée ; boutons et choix sélectionnables inchangés. CSS et présente note rédigés par l’IA, espaces Git contrôlés ; rendu à consulter par Steve, aucun commit effectué.

### 28/10/2026 — Tags en jaune vif

- À la demande de Steve, remplacement du fond jaune atténué des tags par le jaune vif existant `--color-button-secondary` (`#FFD52A`). Forme de pilule, absence de bordure/ombre et comportement informatif conservés ; aucun autre composant modifié.
- Une déclaration CSS et présente note rédigées par l’IA ; espaces Git contrôlés, rendu à consulter par Steve, aucun commit effectué.

### 28/10/2026 — Premier mouvement des mascottes de flux

- Après accord de Steve, ajout d’un salut CSS sur les seuls SVG de `.title-with-mascot` : léger déplacement vertical et inclinaison de -6° puis +4°, retour à la position neutre. Durée 700ms dans `--duration-greeting`, une seule itération au chargement de chaque flux, sans boucle ni retard. Transformation visuelle sans réorganisation du contenu ; aucun masquage initial des titres ou des mascottes.
- Animation appliquée uniquement dans `@media (prefers-reduced-motion: no-preference)` : préférence de réduction des mouvements ou absence de prise en charge = mascotte statique. Header, cartes, boutons et champs inchangés. Une définition de keyframes et une règle conditionnelle partagée, sans nouveau HTML, classe, asset, bibliothèque, JavaScript ou PHP.
- CSS, mise à jour du README et présente note rédigés par l’IA. Contrôle navigateur à 375px sur les deux flux : nom de l’animation présent, durée calculée 0.7s et une itération ; état final du parrain sans transformation et absence d’animation du header. Aucun débordement horizontal constaté à l’état contrôlé. Garde reduced-motion vérifiée dans la source, sans simulation du réglage système dans le navigateur ; fluidité perçue à confirmer par Steve. Espaces Git contrôlés, commit laissé à Steve.

### 28/10/2026 — Survol du logo et apparition des cartes de profils

- Steve confirme le fonctionnement du salut des mascottes, puis demande le survol du logo et les fondus. Logo du header : petit décalage de -2px à l’unité actuelle et inclinaison de -5° au survol, transition aller/retour de 180ms. Appliqué seulement si mouvements non réduits, survol disponible et pointeur fin ; texte Binô statique et focus clavier conservé. Ancienne règle de soulignement au survol retirée.
- Cartes de profils des deux flux ciblées par `.title-with-mascot + section > article.request-card` : opacité de 0 à 1 en 400ms, une seule fois au chargement, sans délai, décalage de contenu ou classe supplémentaire. FAQ, actualités et formulaires non animés. Contenu visible par défaut hors animation ; garde `prefers-reduced-motion: no-preference` partagée avec le salut. Durées dans `--duration-feedback` et `--duration-reveal`.
- CSS, README et présente note rédigés par l’IA ; aucun HTML, asset, JavaScript/PHP, bibliothèque ou événement tactile ajouté. Vérifications navigateur du flux étudiant : trois cartes avec animation 0.4s, une itération et opacité finale 1 ; actualités sans animation, transition du header 0.18s sous les conditions de média présentes. Clic du logo vers l’accueil confirmé ; état de survol visuel non validé par ce clic car le header est rechargé. Réglage système reduced-motion non simulé ; garde contrôlée en source. Effet perçu et survol à confirmer par Steve, espaces Git vérifiés, aucun commit effectué.

### 28/10/2026 — Salut du logo à l’arrivée sur une page

- À la demande de Steve d’un retour adapté au mobile lors de navigation, ajout du seul sélecteur `.site-brand svg` à la règle de salut existante : même animation de 700ms, une itération, puis repos. Le clic du logo conserve sa navigation immédiate vers l’accueil, dont le logo joue le salut à l’arrivée ; aucun gestionnaire tactile/clic, délai de navigation ou duplication de keyframes ajouté.
- Survol desktop conservé sous conditions de pointeur fin ; préférence reduced-motion toujours respectée par la règle conditionnelle existante. Le salut est associé au chargement de l’élément SVG, actuellement remplacé lors du chargement du fragment header ; ce mécanisme provisoire reste à revoir lors des inclusions PHP. Aucun changement du chargeur dans cette étape.
- CSS, README et présente note rédigés par l’IA. Navigateur sur FAQ : nom `mascot-greeting`, durée 0.7s, une itération et transform final neutre ; clic vers l’accueil confirmé, même animation présente après navigation. Espaces Git contrôlés ; aucun JavaScript/PHP ou asset modifié, commit laissé à Steve.

### 28/10/2026 — Mouvement du logo distinct des mascottes

- Steve trouve le logo trop synchronisé avec les personnages des flux. Remplacement de son salut par des keyframes propres `logo-greeting` : légère pulsation de l’échelle neutre à 1.06 puis retour neutre, sur 450ms. Aucun déplacement ni inclinaison à l’arrivée du logo ; mascottes toujours avec leur salut de 700ms, sans changement.
- Une durée dédiée `--duration-logo-greeting`, règle conditionnelle reduced-motion conservée, une itération sans délai ni boucle. Survol du logo et fondu des cartes inchangés. README synchronisé ; CSS et présente note rédigés par l’IA. Aucun HTML/SVG/JavaScript/PHP modifié, espaces Git contrôlés, commit laissé à Steve.

### 28/10/2026 — Survol léger des boutons actifs

- Après validation du mouvement distinct du logo, poursuite des animations : boutons activés légèrement relevés de 2px au survol, transition de 180ms via `--duration-feedback` existant. Deux règles dans le bloc déjà limité aux mouvements non réduits, pointeur fin et survol disponible ; aucune interaction tactile ajoutée.
- État pressé existant conservé prioritaire dans la cascade ; `transition: none` dans sa règle commune pour une réaction immédiate, sans temporisation du clic. Retour animé au relâchement sur les appareils concernés. Boutons désactivés et tags informatifs exclus du survol.
- CSS, README et présente note rédigés par l’IA. Navigateur : transition calculée 0.18s sur bouton actif, 0s et transform neutre sur action désactivée. Priorité du sélecteur pressé et gardes de média vérifiées en source ; sensations au survol/clic à confirmer par Steve. Espaces Git contrôlés, aucune classe, variable, dépendance, modification HTML/JavaScript/PHP ou commit ajouté.
- Steve confirme ensuite le bon fonctionnement du survol et de la pression des boutons dans le navigateur. Validation humaine consignée par l’IA avant checkpoint ; aucune nouvelle modification applicative.

### 28/10/2026 — Premier essai d’identité compacte sur une carte

- Après accord de Steve pour améliorer la présentation des profils, essai limité à Lucia sur le flux parrain : avatar et bloc nom/rôle/études/pays regroupés dans `.profile-heading`, avec tags et actions conservés dessous. Nom H3 et identifiant de l’article inchangés ; rôle étudiant accompagné explicité à partir du profil fictif existant.
- Une classe et trois règles partagées : grille avec avatar de 4rem et colonne de texte flexible, cadre circulaire sombre sur fond crème avec `object-fit: cover` pour une photo future, petit espacement entre les lignes du texte. Variables de palette/espacement existantes réutilisées ; avatar décoratif toujours sans texte alternatif redondant. Aucun traitement photo ni compte connecté implémenté.
- HTML/CSS et présente note rédigés par l’IA. Contrôles navigateur à 320px, 375px et 1280px sans débordement ; avatar de 64 × 64px et nom accessible de l’article conservés. Pays regroupé avec les études après aperçu pour éviter un séparateur isolé sur une ligne. Espaces Git contrôlés. Autres cartes et page profil laissées inchangées pour comparer avant extension, aucun JavaScript/PHP ou asset modifié, commit laissé à Steve.

### 28/10/2026 — Identité compacte étendue aux profils affichés

- Steve valide le premier essai sur Lucia et demande de l’étendre. Structure `.profile-heading` appliquée à Vincent, Sarah et Amine dans le flux étudiant et à la présentation de Lucia dans le profil. Rôles Parrain/Marraine explicités sur les cartes fictives ; études conservées, description personnelle du profil laissée sous le groupe d’identité.
- Réutilisation intégrale des trois règles CSS existantes : aucune nouvelle classe, déclaration, variable ou animation. Silhouettes de connexion/inscription/configuration inchangées puisqu’elles ne représentent pas une carte d’utilisateur ; aucun compte réel ou chargement de photo ajouté.
- HTML, résumé du README et présente note rédigés par l’IA. Vérifications navigateur sur flux étudiant et profil à 320px et 1280px : respectivement trois groupes et un groupe, avatars de 64px et aucun débordement horizontal. Espaces Git contrôlés. Aucun JavaScript/PHP ou asset modifié ; staging et commits laissés à Steve.

### 28/10/2026 — Lisibilité du formulaire d’inscription

- À la demande de Steve de commencer par un seul formulaire, déplacement de la note de maquette au début de l’inscription et ajout de « Tous les champs sont obligatoires ». Attributs natifs `required` déjà présents conservés, sans astérisques supplémentaires ; libellés de confirmation reformulés en noms de champs. Identifiants, associations label/champ et références de description inchangés.
- Trois règles partagées ajoutées : paragraphes directs des champs en 0.875rem avec interligne 1.5, messages vides masqués pour éviter les gaps inutiles, boutons internes alignés au début et limités à la largeur disponible. Elles s’appliquent aussi aux aides/compteurs déjà présents dans d’autres formulaires ; seul le contenu de l’inscription est revu dans cette étape. Aucune classe ou variable supplémentaire.
- Vérifications IA dans le navigateur avec données de test fictives : feedback e-mail vide masqué, désaccord puis accord visibles, accord des mots de passe et affichage/masquage indépendants des deux champs. Tous les champs toujours requis, bouton de soumission désactivé, aucun envoi. Largeurs 320px, 375px et 1280px sans débordement ; long libellé du bouton de confirmation sur deux lignes à petite largeur, cible conservée au-delà de 44px.
- HTML/CSS et présente note rédigés par l’IA. Espaces Git contrôlés ; aucune logique JavaScript, validation serveur, politique de mot de passe, fichier PHP ou asset modifié. Revue visuelle de Steve attendue avant harmonisation du contenu des autres formulaires ; commit laissé à Steve.

### 28/10/2026 — Espacement du flux étudiant et select de compte

- Steve signale l’espacement de « Aucun de ces profils ne te convient ? ». Remplacement de la marge haute seule de `.request-card + p` par une marge verticale d’une unité : espace conservé après la dernière carte et ajouté avant le bouton Voir d’autres profils. Aucun conteneur ou classe ajouté.
- Select natif du type de compte stylisé via une règle `.form-field select` : fond jaune vif, graisse 600, ombre partagée et curseur de sélection. Dimensions, bordure, arrondi et focus déjà fournis par les champs communs. Flèche et liste ouverte gardées natives pour préserver clavier et sélecteurs mobiles ; aucun remplacement JavaScript ou nouvel asset.
- CSS et présente note rédigés par l’IA. Navigateur à 375px : choix étudiant puis parrain fonctionnels, apparence native calculée conservée, fond/ombre corrects, soumission toujours désactivée. Flux étudiant : gap de 16px avant le bouton et marge supérieure de 16px, aucun débordement sur les deux pages. Espaces Git contrôlés, aucun HTML/JavaScript/PHP modifié, commit laissé à Steve.

### 28/10/2026 — Couleurs de la liste native du select

- Steve valide le contrôle fermé mais trouve la liste ouverte trop jaune et carrée. Ajout d’une règle d’options : fond blanc via `--color-input-background`, texte sombre via `--color-text`, graisse normale. Contrôle fermé toujours jaune avec ombre ; focus et sélection natifs conservés.
- Le menu ouvert reste natif : géométrie, arrondis et application exacte des couleurs dépendent du navigateur/système, notamment du sélecteur mobile. Aucun menu personnalisé ni JavaScript ajouté pour forcer son apparence. CSS et présente note rédigés par l’IA, variables et espaces Git contrôlés ; rendu ouvert à confirmer par Steve dans son navigateur, commit laissé à Steve.

### 28/10/2026 — Placeholder de rôle et règles de nom à préciser

- Steve souhaite conserver le select natif pour le moment et empêcher de sélectionner son invite. Option vide « Choisis ton type de compte » marquée `disabled selected`, tandis que le select reste requis. État désactivé confirmé dans l’arbre du navigateur ; choix étudiant/parrain conservés.
- Pour le futur contrôle de nom d’utilisateur, Steve choisit les lettres A–Z, chiffres, tiret et underscore, sans espaces, mais soulève la distinction avec prénom/nom réel. Relecture : la connexion utilise déjà `username` et la configuration possède un champ distinct `display_name` décrit comme public. Séparation proposée, sans ajout de champs d’identité ; longueur maximale demandée avant implémentation. Aucun contrôle JavaScript ou longueur arbitraire ajouté à ce stade.
- HTML et présente note rédigés par l’IA, espaces Git contrôlés ; décision sur la longueur et le modèle de noms en attente de Steve. Aucun backend ou commit modifié.

### 28/10/2026 — Nom de connexion distinct du nom affiché

- Steve retient la séparation existante entre `username` (connexion) et `display_name` (profil public), sans nouveaux champs prénom/nom. Il choisit une limite de 24 caractères pour le premier, lettres ASCII A–Z/a–z, chiffres, underscore et tiret, sans espace. Aucune longueur minimale ajoutée au-delà du caractère requis. Aide du nom affiché précisée : peut être différent du nom de connexion et contenir espaces/accents.
- Inscription : `maxlength="24"`, pattern HTML et descriptions associées ajoutés au username ; autocapitalisation et correction orthographique désactivées pour cet identifiant. Nouvelle fonction `setupUsernameValidation` : retour textuel immédiat, `aria-invalid` et `setCustomValidity`, en lisant le pattern natif et la longueur maximale du champ. Aucune suppression silencieuse, normalisation ou duplication de regex JavaScript ; garde si contrôles absents et mise à jour initiale. La valeur vide reste traitée par `required`, sans erreur affichée au chargement.
- Navigateur : exemple ASCII avec underscore/tiret accepté, accents, espace et point signalés, puis remise à zéro correcte après effacement/correction. À 24 caractères, frappe supplémentaire refusée (position du curseur toujours 24) ; placeholder de rôle désactivé et choix parrain fonctionnel, soumission toujours désactivée. Règles à appliquer aussi côté PHP et unicité à définir/contrôler côté serveur ; aucune authentification réelle ni restriction du nom public ajoutée.
- HTML/JavaScript, README/plan et présente synthèse rédigés par l’IA. Syntaxe JavaScript, références d’aide et espaces Git contrôlés. Aucun nouveau CSS, asset, backend, staging ou commit pour cette étape ; décision de longueur désormais résolue.

### 28/10/2026 — Contrôle username partagé avec la connexion

- À la demande de Steve, mêmes attributs de username appliqués à la connexion : maximum 24, pattern ASCII lettres/chiffres/underscore/tiret, absence de correction/autocapitalisation, aide et feedback associés au champ. Nom affiché du profil inchangé.
- Fonction existante `setupUsernameValidation` paramétrée par identifiants du champ et du feedback, puis appelée pour inscription et connexion. Logique de contrôle non dupliquée, gardes pour pages sans ces champs conservées ; aucune nouvelle classe ou règle CSS. Soumissions toujours désactivées, aucun contrôle d’identifiants réels effectué.
- Question de Steve sur les noms et la future base : tirets/underscores sont des valeurs textuelles ordinaires. Distinction actuelle limitée à username de connexion et display_name public ; aucun champ prénom/nom séparé ni schéma SQL fonctionnel. Collecte séparée de prénom/nom déconseillée sans besoin produit défini ; unicité du username, sensibilité à la casse et validation PHP à préciser/implémenter lors du backend. Aucune migration engagée par cette discussion.
- HTML/JavaScript, résumé README/plan et présente note rédigés par l’IA. Tests navigateur sur les deux pages : espace signalé, correction ASCII valide et aria-invalid retiré, frappe bloquée à 24, soumission toujours désactivée. Syntaxe JavaScript, correspondance des contraintes HTML et espaces Git contrôlés. Aucun fichier PHP/SQL modifié, staging et commit laissés à Steve.

### 29/10/2026 — Repère pour la future modélisation SQL des noms

- À la demande de Steve, conserver ce repère pour la reprise backend : structure envisagée avec un `id` interne stable pour les relations entre tables, un `username` unique limité à 24 caractères (lettres ASCII, chiffres, underscore, tiret) et un `display_name` public non unique acceptant espaces et accents. Prénom/nom séparés non ajoutés sans besoin produit. Tiret et underscore sont des données textuelles ordinaires ; requêtes à paramétrer via PDO.
- Décision encore ouverte avant l’authentification : `Lucia` et `lucia` doivent-ils désigner le même compte ? Validation PHP, éventuelle normalisation et collation/contrainte d’unicité SQL devront être cohérentes. Ne pas déduire d’une validation frontend qu’un nom est disponible ; unicité à garantir côté base. Modèle proposé à confirmer lors de la conception, aucune table, migration ou authentification implémentée par cette note.
- Retrait de « Pour la connexion : » dans l’aide du username à l’inscription ; règles et comportement inchangés. HTML et présente note rédigés par l’IA, espaces Git contrôlés ; aucun JavaScript, PHP ou SQL modifié, commit laissé à Steve.

### 29/10/2026 — Jalon frontend statique avant PHP

- À la demande de Steve de terminer un checkpoint utile avant PHP, harmonisation du contenu des formulaires : notes de connexion et configuration déplacées en début de formulaire ; connexion/contact explicitement requis, configuration explicitement facultative dans cette maquette d’étudiant accompagné. Limite de 500 précisée dans les labels description/message ; compteur existant conservé. Note contact sortie du panneau pour la même lecture initiale. Aucun CSS ou JavaScript supplémentaire nécessaire.
- Contrôles source sur les huit pages : imbrication, un H1, unicité des identifiants, labels, descriptions/contrôles ARIA, alt, chemins locaux et ancres SVG ; fallbacks header/footer concordants et variantes publiques conservées. Variables/accolades CSS, XML SVG et syntaxe JS vérifiés. Tous les boutons de soumission restent désactivés.
- Navigateur intégré : 32 contrôles page/largeur (320, 375, 768, 1280px) sans débordement horizontal. Connexion au clavier : Tab du logo vers username, mot de passe puis révélation, focus visible, activation Espace/Entrée et saut du submit désactivé vers inscription. Inscription : choix natif du rôle au clavier, feedback username et confirmations e-mail/mot de passe, révélations indépendantes. Données d’essai fictives, aucun envoi.
- Configuration/contact : saisie plafonnée à 500 et compteurs corrects ; Espace coche une option ; intérêts sélectionnés à six puis effacés, besoins à sept puis effacés, groupes indépendants et états des boutons corrects. Parcours actifs parcourus jusqu’aux destinations connexion, inscription, accueil, flux étudiant, profil, configuration et FAQ ; navigation confirmée avec attente explicite du chargement. Pas de message console d’erreur dans le parcours final contrôlé. Vérification de rendu ne vaut pas validation sur téléphone réel ni audit complet d’accessibilité.
- Simulation Node du chargeur réel : succès, HTTP 404, rejet réseau, lecture de réponse en échec et cible absente ; fallback conservé dans les cas d’erreur, aucun fetch sans conteneur. Erreurs simulées, pas de panne réelle imposée au serveur. Préférence reduced-motion vérifiée en source lors des étapes précédentes, pas émulation du réglage système dans cette revue.
- Jalon retenu : base frontend statique prête pour migration progressive des inclusions PHP. État réel maintenu : pas de session, base, authentification ou sauvegarde ; présélection du rôle, adaptation parrain et navigation protégée encore ouvertes. Placeholders backend relus et toujours commentés, configuration privée non consultée. README/plan mis à jour sans modifier la documentation technique de périmètre.
- À la demande de Steve, pistes conceptuelles seulement ajoutées au plan : détail d’un parrain, suivi des demandes/parrainage, démarches/ressources et récupération d’accès. Aucun écran supplémentaire créé ni scope produit acté. HTML, documentation et présente synthèse rédigés par l’IA ; espaces Git contrôlés. Aucun staging ou commit effectué.

### 29/10/2026 — Préférence de suivi navigateur et relais PHP

- Steve souhaite pouvoir regarder les essais dans le navigateur intégré : préférence enregistrée dans la méthode du plan (annoncer, afficher les essais, distinguer source/simulations, garder l’onglet sur demande). Aucun changement de configuration de l’application ou d’automatisation effectué.
- Préparation à sa demande d’un prompt de relais vers son échange backend existant, sans envoi à un autre agent. Ordre proposé : relire le contexte, une inclusion PHP pilote sans base, étendre après contrôle, puis définir le modèle SQL avant PDO/authentification. Serveur PHP local déjà disponible ; WAMP/MySQL à démarrer seulement quand requis, tests du premier PHP exécutable à ne pas différer jusqu’à une grosse intégration.
- Notes et prompt rédigés par l’IA, espaces Git contrôlés ; aucun code applicatif, serveur, base, staging ou commit modifié.

### 29/10/2026 — Premier fragment de header préparé manuellement pour PHP

- Après explication ligne par ligne par l’IA, Steve remplace lui-même les commentaires de `backend/includes/header.php` par le contenu HTML du header Binô existant. Classes, lien d’accueil et référence au logo conservés ; aucun code PHP nécessaire dans ce fragment de présentation.
- Vérifications IA : contenu identique au fragment public actuel et contrôle `php -n -l backend/includes/header.php` réussi ; contrôle Git des espaces réussi. Aucun appel depuis une page à ce stade, aucun essai HTTP ou navigateur pendant cette étape : le rendu par inclusion reste à vérifier dès la saisie du premier appel PHP.
- Présente entrée rédigée par l’IA. Aucun fichier applicatif modifié par l’IA, staging ou commit effectué. Prochaine étape expliquée : préparer la version PHP pilote de l’inscription sans basculer les liens existants, remplacer son seul header de secours par une inclusion fixe et retirer son ID de ciblage JavaScript ; footer et interactions conservés.

### 29/10/2026 — Premier appel d’inclusion : exécution et correction à saisir

- Steve crée manuellement `frontend/public/createprofile.php` et saisit l’inclusion du header. Contrôle IA : `php -n -l` réussi et exécution CLI produisant le contenu du fragment, sans connexion SQL ni session.
- Relecture : le nouveau bloc header remplace par erreur le bloc `<head>` (métadonnées, titre et lien CSS absents), tandis que le header original et son ID de chargement JavaScript restent dans le body. Deux headers produits ; syntaxe PHP valide ne signifie donc pas structure HTML correcte. Correction expliquée à Steve, sans modification applicative par l’IA.
- Essais navigateur annoncés puis différés après ce constat source, jusqu’à correction de cette petite étape. Aucun essai HTTP ou navigateur effectué ni validation visuelle revendiquée. Présente note rédigée par l’IA ; contrôle Git des espaces effectué, staging et commits laissés à Steve.

### 29/10/2026 — Inclusion du header pilote corrigée et vérifiée

- Steve corrige manuellement `createprofile.php` : head restauré, header unique dans le body avec inclusion fixe et sans ID `site-header`. Vérifications IA : syntaxe PHP valide, exécution CLI réussie, un head et un header ; sortie identique à la page HTML après retrait du seul ID de chargement et normalisation des espaces entre balises.
- Début et fin des contrôles navigateur annoncés ; pilote ouvert visiblement dans le navigateur intégré sur `http://127.0.0.1:8000/createprofile.php`. Header/logo et styles affichés, lien de marque testé vers l’accueil. Sur le pilote, valeurs fictives saisies : conseil de longueur et confirmation des mots de passe visibles, bouton de révélation passant à « Masquer le mot de passe », soumission toujours désactivée. Retour sur le pilote avec champs réinitialisés et onglet conservé pour Steve.
- Contrôle ciblé du premier incrément, sans nouvelle recette exhaustive des confirmations e-mail/username, du responsive ou du clavier. Footer encore local ; liens entrants toujours vers la version HTML. Aucun SQL ni authentification. Code saisi/corrigé par Steve, contrôles et présente entrée réalisés par l’IA ; espaces Git vérifiés, aucun staging ou commit effectué.

### 29/10/2026 — Inclusion du footer : structure unique retenue et correction à saisir

- Steve choisit de conserver un seul couple `backend/includes/header.php` / `footer.php`, sans nouveau fichier de variante publique. Le footer PHP contient pour l’instant la navigation publique du pilote ; les conditions de session seront étudiées lors de l’authentification. Les autres pages et leurs fragments HTML restent inchangés.
- Steve saisit l’inclusion dans `createprofile.php` et copie le footer dans le fragment. Contrôles IA : syntaxe des deux fichiers valide, exécution CLI réalisée ; deux éléments footer produits car le fragment contient aussi le wrapper déjà présent dans la page. Sortie différente de l’original pour cette raison ; correction expliquée à Steve : conserver le wrapper dans la page et uniquement son contenu dans le fragment.
- Vérification navigateur annoncée puis différée jusqu’à correction, aucun essai visuel effectué à cette étape. Note rédigée par l’IA, espaces Git contrôlés ; aucun code applicatif modifié par l’IA, staging ou commit effectué.

### 29/10/2026 — Footer pilote corrigé et contrôlé

- À la demande explicite de Steve, l’IA retire uniquement les balises footer ouvrante/fermante du fragment `backend/includes/footer.php`. Le wrapper reste dans la page ; son contenu est inclus. Aucun changement de style, navigation, JavaScript, SQL ou authentification.
- Vérifications IA : syntaxe PHP du fragment et du pilote valide ; exécution CLI avec exactement un header et un footer. Sortie identique à la version HTML après retrait du seul ID de chargement header et normalisation des espaces entre balises. Espaces Git contrôlés.
- Essais annoncés et réalisés dans le navigateur intégré visible : rendu du footer public et des deux icônes, clic FAQ vers `aide.html`, retour au pilote et clic du lien Accueil du footer vers `index.html`, puis retour au pilote. Soumission affichée désactivée. Onglet conservé à la position du footer ; pas de nouvelle recette responsive/clavier ou de toutes les interactions du formulaire pendant ce contrôle ciblé.
- Plan actualisé avec le choix d’un couple unique de fragments PHP et l’état du pilote. Liens entrants encore inchangés : bascule manuelle proposée ensuite à Steve, paramètres de rôle à conserver. Correction du fragment et documentation réalisées par l’IA, premier appel saisi par Steve ; aucun staging ni commit effectué.

### 29/10/2026 — Liens d’inscription basculés vers PHP

- Steve modifie manuellement les quatre href dans `index.html`, `aide.html` et `login.html` vers `createprofile.php`, avec conservation de `?role=etudiant` et `?role=parrain` sur les deux liens de connexion. Relecture IA : différences limitées à ces quatre destinations ; aucune référence à `createprofile.html` restante dans les sources HTML/PHP du frontend.
- Essais annoncés et réalisés dans le navigateur intégré visible : clic inscription depuis accueil puis FAQ, retour connexion depuis le pilote, clic inscription étudiant puis parrain. Les quatre parcours aboutissent à la page PHP attendue ; paramètres conservés dans les URL. Choix du rôle encore vide et soumission désactivée, conformément à l’absence de traitement GET. Onglet pilote conservé avec URL rôle parrain.
- Contrôle Git des espaces réussi. Code modifié par Steve ; vérifications et présente entrée rédigées par l’IA. Aucun nouveau traitement PHP, SQL, staging ou commit effectué. Ancienne copie HTML conservée pour l’instant ; prochaine étape possible : retrait de cette copie après validation de la bascule, puis exercice de présélection PHP.

### 29/10/2026 — Retrait manuel de l’ancienne inscription HTML

- Steve supprime `frontend/public/createprofile.html` après validation de la bascule. Vérifications IA : fichier absent, suppression visible dans Git, aucune référence à cette ancienne URL dans `frontend/public/` ou `backend/`. Le frontend conserve huit écrans : sept pages HTML et l’inscription PHP.
- Aucun nouvel essai navigateur effectué pour ce retrait ; les quatre parcours vers PHP avaient été vérifiés à l’étape précédente. Présélection GET encore non implémentée ; premier bloc de lecture et de validation proposé à saisir par Steve avant de modifier les options du select.
- Présente entrée rédigée par l’IA, contrôle Git des espaces réussi ; aucun fichier applicatif modifié par l’IA, staging ou commit effectué.

### 29/10/2026 — Préparation du commit des premières inclusions PHP

- À la demande de Steve, arrêt avant l’exercice GET pour préparer un checkpoint : inscription migrée vers PHP, fragments privés header/footer, quatre liens entrants basculés et ancienne page HTML supprimée. Relecture du début de `createprofile.php` : aucun bloc de lecture du rôle ajouté, présélection toujours non implémentée ; formulaires désactivés, sans SQL ni authentification.
- README et état courant du plan synchronisés par l’IA : sept pages HTML et une PHP, arborescence, dépendances, exécution serveur et prochaine étape. Anciennes entrées datées du journal conservées comme historique. Contributions : saisie initiale et corrections manuelles de Steve, retrait du wrapper footer par l’IA à sa demande, contrôles et documentation par l’IA.
- Contrôles de ce checkpoint : syntaxe des trois fichiers PHP valide et espaces Git vérifiés. Les essais navigateur et comparaisons de sortie sont ceux détaillés dans les entrées précédentes ; aucun nouvel essai navigateur effectué pour cette préparation documentaire. Nouveau fichier `createprofile.php` encore non suivi et suppression HTML visibles dans Git ; tous deux à inclure dans le même commit. Message proposé, staging et commit exclusivement laissés à Steve.

### 29/10/2026 — Commit confirmé et lecture GET saisie manuellement

- Commit de Steve confirmé : `f497b14`, migration de l’inscription vers PHP avec header/footer partagés, liens entrants et documentation ; Git reconnaît le passage HTML vers PHP. Depuis ce commit, Steve ajoute manuellement le bloc GET proposé : lecture avec valeur par défaut vide et liste autorisée étudiant/parrain comparée strictement. Ce nouveau bloc n’est pas encore commité et ne modifie pas les options du select.
- Vérifications IA : syntaxe PHP valide et exécution CLI du fichier réel pour six entrées GET contrôlées (absente, étudiant, parrain, inconnue, tableau, vide). Variable finale conforme dans chaque cas ; sortie capturée sans soumission. Rechargement annoncé puis effectué dans le navigateur intégré visible avec rôle parrain : page rendue, choix encore vide comme attendu et création de compte désactivée. Contrôle navigateur terminé ; onglet conservé. Pas de nouvelle recette globale.
- Préférence de fiche quotidienne PHP ligne par ligne, à produire uniquement sur demande de Steve hors dépôt, précisée dans le plan ; notions et corrections de séance à reprendre. Tests et documentation réalisés par l’IA, code saisi par Steve ; espaces Git contrôlés, aucun staging ni commit par l’IA.

### 29/10/2026 — Présélection PHP du rôle vérifiée

- Steve saisit les trois attributs selected conditionnels dans les options de l’inscription. Lecture GET et liste autorisée déjà en place : une seule option marquée selon la valeur validée, placeholder si valeur vide/non reconnue. Mise en forme du fichier également modifiée par Steve ; aucune activation de soumission ni permission attribuée.
- Contrôles IA : syntaxe PHP valide, exécution du fichier réel pour six cas GET (absent, étudiant, parrain, inconnu, tableau, vide), exactement une option selected avec la valeur attendue dans chaque sortie. Différence relue et espaces Git contrôlés.
- Essais annoncés puis effectués dans le navigateur intégré visible : parrain et étudiant présélectionnés, rôle inconnu et paramètre absent laissant le placeholder ; bouton Créer mon compte toujours désactivé. Contrôles terminés, onglet conservé sans paramètre. Aucune nouvelle recette exhaustive des interactions, du responsive ou du clavier.
- Notions pour la fiche personnelle EOD : superglobale GET, opérateur ??, liste autorisée/in_array strict, comparaison ===, echo court <?=, opérateur ternaire et attribut HTML booléen selected ; PHP choisit le HTML initial, le navigateur affiche le select. Code saisi par Steve, contrôles et documentation réalisés par l’IA, aucun staging ni commit effectué.

### 29/10/2026 — Inclusions étendues manuellement au pilote connexion

- Steve prépare `login.php` à partir de `login.html`, avec les mêmes inclusions privées header/footer et sans leurs IDs de ciblage JavaScript. Version HTML et liens entrants conservés pendant la comparaison ; aucun traitement d’authentification ni bloc GET ajouté à la connexion.
- Contrôles IA : syntaxe PHP valide, exécution CLI produisant un header et un footer sans cibles du chargeur. Sortie identique à la version HTML après retrait du seul ID header et normalisation des espaces entre balises ; espaces Git vérifiés.
- Essais annoncés et effectués dans le navigateur intégré visible : page stylisée, soumission désactivée, saisie fictive et deux activations Espace sur le bouton de révélation avec alternance des libellés afficher/masquer. Premier clic automatisé sans changement observé, résultat de révélation validé par activation clavier uniquement. Les deux liens d’inscription atteignent la page PHP avec rôle étudiant puis parrain effectivement présélectionné. Retour au pilote connexion avec champs réinitialisés et onglet conservé. Pas de nouvelle recette responsive ni de test des identifiants réels.
- Code saisi par Steve ; tests et présente note réalisés par l’IA, aucun changement applicatif par l’IA, staging ou commit effectué. Prochaine étape manuelle : basculer les deux liens entrants dans accueil et inscription de `login.html` vers `login.php`, puis vérifier les parcours avant suppression de la copie HTML.

### 29/10/2026 — Bascule des liens de connexion vérifiée

- Steve remplace les deux liens entrants de connexion dans `index.html` et `createprofile.php` par `login.php`. Relecture IA : destinations correctes, aucune référence à `login.html` restante dans les sources frontend/backend ; syntaxe de connexion et inscription PHP valide, espaces Git contrôlés. Ancienne copie HTML non supprimée à cette étape.
- Essais annoncés et effectués dans le navigateur intégré visible : clic Se connecter depuis accueil vers `login.php`, clic inscription étudiant vers `createprofile.php?role=etudiant` avec présélection correcte, puis activation Entrée du lien de retour vers `login.php`. Clic automatisé initial du retour sans navigation observée ; parcours validé par activation clavier. Soumissions toujours désactivées, aucun envoi ni authentification.
- Contrôles navigateur terminés et onglet connexion conservé. Vérification ciblée des liens, sans nouvelle recette globale du responsive ou des formulaires. Modifications applicatives par Steve, vérifications et présente note par l’IA ; aucun staging ni commit effectué.

### 29/10/2026 — Retrait de l’ancienne connexion HTML et prochaine page

- Suppression de `login.html` par Steve confirmée : fichier absent, suppression visible dans Git et aucune référence applicative restante. Connexion et inscription sont désormais les deux écrans PHP ; contenu de démonstration et formulaires désactivés conservés. Aucun nouveau test navigateur pour cette suppression, parcours contrôlés à l’étape précédente.
- Prochaine répétition proposée à saisir par Steve : configuration du profil avec les mêmes inclusions privées publiques, sans GET, session ou persistance. Garder IDs, compteurs et groupes de cases pour préserver JavaScript ; tester avant bascule du seul lien entrant depuis le profil. Note rédigée par l’IA, espaces Git contrôlés, aucun code applicatif modifié ni staging/commit effectué par l’IA.

### 29/10/2026 — Préparation du checkpoint connexion et présélection

- Steve demande un commit avant de poursuivre la configuration du profil. Périmètre en attente confirmé : lecture/validation GET et selected conditionnel de l’inscription, connexion PHP et liens entrants, suppression de `login.html`, mise en forme des deux fragments partagés. Aucun `profileconfiguration.php` créé.
- README et plan actualisés par l’IA pour les six pages HTML et deux PHP, diagrammes, navigation et statut de la présélection ; journal complété sans supprimer les vérifications antérieures. Différences des fragments relues : indentation et fin de fichier uniquement, contenu conservé. Aucun code applicatif modifié par l’IA pendant cette préparation.
- Contrôle des espaces et syntaxe PHP de connexion, inscription et des deux fragments réussis. Essais navigateur et cas GET sont ceux des entrées précédentes, sans nouvelle recette exécutée ici. Message de commit proposé ; nouveau `login.php` et suppression HTML à inclure ensemble. Aucun staging ni commit effectué par l’IA.

### 29/10/2026 — Pilote configuration du profil vérifié avant bascule

- Steve crée manuellement `profileconfiguration.php` avec les mêmes inclusions header/footer. Relecture IA : syntaxe PHP valide, exécution CLI produisant un header et un footer sans IDs du chargeur ; sortie équivalente au HTML après normalisation du formatage et retrait du seul ID header. Compteurs, groupes et soumission désactivée conservés.
- Essais annoncés et réalisés dans le navigateur intégré visible : description « Bonjour » donnant 7 / 500, sélection des six intérêts puis des sept besoins, désélection indépendante des intérêts en conservant les besoins, puis désélection des besoins. États des boutons et compteurs conformes, soumission désactivée ; rechargement et retour à zéro confirmés, onglet conservé. Pas de nouvelle recette des limites à 500, du responsive ou de tous les liens.
- Un lien entrant reste à migrer : `profil.html` cible encore `profileconfiguration.html`. Consigne à Steve : remplacer ce href par `profileconfiguration.php` et vérifier le parcours avant de supprimer l’ancienne copie. Code saisi par Steve ; tests et présente note par l’IA, espaces Git contrôlés ; aucun code applicatif, staging ou commit effectué par l’IA à cette étape.

### 29/10/2026 — Lien profil vers configuration PHP validé

- Steve bascule le seul href de configuration dans `profil.html` vers `profileconfiguration.php`. Relecture IA : différence limitée à cette destination, aucune référence à l’ancienne URL HTML dans les sources frontend/backend ; syntaxe PHP et espaces Git valides.
- Essai annoncé et réalisé dans le navigateur intégré visible : ouverture du profil, activation Entrée du lien « Configurer mon profil », arrivée sur la configuration PHP avec formulaire et compteur initial présents, soumission désactivée. Contrôle terminé et onglet conservé. Tests des groupes et du compteur déjà détaillés à l’étape précédente, non répétés ici.
- Suppression de l’ancienne copie HTML désormais possible après cette validation, non effectuée par l’IA. Code modifié par Steve, tests et présente note par l’IA ; aucun staging ni commit effectué.

### 29/10/2026 — Ancienne configuration retirée, FAQ proposée ensuite

- Suppression manuelle de `profileconfiguration.html` confirmée : fichier absent, suppression visible dans Git et aucune référence applicative restante. Les parcours vers PHP et interactions avaient été vérifiés aux étapes précédentes ; aucun nouvel essai navigateur pour ce retrait.
- Prochaine répétition proposée à Steve : `aide.php` avec inclusions publiques existantes, compteur contact et envoi désactivé conservés. Vérifier la page avant de modifier les destinations FAQ dans les deux fragments, les pages HTML et leurs fallbacks ; un changement du footer PHP se propage aux trois pages déjà migrées. Aucune bascule FAQ effectuée à ce stade.
- Note rédigée par l’IA, espaces Git contrôlés ; aucune modification applicative, installation, staging ou commit par l’IA.

### 29/10/2026 — Pilote FAQ testé et préparation du checkpoint

- Steve crée manuellement `aide.php` avec les inclusions publiques existantes ; aucun lien FAQ basculé. Contrôles IA : syntaxe PHP valide, un header/un footer sans IDs du chargeur, sortie équivalente à `aide.html` après normalisation du formatage et retrait du seul ID header. Premier comparateur signalant uniquement un espace de fin de paragraphe ; contenu relu puis équivalence confirmée avec normalisation adaptée.
- Essais annoncés et réalisés dans le navigateur intégré visible : cinq réponses FAQ présentes, saisie « Bonjour » donnant 7 / 500, envoi désactivé, activation Entrée du lien inscription vers `createprofile.php`, puis du lien Accueil du footer vers `index.html`. Retour au pilote FAQ avec compteur réinitialisé, onglet conservé. Aucun essai de soumission, de limite 500, de responsive global ni nouvelle recette du lien FAQ encore vers HTML.
- Checkpoint demandé par Steve avant poursuite : configuration PHP avec lien profil et suppression de l’ancienne copie, plus FAQ PHP pilote conservant sa version HTML et ses anciennes destinations. README et plan actualisés par l’IA ; vérification des espaces et syntaxe des quatre pages PHP et deux fragments. Résultats navigateur de configuration et de ses liens consignés aux entrées précédentes, non répétés ici.
- Code saisi par Steve, contrôles et documentation par l’IA. Aucun staging ni commit effectué ; message proposé pour ce périmètre, bascule FAQ à réaliser dans l’étape suivante.

### 29/10/2026 — Migration complète des inclusions et liens, par incréments vérifiés

- À la demande explicite de Steve, l’IA termine les répétitions après les premiers exemples manuels. Git propre au départ, un commit local d’avance sur la référence `origin/main`. Aucune installation, modification de serveur, base ou authentification ; staging et commits toujours laissés à Steve.
- FAQ : bascule des liens dans pages, fragments et footer PHP, comparaison du rendu au HTML et activation du lien FAQ depuis la configuration vers `aide.php` dans le navigateur visible ; puis suppression de `aide.html`.
- Accueil : création de `index.php` avec les deux inclusions fixes, comparaison avant/après bascule des liens. Navigation FAQ → accueil PHP, contrôle visuel du header et du contenu puis ouverture de `/` réussis ; suppression de `index.html` après ces contrôles. Les liens directs anciens .html ne sont pas redirigés ; navigation actuelle entièrement basculée.
- Footer unique : ajout d’une condition `if ($showDemoNavigation ?? false): ... endif;` autour des deux contrôles de démonstration existants. Profil et deux flux définissent `$showDemoNavigation = true` avec commentaire explicite : variante de présentation de maquette, sans authentification ni autorisation. Les cinq autres pages gardent Accueil et FAQ uniquement. Aucun paramètre navigateur ne détermine cette variable.
- Profil : création/exécution de `profil.php`, comparaison au HTML, liens basculés, contenu et footer vérifiés visuellement puis activation du lien configuration. Footer public de la configuration conservé ; suppression de `profil.html` après validation.
- Flux étudiant : création/exécution et comparaison avant/après bascule, navigation accueil → flux étudiant → profil vérifiée dans le navigateur intégré ; trois profils, mascotte et actions désactivées conservés. Suppression de l’ancienne copie après contrôles.
- Flux parrain : création/exécution et comparaison avant/après bascule, page rendue avec Lucia, mascotte, actions désactivées et footer de démonstration. Une tentative d’activation depuis accueil a rencontré un élément périmé dans l’outil ; ouverture directe du flux et parcours vers le profil ensuite validés, sans déduire un résultat du clic non envoyé. Suppression de l’ancienne copie après ces vérifications.
- Après migration des huit pages et absence de dépendances aux cibles du chargeur : suppression de `loadPartial` et de ses deux appels dans `main.js`, ainsi que des deux fragments HTML publics. Contenu de secours dupliqué retiré lors de chaque conversion. Autres fonctions JavaScript, CSS et assets inchangés. Pas de routeur ou framework ajouté.
- Contrôles finaux IA : syntaxe/exécution des huit pages ; un header/un footer chacune ; IDs uniques ; destinations et assets locaux existants ; symboles SVG valides ; aucune ancienne URL HTML ni cible du chargeur ; variantes de footer conformes et toutes soumissions désactivées. Syntaxe JavaScript valide. Requêtes HTTP locales en lecture seule autorisées : huit pages et `/` en 200 sans PHP brut, avertissement ou erreur fatale dans la réponse.
- Régression dans le navigateur intégré visible après retrait du chargeur : révélation du mot de passe de connexion par Espace, lien parrain et présélection, e-mails différents signalés, mots de passe identiques confirmés, conseil de longueur ; configuration « Bonjour » à 7 / 500, sélections de six intérêts et sept besoins indépendantes. Données fictives sans soumission. Les tests de limites, appareils réels et recette responsive/accessibilité exhaustive ne sont pas répétés. Les comparaisons CLI ne remplacent pas les essais navigateur décrits séparément.
- README et plan réconciliés avec l’état final ; anciennes étapes conservées dans le journal. Matière pour fiche EOD personnelle : portée des variables dans une inclusion, booléen de présentation, syntaxe alternative if/endif, distinction navigation/autorisations et PHP/JavaScript ; fiche à produire hors dépôt uniquement sur demande de Steve. Code de répétition, suppression des copies testées, contrôles et documentation effectués par l’IA avec son autorisation. Aucun staging ni commit effectué.
- Complément final navigateur : compteur FAQ confirmé à 7 / 500 après retrait du chargeur ; nouvelle activation depuis `/` vers le flux parrain réussie avec URL PHP et contenu attendus. Cela complète la tentative initiale interrompue par l’état périmé de l’outil. Retour à l’accueil et onglet conservé ; début et fin des contrôles annoncés. Espaces Git et cohérence des deux diagrammes documentaires contrôlés en fin de passe.

### 29/10/2026 — Checkpoint frontend intégré à dev

- Steve confirme la fusion de la PR #5, de `frontend-checkpoint` vers `dev` : validation partagée des identifiants (`f6a5079`) et checkpoint frontend avant PHP (`c453c1c`). Les migrations PHP ultérieures restent sur `main`, hors de cette PR.
- Branche temporaire `frontend-checkpoint` supprimée par Steve après fusion. Une future PR de `main` vers `dev` permettra d’intégrer la suite PHP. Note rédigée par l’IA à partir des informations GitHub et confirmations de Steve ; aucune modification applicative ni opération Git effectuée par l’IA.

### 29/10/2026 — Consignes de lancement pour le groupe et séparation des branches

- Steve précise que `dev` reste délibérément au checkpoint avant PHP. Contrôle IA des références locales : `main` à `f79d36b` (migration PHP complète), `dev` à `956a8f1` (fusion du checkpoint) ; arbre de `dev` avec huit pages HTML et fragments publics. Pas de fetch ni nouvelle vérification du serveur GitHub pendant cette lecture ; aucune branche modifiée.
- README complété par l’IA : choix main/PHP ou dev/statique, clone et lancement portable depuis la racine avec PHP CLI, exemple de chemin Windows, adresse locale propre à chaque membre, ports, arrêt, absence de dépendances/base/configuration requises et mise à jour prudente d’une copie existante. Seconde copie optionnelle pour consulter dev sans toucher au travail PHP. Plan précisant le décalage intentionnel ; aucune fusion demandée ni effectuée.
- Prochaine étape proposée : discuter le modèle minimal et les règles encore ouvertes avant création des tables ou connexion PDO, en commençant par la casse/unicité du username et les champs requis. Aucun modèle considéré comme approuvé par cette proposition.
- Vérifications : cohérence des chemins/branches avec le dépôt et contrôle des espaces Git. Les commandes de clone/mise à jour ne sont pas exécutées ; le serveur Windows avait été testé aux étapes précédentes. Aucun essai sur les machines du groupe, macOS ou Linux revendiqué. Documentation écrite par l’IA, aucune modification applicative, installation, staging ou commit effectué.

### 29/10/2026 — Exclusions privées et clarification des chemins de lancement

- Steve demande confirmation des exclusions courantes et mise à jour documentaire, en différant les données. L’IA élargit la règle de configuration locale à `backend/config/*.local.php`, ajoute `.env`/`.env.*` avec exceptions pour modèles .example, emplacements réservés `backend/logs/` et `backend/sql/private/`, et extensions SQLite locales. Aucun dossier, fichier de données, secret ou mécanisme de chargement .env créé ; schéma SQL, code PHP et modèle de configuration restent versionnables.
- Vérification réelle par `git check-ignore --no-index` sur quatorze chemins de contrôle sans création des fichiers : neuf exclusions et cinq fichiers partagés/modèles conformes. Aucun fichier suivi ne correspond aux conventions privées vérifiées. Ce contrôle de chemins ne constitue pas une analyse du contenu de tout l’historique ni une preuve d’absence de secrets dans tout fichier suivi. Aucune opération sur l’index.
- README et plan précisent que gitignore ne protège pas les URL ni les fichiers déjà suivis. Les exports privés doivent rester dans l’emplacement désigné ; pas d’exclusion globale .sql qui masquerait le schéma partagé. Racine publique `frontend/public/` distincte des fichiers privés backend.
- Chemins locaux vérifiés : dépôt dans le dossier Git sur D:, exécutable PHP dans Wampserver sur C:, racine HTTP définie par -t. README expliquant qu’aucune copie dans wamp64/www ni configuration Apache n’est nécessaire au serveur intégré. Consignes portables du groupe conservées ; aucun changement de serveur ou de branche.
- Règles et documentation écrites par l’IA à la demande de Steve ; espaces Git contrôlés, aucune implémentation de données, recette navigateur supplémentaire, installation, staging ou commit effectué.

### 29/10/2026 — Deux guides personnels de lancement hors dépôt

- À la demande de Steve, l’IA prépare deux fichiers Markdown séparés hors dépôt : démarrage sur sa machine avec l’exécutable PHP déjà installé, et accompagnement du groupe disposant d’un clone existant. Étapes courtes, rôle des chemins, branche main/dev, port, arrêt et dépannage précisés ; aucun nouveau clone requis pour le groupe.
- Blocs de code vérifiés et consignes cohérentes avec le lancement précédemment testé ; aucune commande de clone/mise à jour ou installation exécutée, aucun essai sur les machines du groupe revendiqué. Guides personnels non ajoutés au dépôt, présente entrée rédigée par l’IA ; aucun staging ni commit effectué.

### 29/10/2026 — Fiche personnelle PHP de fin de séance

- À la demande de Steve avant arrêt de la séance, fiche Markdown détaillée rédigée par l’IA hors dépôt : exécution serveur, Wampserver/PHP intégré, chemins disque/URL, head/header, wrappers/fragments, require et __DIR__, variables/portée, GET et validation stricte, echo court/ternaire/selected, condition de footer, migration des liens et retrait du chargeur. Corrections réelles, tests et limites, exclusions Git, lancement du groupe et questions corrigées inclus ; données/authentification clairement non implémentées.
- Sources actuelles relues ; bloc GET comparé au code, huit extraits pédagogiques PHP contrôlés en syntaxe et clôture des blocs Markdown vérifiée. Ces contrôles de la fiche ne sont pas de nouveaux tests fonctionnels navigateur. Aucun fichier applicatif modifié, staging ou commit effectué ; fiche personnelle non ajoutée au dépôt. Travail arrêté pour aujourd’hui à la demande de Steve.

### 05/11/2026 — Checklist partagée de sécurité et de confidentialité

- À la demande de Steve, adaptation dans `docs/security_privacy.md` de sa checklist fournie hors dépôt. Document destiné à l’équipe et ses outils, avec statuts explicites « vérifié / problème trouvé / non applicable / non testé », application selon les fonctions présentes et aucune déclaration de conformité. Formulations orientées vers un agent superviseur remplacées par un compte rendu à l’équipe dans le journal.
- Liste transversale couvrant données/accès, validation, PDO, encodage, uploads, secrets, dépendances, cookies, information utilisateur et déploiement. Références OWASP/CNIL du document source conservées comme ressources à consulter aux étapes concernées ; aucun audit juridique ni revue actuelle de leurs contenus revendiqué. Authentification, base et uploads toujours non implémentés, sans cases déclarées vérifiées par anticipation.
- Lien ajouté au README et à la rubrique sécurité du plan ; arborescence mise à jour. Jalons de protection par étape conservés dans le plan pour éviter de recopier la checklist. Document source personnel conservé sans modification ; pas de nouveau fichier d’instructions agent ajouté à la racine.
- Adaptation et documentation rédigées par l’IA avec autorisation de Steve. Vérification des liens Markdown locaux, structure des blocs et espaces Git ; aucune modification applicative, recette de sécurité ou essai navigateur effectué. Arbre propre sur main au départ ; message de commit préparé pour Steve, aucun staging/commit effectué par l’IA.

### 12/11/2026 — Retours de Y. Delmas du 09/11 : parrainage et profil

- Notes transmises par Steve intégrées à la documentation technique et aux phases 7 et 9 du plan : mise à jour en AJAX de la carte après l’envoi, l’acceptation ou le refus d’une demande ; édition depuis `profil.php` sans passage par un écran de paramètres.
- Côté étudiant, après confirmation de l’envoi, conserver les informations du parrain visibles sur la même page et afficher un message d’attente dans sa carte. Côté parrain, actualiser la carte concernée après acceptation ou refus. Les deux interactions se font sans rechargement de la page.
- Notification d’acceptation avec lien vers le profil du parrain envisagée dans le lot 2. L’accès via le pied de page connecté et le rafraîchissement restent des pistes à arbitrer. Aucun fonctionnement en temps réel acté.
- Répartition précisée : composants HTML pour les boutons, formulaires et messages ; JavaScript pour l’interaction et l’actualisation locale ; PHP/SQL pour les autorisations, la validation et les données. Propositions non implémentées.
- Rédaction par l’IA à partir des notes de Steve ; différences et espaces Git vérifiés. Aucun code modifié, aucun essai navigateur, staging ou commit effectué.

### 12/11/2026 — Retours de Y. Delmas du 12/11 : JavaScript et mots de passe

- Revoir ce que le HTML et le navigateur fournissent pour masquer et révéler un mot de passe, puis vérifier le besoin d’une bascule commune entre les états visible et masqué.
- Pour évaluer la force du mot de passe, examiner une bibliothèque JavaScript existante plutôt que développer la comparaison avec une liste de motifs prévisibles. Le choix de la bibliothèque reste à faire.
- Simplifier `main.js` en réduisant les répétitions et en ajoutant des commentaires qui expliquent les interactions. Privilégier les fonctionnalités natives et les bibliothèques existantes lorsqu’elles couvrent le besoin.
- Consignes associées transmises par Steve : [instructions de l’enseignant pour l’étape JavaScript sur Azraël](https://azrael.sha.univ-poitiers.fr/~ydelmas/26-27-m2-programmation/projet-yannis/etape-5-js/instructions-enseignant.txt). Les conventions et l’ordre de travail sont repris dans le [plan de développement](plan_dev.md). La saisie et le test des premiers exemples restent à Steve. Ajout documentaire réalisé par l’IA, sans modification du code ni essai navigateur.

### 12/11/2026 — Simplification de la bascule de visibilité du mot de passe

- Après accord de Steve, l’IA réduit le callback de `setupPasswordToggle` à une décision (`shouldReveal`) qui détermine le type du champ et le libellé du bouton. JSDoc en français ajouté ; noms, sélecteurs et trois libellés fonctionnels conservés. Aucune dépendance ajoutée.
- Avant modification, les trois boutons ont été vérifiés au clavier dans le navigateur intégré visible par l’IA. La version proposée a été simulée pour les trois associations, avec vérification de leur indépendance et du garde-fou en l’absence d’éléments. Après application, syntaxe JavaScript et différences Git contrôlées par l’IA. Steve confirme le fonctionnement de la version modifiée dans le navigateur ; aucun nouvel essai navigateur réalisé par l’IA après l’application.
- Steve souhaite conserver des commits courts après chaque incrément validé. Message proposé par l’IA ; aucun staging ni commit effectué.

### 12/11/2026 — Simplification du retour de confirmation

- À la demande de Steve, l’IA réduit `setupFieldConfirmation` à un choix de message puis une seule écriture du retour. Comparaison exacte, écoute des deux champs et effacement du message si la confirmation est vide conservés pour l’e-mail et le mot de passe.
- La simulation de la proposition a donné les mêmes résultats que l’ancienne version sur les deux paires. Steve confirme le bon fonctionnement dans le navigateur après application. Il relève que la documentation détaillée agrandit le fichier : l’IA conserve un JSDoc court qui explique la règle du champ vide, sans répéter les noms de paramètres. Ce dernier changement ne touche que le commentaire. Syntaxe et différences Git vérifiées ; aucun nouvel essai navigateur, staging ou commit par l’IA.

### 12/11/2026 — Libellés des boutons de révélation dans les gabarits

- À la demande de Steve, après clarification du retour enseignant, les trois boutons gardent leurs libellés visibles en français dans `login.php` et `createprofile.php`. Le texte initial fournit le libellé « Afficher » ; `data-hide-label` fournit le libellé « Masquer », avec la formulation propre à la confirmation. `setupPasswordToggle(buttonId)` utilise `aria-controls` pour retrouver le champ et ne contient plus de libellé en dur.
- Code écrit par l’IA ; lint PHP et syntaxe JavaScript réussis. Simulations à partir des deux pages rendues par PHP : trois cibles et libellés vérifiés, champs indépendants, valeurs conservées, garde-fou en l’absence d’éléments. `main.js` passe de 6 717 à 6 298 octets avec les mêmes fins de ligne. Steve confirme le fonctionnement dans le navigateur ; aucun nouvel essai navigateur réalisé par l’IA. Différences Git contrôlées, aucun staging ni commit effectué.
- Incrément suivant : remplacer l’heuristique de robustesse et sa liste codée en dur par une bibliothèque locale, chargée seulement à l’inscription. Le CSS gardera la maîtrise de l’indicateur ; la confirmation des deux champs reste indépendante.

### 12/11/2026 — Préparation des fichiers locaux de zxcvbn-ts

- À la demande de Steve, l’IA prépare la variante légère retenue : cœur `4.2.0`, données et motifs communs `4.1.3`, traductions françaises seules `4.1.2`. Le dictionnaire français complet est écarté pour réduire le poids, au prix d’une moins bonne détection de certaines suites de mots français. Archives npm téléchargées sans installation dans le dépôt ni exécution de scripts de cycle de vie.
- Fichiers navigateur copiés sans modification sous `frontend/public/assets/js/vendor/zxcvbn-ts/`, avec versions, provenance et licences. Taille mesurée : 539 777 octets bruts, 248 020 en gzip séparé ; variante avec dictionnaire français complet : 1 172 048 octets bruts, 541 665 en gzip séparé. Aucun chargement par un gabarit pour l’instant, aucun changement de comportement.
- Vérifications IA : fichiers comparés aux archives d’origine et exécution locale avec des exemples fictifs, sans réseau, dans Node ; retour français et distinction de scores contrôlés. Aucun essai navigateur, staging ni commit effectué. Prochaine étape : brancher l’estimation sur l’inscription uniquement et retirer la liste et les règles maison, sans toucher à la confirmation des champs.
- Contrôle HTTP local complémentaire avant commit : le serveur PHP de développement a servi les trois fichiers avec un statut 200, le type `application/javascript` et un contenu identique aux fichiers du dépôt, y compris pour `translations-fr.mjs`. Serveur temporaire arrêté après le contrôle ; aucun essai navigateur à cette étape.

### 12/11/2026 — Estimation locale de la robustesse à l’inscription

- À la demande de Steve, l’IA crée `password-strength.mjs` avec une seule fonction d’actualisation. Les deux scripts locaux de la bibliothèque sont chargés uniquement dans `createprofile.php` ; le module importe les traductions françaises. Le champ de mot de passe alimente le calcul local et le paragraphe existant affiche le score de 0 à 4 et un conseil si disponible, sans appel réseau pour le calcul. Effacer le champ efface le retour.
- L’heuristique et la liste maison sont retirées de `main.js`, qui passe de 6 298 à 5 103 octets à fins de ligne identiques. La confirmation, la révélation et les contraintes du formulaire restent indépendantes. L’estimation n’est pas une règle de validation serveur. Aucun CSS ajouté dans cet incrément.
- Vérifications IA : syntaxe PHP/JS, ordre des balises dans le rendu PHP, chargement réservé à l’inscription et simulation avec les fichiers locaux pour scores distincts, conseil français, effacement, confirmation et révélation. Steve confirme le fonctionnement dans le navigateur ; aucun essai navigateur réalisé par l’IA dans cet incrément. README, plan et notice locale actualisés ; aucun staging ni commit effectué.

### 12/11/2026 — Initialisation simplifiée des groupes de sélection

- À la demande de Steve, l’IA transmet directement chaque fieldset trouvé à `setupTagSelection` par une seule recherche DOM. Sur les autres pages, la liste vide n’appelle pas la fonction. Le compteur, les boutons et le déplacement du focus sans défilement sont inchangés. HTML garde les cases natives ; JavaScript garde les actions immédiates par groupe.
- Le retour de robustesse textuel est conservé ; mise en forme reportée à la passe CSS dans le plan. L’indentation déjà modifiée dans le module de robustesse est laissée intacte.
- Syntaxe JavaScript, différences Git et simulation Node contrôlées par l’IA : groupes indépendants, compteur, états des boutons, focus et page sans groupe. Essai navigateur à effectuer par Steve. Aucun staging ni commit effectué.

### 12/11/2026 — Relecture des commentaires JavaScript applicatifs

- Steve confirme le bon fonctionnement des sélections groupées dans le navigateur après simplification. À sa demande, l’IA relit ensuite `main.js` et `password-strength.mjs`, les deux fichiers JavaScript applicatifs hors bibliothèque. JSDoc en français sur les fonctions nommées et commentaires ciblés sur les contraintes natives, l’effacement d’erreur, la mise à jour groupée et l’ordre de chargement du module. Aucun fichier de bibliothèque retouché.
- Relecture fondée sur les conventions du plan ; le document enseignant lié n’a pas pu être ouvert. Syntaxe des deux fichiers contrôlée et code hors commentaires comparé à `HEAD` : aucun changement exécutable. Pas de nouvel essai navigateur pour cette passe de commentaires ; aucun staging ni commit effectué par l’IA.

### 12/11/2026 — Chargement JavaScript limité et clôture de la passe

- À la demande de Steve, l’IA retire la balise de chargement de `main.js` dans `index.php`, `profil.php`, `fluxetudiant.php` et `fluxparrain.php`, qui n’ont aucun contrôle ciblé par ce fichier. Connexion, inscription, configuration et FAQ conservent le script ; zxcvbn-ts reste réservé à l’inscription. Aucun changement au code JavaScript, au CSS ou aux fichiers de bibliothèque.
- Contrôles IA : lint et rendu des huit pages PHP, présence du header/footer, chargement des scripts conforme et différences PHP limitées à ces quatre retraits. Syntaxe ES2017 contrôlée pour les deux fichiers applicatifs, avec JSDoc sur leurs onze fonctions nommées. Liens Markdown locaux, blocs et espaces Git vérifiés.
- Essais dans le navigateur intégré visible : accueil et deux liens vers les flux, flux parrain → profil → configuration, absence de script sur les quatre écrans et présence sur les quatre autres. Compteurs de description et de contact, sélection/désélection indépendante au clavier, erreur de nom de connexion puis correction, révélation au clavier, score de robustesse et effacement du retour, correspondance du mot de passe et différence d’e-mail vérifiés. Une première ouverture sur le port alternatif et une activation clavier du lien parrain n’ont pas abouti ; parcours confirmé ensuite sur le port habituel par clic. Données fictives, aucun formulaire soumis, pas de recette exhaustive. Serveurs temporaires arrêtés.
- Relecture des consignes Markdown du dépôt : conventions de syntaxe, rôles PHP/HTML/JS/CSS, français des commentaires, documentation et limites de sécurité cohérents avec l’état actuel. L’original des consignes enseignant n’a pas pu être vérifié ; référence aux conventions consignées dans le plan. Pas de factorisation supplémentaire recommandée pour les interactions présentes. Mise en forme du retour de robustesse, édition sur place et demandes AJAX restent à traiter dans des incréments distincts.
- Modifications, contrôles et documentation par l’IA à la demande de Steve ; staging et commit laissés à Steve.

### 12/11/2026 — Revue HTML/CSS après la passe JavaScript

- Revue en lecture seule sur `main` à `8540faa`. L’agent HTML/CSS a contrôlé le rendu PHP des huit pages, les repères de structure, les chemins locaux, les références d’identifiants, le chargement des scripts, les boutons de révélation, les soumissions désactivées, l’état initial des cases à cocher et quatre cas de présélection du rôle.
- À la demande de Steve, les pistes de correction sont reportées : annonces des retours de validation à vérifier d’abord avec un lecteur d’écran, séparation des sélecteurs d’état pressé pour les navigateurs qui ne prennent pas en charge `:has()`, et regroupement facultatif des contours de focus. Les structures de cartes sont conservées. Leurs dépendances CSS de voisinage et d’imbrication seront à prendre en compte lors de l’incrément AJAX.
- Le navigateur intégré n’a pas répondu à temps lors de cette revue. Les essais aux petites et grandes largeurs, le parcours Tab et le focus visible, les changements d’état des cases, les mouvements réduits et les annonces du lecteur d’écran restent à vérifier pour cette passe. Les résultats des essais JavaScript précédents sont consignés dans l’entrée ci-dessus. Aucun changement applicatif ni formulaire soumis.

### 13/11/2026 — Priorité au modèle de données et à la création de profil

- Steve confirme la reprise du chantier MySQL/PHP à partir du questionnaire d’équipe. Le premier parcours à préparer couvre les champs requis, les tags selon le rôle, la validation PHP, l’enregistrement et la relecture d’un profil. L’activation de la sauvegarde pour un utilisateur connecté dépend de l’identification du compte et du contrôle du propriétaire.
- L’édition sur place et les actions AJAX des demandes reprendront avec leurs traitements serveur. La notification d’acceptation et l’éventuel bouton de pied de page restent des sujets ultérieurs. La passe JavaScript du 12/11 est terminée. La mise en forme du retour de robustesse et les suites de la revue HTML/CSS restent reportées.
- README et plan mis à jour par l’IA à la demande de Steve. `schema.sql` et `db.php` sont encore préparatoires. Aucun code applicatif ni schéma SQL modifié.

### 13/11/2026 — Fiche de révision JavaScript ligne par ligne

- À la demande de Steve, l’IA prépare une fiche Markdown personnelle hors dépôt à partir de `main.js` et `password-strength.mjs` sur `main` (`104be2f`). Elle explique les liens avec les gabarits PHP, les événements, les contraintes natives, la bibliothèque locale et les limites de ces interactions. Les fichiers tiers ne sont pas annotés.
- Les six extraits numérotés correspondent aux sources et les 158 lignes non vides de ces extraits sont expliquées. Syntaxe JavaScript et espaces Git contrôlés. Aucun code applicatif modifié, aucun nouvel essai navigateur, staging ou commit effectué. La reprise des interactions reste liée aux prérequis PHP/SQL de l’entrée précédente.

### 19/11/2026 — Mise à jour du dossier de l’étape 2 et intégration PHP sur dev

- Fusion de main dans dev confirmée dans les références locales (PR #6, commit 639ba0f). Les arbres des deux branches sont identiques avant cette mise à jour documentaire. Le README et le plan décrivent désormais les deux branches PHP et l’accès au checkpoint HTML par le commit c453c1c.
- Documentation technique complétée selon la checklist du rendu avec le contexte d’usage, deux personas provisoires, les événements JavaScript, les composants et versions de zxcvbn-ts, le passage des fragments AJAX aux inclusions PHP et le lien vers les sources. Les scénarios, les lots et le PDF de wireframes existants sont conservés.
- Les tâches JavaScript dépendant des comptes et profils persistants sont recensées avec leurs prérequis PHP. L’adresse publique sur Azraël reste à fournir après déploiement et vérification. Aucune publication ni validation du rendu sur Azraël réalisée pendant cette passe.
- Mise à jour documentaire par l’IA à la demande de Steve. Contrôle des liens locaux, des sections et des espaces Git. Aucun code applicatif modifié, staging et commit laissés à Steve.

### 19/11/2026 — Réduction des répétitions documentaires

- Le plan regroupe les anciens bilans de phases et leurs vérifications en un état synthétique, avec renvoi au journal pour le détail historique. Les règles de saisie accompagnée et de préparation des fiches personnelles sont regroupées.
- Le README conserve le lancement, les exclusions Git et un aperçu des écrans. Les événements JavaScript restent détaillés dans la documentation technique et l’arborescence dans le plan.
- Le dossier de rendu, les décisions métier, les critères de sécurité et les entrées historiques du journal sont conservés. Liens locaux, ancres Markdown et espaces Git contrôlés. Mise à jour par l’IA à la demande de Steve, sans modification applicative.

### 19/11/2026 — Relecture finale pour les agents et les lecteurs du dépôt

- AGENTS.md pointe directement vers les priorités et la méthode de travail accompagné. Le README indique dès l’ouverture le statut de maquette et le prochain chantier.
- Le plan précise l’état des branches après la fusion, complète l’arborescence et renvoie aux règles de matching du document technique. La section hébergement décrit désormais la publication de la version PHP sur Azraël.
- Les accents endommagés lors de la restauration des trois schémas pédagogiques ont été corrigés. Les huit blocs Mermaid du plan sont conservés. Relecture fondée sur les consignes de Delmas fournies par Steve, contrôle des liens locaux, ancres et espaces Git. Aucun code applicatif modifié.

### 23/11/2026 - Revue ciblée de sécurité de zxcvbn-ts

- Rapport de l'agent JavaScript transmis par Steve : revue en lecture seule sur `main`, commit `936dae7`. Conclusion limitée au prototype actuel : aucune transmission ni persistance du mot de passe trouvée dans le code relu, aucune vulnérabilité publiée applicable aux versions interrogées. Cette revue ciblée ne prouve pas l'absence de défaut et ne constitue pas un audit global. Aucun fichier modifié par cette revue, installation, script de cycle de vie ou formulaire soumis ; fonctionnalités JavaScript en attente toujours suspendues.
- Inventaire confirmé par l'agent : `@zxcvbn-ts/core` **4.2.0**, `@zxcvbn-ts/language-common` **4.1.3**, traductions seules de `@zxcvbn-ts/language-fr` **4.1.2** ; dépendances intégrées `fastest-levenshtein` **1.0.16** et `@zxcvbn-ts/dictionary-compression` **3.0.1**. Archives officielles récupérées en mémoire, empreintes SHA-512 comparées aux métadonnées npm et trois scripts locaux identiques octet pour octet aux fichiers publiés. Sources embarquées dans les source maps concordantes avec les deux dépendances. Cela vérifie la correspondance avec les artefacts npm, pas la chaîne de construction ni les comptes des mainteneurs.
- Contrôles de vulnérabilités rapportés : requêtes à l'[API OSV par version](https://google.github.io/osv.dev/post-v1-querybatch/) pour les cinq composants, toutes sans résultat, et consultation des avis amont. [CVE-2023-34109 / GHSA-38hx-x5hq-5fg4](https://github.com/zxcvbn-ts/zxcvbn/security/advisories/GHSA-38hx-x5hq-5fg4) concerne le cœur avant **3.0.2** ; notre **4.2.0** est hors plage et l'intégration n'utilise pas l'argument facultatif `userInputs`. Un simple `npm audit` n'inventorie pas suffisamment ces fichiers copiés manuellement.
- Relecture de l'intégration : scripts locaux limités à l'inscription, traductions importées localement, calcul sur l'événement `input` et affichage avec `textContent`. Seul le mot de passe est fourni à l'estimateur ; confirmation séparée dans `main.js`. Aucun appel réseau, journalisation, stockage navigateur ou sortie HTML non sûre trouvé dans ce parcours. Le résultat conserve temporairement des données dérivées du mot de passe en mémoire, sans persistance par notre code.
- Essais rapportés dans le navigateur intégré visible : retours faible/fort, confirmation identique/différente, entrée longue et effacement vérifiés avec données fictives ; aucun avertissement ou erreur JavaScript capturé. Les journaux HTTP locaux montrent les assets attendus et un favicon absent, sans requête locale supplémentaire pendant la saisie. **Limite : aucune trace réseau complète disponible ; l'absence de trafic externe n'a donc pas été indépendamment démontrée à l'exécution.** Le calcul local est étayé par la relecture du code.

Suites recommandées par l'agent, non implémentées :

| Importance | Constat | Suite à prévoir |
| --- | --- | --- |
| Modérée | Le cœur **4.3.0**, publié après l'intégration selon le rapport, corrige plusieurs défauts de score (Unicode, dates, substitutions, autres motifs). L'absence du dictionnaire français réduit aussi la reconnaissance des expressions françaises. | Préparer une mise à jour ciblée et testée avant l'ouverture de vraies inscriptions ; distinguer les corrections applicables de celles d'options non utilisées. Voir le [changelog amont](https://raw.githubusercontent.com/zxcvbn-ts/zxcvbn/master/packages/libraries/main/CHANGELOG.md). Aucun indice de vol de mot de passe associé à ces défauts. |
| Faible à modérée | Calcul synchrone : environ **7–9 ms** pour des exemples ordinaires, jusqu'à **1,25 s** pour un exemple structuré de 256 caractères dans les essais automatisés locaux rapportés. | Réexaminer la réactivité avant activation réelle. L'estimation est limitée aux **256 premières unités UTF-16** ; un exemple de 10 000 caractères a été tronqué en interne. Cette limite ne tronque pas le champ réel et ne remplace pas la validation PHP. Durées dépendantes du contenu et de la machine. |
| Faible | Les cinq composants sont sous licence MIT. Les trois licences principales concordent avec l'amont après normalisation des fins de ligne, mais la mention `Copyright (c) 2024 zxcvbn-ts` de la dépendance de décompression manque dans les notices conservées. | Ajouter sa notice de licence originale lors d'un petit incrément documentaire dédié. Les attributions du dictionnaire français restent conservées, bien que ce dictionnaire soit exclu. |

- Aucune correction de sécurité urgente indiquée par le rapport. Conserver versions et empreintes ; vérifier les cinq versions et les avis amont avant déploiement, lors d'un changement de dépendance et environ une fois par mois pendant le développement actif. Les scanners automatiques peuvent manquer les fichiers tiers copiés manuellement.
- Risques distingués : un script compromis pourrait lire les champs de la page et agir dans son origine. Les fichiers locaux figés évitent une dépendance CDN active, sans supprimer les risques de chaîne d'approvisionnement ou d'injection. Le JavaScript navigateur reste normalement soumis aux restrictions du navigateur ; les scripts d'installation peuvent disposer des droits du compte de développement et n'ont pas été exécutés pendant cette revue, ni selon la méthode d'acquisition initiale consignée.
- Présente entrée rédigée par l'IA à la demande de Steve à partir du rapport fourni, sans reproduire ses essais ni revérifier les sources externes. Aucun changement applicatif, staging ou commit effectué pendant cette mise à jour documentaire.

### 23/11/2026 — Direction artistique « Cobalt & abricot »

- Steve retient la palette « Cobalt & abricot » de Figma, Maquettes v2. Selon le compte rendu de l’agent DA, les valeurs ont été relevées directement dans Figma par l’IA ; Steve a prévisualisé les changements localement et choisi un contour noir de 1,5 px pour les h1 et des traits noirs pour les personnages.
- Diff local relu sur `main` : variables de couleur existantes actualisées dans `style.css`, h1 cobalt à contour noir de 1,5 px, mot-symbole « Binô » blanc chaud avec contour bleu conservé à 3 px. Surcharge locale de `--color-border` sur les SVG du logo et des titres pour les contours, détails du visage et bras noirs ; texte des tags sélectionnés utilisant `--color-on-action`. Déclarations de couleur et contour retirées de la règle commune des titres pour laisser ces deux traitements distincts. Aucun changement de structure ni de comportement.
- Silhouette de `avatar-default.svg` passée à `#7C92B3`. Modifications applicatives attribuées à l’IA d’après le handoff ; présente synthèse rédigée par l’IA après relecture du diff, sans nouvelle consultation de Figma ni essai navigateur. Contrôle des espaces Git réussi ; responsive, clavier et contrastes de l’ensemble des pages restent à vérifier. Notes locales préexistantes conservées ; changements non stagés et non commités, opérations Git laissées à Steve.

### 23/11/2026 — Entrée Notifications dans le footer de démonstration

- Steve ajoute, par petits blocs proposés et expliqués par l’IA, le symbole de cloche `notifications` dans `navigation.svg`, puis un bouton « Notifications — à venir » entre Démarches et Mon profil dans le fragment partagé. Bouton natif désactivé, SVG décoratif et nom accessible fourni par `aria-label` ; aucune action, compteur fictif ni dépendance JavaScript ajouté.
- Entrée limitée à la condition de démonstration existante : profil et deux flux. Classes, dimensions, état désactivé et variables de couleur existants réutilisés, sans ajout CSS ni nouvelle palette. Panneau, notifications serveur, liens vers les profils et contrôles d’accès restent futurs ; plan et documentation technique précisés par l’IA. Nettoyage HTML/CSS précédemment reporté laissé de côté.
- Steve confirme l’affichage et l’indisponibilité dans son navigateur, puis l’absence de débordement à 320 et 375 px et le parcours Tab : le bouton Notifications désactivé est ignoré, les liens actifs restent accessibles. Contrôles IA distincts : XML du sprite valide avec symbole unique, rendu PHP des huit pages réussi, entrée présente uniquement dans les trois variantes attendues avec nom français et attribut disabled ; espaces Git vérifiés. Aucun nouvel essai navigateur par l’IA ni essai lecteur d’écran.
- Code saisi par Steve, documentation et vérifications de source par l’IA ; notes locales préexistantes conservées. Aucun staging ni commit effectué par l’IA.

### 23/11/2026 — Modèle de compte et de profil retenu

- Steve confirme un compte, un profil et un rôle courant par identifiant de connexion. L’inscription crée une ligne dans `users` et la configuration complète cette même ligne. Un passage d’étudiant à parrain validé conserve le compte et le profil.
- Plan et documentation technique mis à jour par l’IA. Le prochain travail porte sur les règles de complétude, la ville, les langues, les tags et l’accès des parrains en attente, ainsi que sur les versions des serveurs de base de données. Aucun schéma ni code modifié. Staging et commits laissés à Steve.

### 24/11/2026 - Spécification initiale des comptes et profils validée

- Steve valide le questionnaire et le blocage du changement étudiant vers parrain tant qu'un parrainage actif ou une demande en attente subsiste. Une ligne `users` conserve le compte, le profil unique et le rôle courant. Aucun SQL ni traitement PHP implémenté pendant cette passe.
- La section 3.1 du document technique centralise champs, complétude, catalogues évolutifs, accès avant vérification/approbation et changement de rôle. Matching limité à la ville universitaire et à une langue commune ; villes initiales Poitiers, Bordeaux, Paris. Contact distinct, avatar par défaut et validation manuelle initiale des parrains retenus. Suppression des liens de langues/tags et des jetons avec le compte ; règles des demandes et signalements à définir dans leurs incréments.
- Plan recentré sur dictionnaire, diagramme et saisie SQL accompagnée, avec renvoi vers la spécification pour éviter les listes répétées. Historique, scénarios et Mermaid conservés. Version locale à vérifier avant exécution SQL ; Azraël et envoi des e-mails à confirmer au moment pertinent, sans lever l'exigence de vérification.
- Documentation mise à jour par l'IA à la demande de Steve, modifications locales préexistantes conservées. Aucun essai navigateur/base, staging ou commit effectué.

### 24/11/2026 - Environnement MySQL local confirmé avant le premier SQL

- Handoff de l'agent SQL transmis par Steve : MySQL Community Server **9.1.0**, connexion TCP/IP à `127.0.0.1:3306`, phpMyAdmin **5.2.1**, PHP **8.3.14**. Après un premier échec de connexion, accès administratif local confirmé. Aucune base Binô encore créée ; aucun blocage d'accès signalé.
- Vérification rapportée en lecture seule : aucun objet de base, identifiant ou fichier projet modifié. Le compte d'administration servira à créer la base et appliquer le schéma ; PDO utilisera ensuite un compte applicatif distinct, aux droits limités à la base Binô. Ce compte applicatif n'est pas encore créé.
- Prérequis local levé dans le plan. Prochain incrément : dictionnaire de données et diagramme, explication des choix de base/encodage/collation, puis création et contrôle par Steve en petits blocs. Favoriser une structure portable et signaler les choix spécifiques à la version locale. Azraël et le moyen d'envoi des e-mails restent à confirmer au moment pertinent.
- Entrée documentaire rédigée par l'IA à partir du rapport fourni, sans nouvelle connexion à MySQL ni reproduction de la vérification. Aucun SQL exécuté, code applicatif modifié, staging ou commit effectué pendant cette mise à jour.

### 07/12/2026 — Première base locale et table des comptes

- Steve exécute les blocs dans phpMyAdmin sur MySQL 9.1.0. La base `bino` est créée et ses paramètres `utf8mb4` et `utf8mb4_unicode_ci` sont confirmés via `information_schema.SCHEMATA`. Le répertoire de données est identifié via `SHOW VARIABLES LIKE 'datadir'`.
- Steve crée les catalogues `university_cities`, `languages`, `interests` et `support_categories`, puis insère respectivement 3, 8, 6 et 7 valeurs de référence. Structures contrôlées dans phpMyAdmin et insertions confirmées par Steve. Rechargement du volet de navigation après l’absence temporaire de `languages` dans la liste latérale.
- Steve crée `users`. Les colonnes, valeurs par défaut et index uniques sur le nom d’utilisateur et l’e-mail sont contrôlés dans Structure. Les métadonnées confirment la présence de `chk_users_role` et la référence de `university_city_id` à `university_cities.id`. Les cas de rejet et de suppression restent à tester.
- SQL saisi, vérifié et commité par Steve dans `backend/sql/schema.sql` jusqu’à `be283b1`. L’IA a proposé les blocs, relu les diffs et consigné les résultats communiqués. Aucun SQL exécuté par l’IA, aucun staging ni commit de sa part. Aucun réimport complet vérifié pendant la séance.
- Séance arrêtée avant les tables de liaison. `user_languages` a été proposé sans exécution rapportée et ne figure pas dans le schéma versionné. Reprise avec cette table, puis les autres liaisons et les jetons de vérification. PDO, parcours PHP, Azraël et envoi des e-mails restent à traiter.

### 08/12/2026 — Palette Lilas & Citron

- À la demande de Steve, l’IA relève les variables du mode « Lilas & citron » dans Figma et remplace uniquement sept valeurs de couleur existantes dans le bloc `:root` de `style.css` : texte, fond, surfaces, boutons secondaires, bordures, actions et header/footer. Alias des icônes et couleurs de texte sur actions/header/footer conservés ; aucune règle de composant, dimension, animation, SVG ou interaction modifiée.
- Steve ajuste ensuite `--color-button-secondary` de `#CFFF00` à `#D4FF00`, sur proposition de l’IA, pour accentuer la teinte citron. Valeur finale confirmée dans le diff local ; avatar et contours noirs spécifiques conservés conformément au périmètre CSS limité aux variables.
- Relecture du diff et contrôle des espaces Git par l’IA ; aucun nouvel essai navigateur, responsive, clavier ou contraste réalisé par l’IA pour cette palette. Synthèse rédigée par l’IA à la demande de Steve ; historique conservé, staging et commit laissés à Steve.

### 08/12/2026 — Tables de liaison et vérification de l’e-mail

- Steve crée `user_languages`, `user_interests` et `user_support_categories` dans phpMyAdmin. Les vues Structure et Relation confirment les clés primaires composées et les références. `CASCADE` s’applique aux sélections lors de la suppression d’un utilisateur. `RESTRICT` protège chaque entrée de catalogue utilisée.
- Steve crée `email_verification_tokens` et vérifie la clé primaire sur `user_id`, l’unicité de `token_hash`, le type `BINARY(32)` et la référence à `users.id` avec `ON DELETE CASCADE`. Un réimport complet et les tests de comportement des contraintes restent à effectuer.
- Les quatre tables sont enregistrées par Steve dans `backend/sql/schema.sql` aux commits `cb51863` et `1776bd7`. L’IA a proposé les blocs, relu le schéma versionné et consigné les résultats phpMyAdmin transmis par Steve.
- Prochain incrément : créer le compte MySQL local `bino_app`, définir ses privilèges, puis tester une connexion PDO avec la configuration privée. L’exécution de la commande de création du compte et les privilèges restent à confirmer.
