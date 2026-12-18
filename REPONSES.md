# REPONSES WishFlix

# Exercice 01

Réponses données juste après l'installation, le projet a évolué depuis.

## Palier 1

**1.**
> Ouvrez `routes/web.php`. Quelle URL est définie ? Que retourne-t-elle ? Quel fichier (chemin complet) contient cette vue ?

- URL : `/`, la racine du site (http://localhost/)
- Elle retourne la vue welcome
- Fichier : `resources/views/welcome.blade.php`
- Méthode : lecture de `routes/web.php`

**2.**
> Ouvrez `.env`. Notez les valeurs de `APP_ENV`, `DB_CONNECTION` et `SESSION_DRIVER`.

- APP_ENV : local
- DB_CONNECTION : mariadb
- SESSION_DRIVER : database
- Méthode : lecture du fichier `.env`

**3.**
> Ouvrez `compose.yaml`. Listez les services définis. Lequel sert la page `http://localhost` ? Sur quel port de votre machine la base de données est-elle exposée ?

- Services : laravel.test et mariadb
- La page est servie par laravel.test
- Port de la base : 3306
- Méthode : lecture de `compose.yaml`

**4.**
> Combien de fichiers y a-t-il dans `database/migrations/` ? Quelles tables créent-ils ? Vérifiez avec `migrate:status`.

- 3 fichiers
- 8 tables : users, password_reset_tokens, sessions, cache, cache_locks, jobs, job_batches, failed_jobs
- `migrate:status` affiche les 3 migrations en Ran
- Méthode : liste du dossier, recherche de `Schema::create` puis `migrate:status`

## Palier 2

**5.**
> Dans `public/index.php`, quel est le premier fichier chargé par `require` ? À quel dossier appartient-il et qui a généré ce dossier ?

- `vendor/autoload.php`
- Il est dans `vendor/`, généré par Composer
- Méthode : lecture de `public/index.php`. Le require du mode maintenance est dans un if donc il n'est pas toujours exécuté

**6.**
> Ouvrez `bootstrap/app.php`. Quels fichiers de routes y sont déclarés ? Quelle URL de santé est configurée ?

- Fichiers de routes : `routes/web.php` et `routes/console.php`
- URL de santé : `/up`
- Méthode : lecture de `bootstrap/app.php`

**7.**
> Exécutez `route:list`. Combien de routes existent ? Retrouvez-vous l'URL de la question 6 ?

- 4 routes
- Oui, `/up` est dans la liste
- Méthode : `sail artisan route:list`

**8.**
> Dans `config/app.php`, trouvez la ligne qui définit `'name'`. Quelle fonction lit la valeur ? Que se passe-t-il si `APP_NAME` est absent du `.env` ?

- La ligne est `'name' => env('APP_NAME', 'Laravel'),`
- La fonction est `env()`
- Sans `APP_NAME`, Laravel prend le deuxième argument, donc Laravel
- Méthode : lecture de `config/app.php`

## Synthèse : trajet de `GET /`

```mermaid
flowchart TD
    A[Navigateur : GET /] --> B[compose.yaml : conteneur laravel.test]
    B --> C[public/index.php]
    C --> D[vendor/autoload.php]
    C --> E[bootstrap/app.php]
    E --> F[routes/web.php]
    F --> G[view welcome]
    G --> H[resources/views/welcome.blade.php]
    H --> I[Réponse HTML]
    J[.env] -.-> E
```

1. Le navigateur envoie `GET /` sur le port 80
2. `compose.yaml` relie ce port au conteneur `laravel.test`
3. `public/index.php` reçoit toutes les requêtes
4. `vendor/autoload.php` permet de charger les classes
5. `bootstrap/app.php` crée l'application et déclare les routes
6. `.env` donne la configuration, lue avec `env()` dans `config/`
7. `routes/web.php` trouve la route `/`
8. `welcome.blade.php` est transformée en HTML et renvoyée au navigateur

## Palier 3

**9.**
> `app/Models/` contient un seul modèle. Lequel ? À quelle table correspond-il ? Comment Laravel fait-il le lien ?

- Le modèle User
- La table `users`
- Par convention, la table porte le nom de la classe en minuscules et au pluriel
- Méthode : lecture de `User.php` puis `(new App\Models\User)->getTable()` dans tinker

**10.**
> `app/Http/Controllers/` contient un fichier. Est-il utilisé par la route `/` ? Si non, comment la route répond-elle ?

- Le fichier `Controller.php` n'est pas utilisé
- La route utilise une closure qui retourne `view('welcome')`
- Méthode : lecture de `Controller.php` et `routes/web.php`

**11.**
> Pourquoi `.env` est dans `.gitignore` et pas `.env.example` ? Pourquoi `vendor/` ? Quelle commande lancer après un clone ?

- `.env` contient des secrets comme la clé et le mot de passe de la base
- `.env.example` est un modèle sans secret
- `vendor/` est lourd et se reconstruit avec `composer.json`
- Il faut lancer `composer install`
- Méthode : lecture de `.gitignore`

**12.**
> Le dossier `public/` est le seul exposé au serveur web. Quel problème de sécurité cela évite ?

- On ne peut pas ouvrir `.env` ou le code source depuis le navigateur, donc on ne peut pas voler les mots de passe
- Méthode : réflexion avec l'indice et lecture du dossier `public/`

## Bonus

**1.**
> Dans `artisan list`, repérez une commande qui vide un cache et une qui indique l'état des migrations.

- `cache:clear`
- `migrate:status`
- Méthode : `sail artisan list`

**2.**
> Avec `make:controller --help`, quelles options génèrent d'autres fichiers ? Testez-en une puis nettoyez.

- Options : `--requests`, `--test`, `--pest`, `--phpunit`
- Testé : `make:controller UserController --model=User --requests`
- Fichiers créés : `UserController.php`, `StoreUserRequest.php`, `UpdateUserRequest.php`
- Je les ai supprimés ensuite

**3.**
> Dans tinker, affichez la valeur `APP_NAME` sans ouvrir le `.env`.

- `config('app.name')` affiche Laravel

---

# Séance 2 : Sous le capot

Le projet est en Laravel 13, les fichiers sont dans `vendor/laravel/framework/src/Illuminate/`.

## C1 : ce que devient `{{ ... }}`

**1.**
> Retrouvez la vue compilée de `home.blade.php`. Qu'est devenue la ligne `{{ $game['title'] }}` ?

- `<?php echo e($game['title']); ?>`
- Chemin : `storage/framework/views/`

**2.**
> Ce fichier est-il du Blade ou du PHP ? Qu'est devenu le `@forelse` ?

- C'est du PHP
- Le `@forelse` est devenu un `foreach` avec un `if` pour le cas vide
- Chemin : le même fichier compilé

**3.**
> Quelle fonction native de PHP termine le `return` de `e()` ?

- `htmlspecialchars`
- Chemin : `Support/helpers.php` -> `e`

**4.**
> Testez `{{ }}` et `{!! !!}` avec un titre `<script>alert('XSS')</script>`. Que voyez-vous ?

- Avec `{{ }}` le script s'affiche en texte
- Avec `{!! !!}` l'alerte s'exécute, c'est une faille XSS
- `{{ }}` échappe le HTML et pas `{!! !!}`
- Chemin : `View/Compilers/Concerns/CompilesEchos.php` -> `compileRegularEchos` et `compileRawEchos`

**5.**
> Lancez `view:clear` puis rechargez la page. Quand Laravel compile-t-il les vues ?

- Après `view:clear` le dossier est vide, après le rechargement il y a 3 fichiers
- Laravel compile une vue au premier affichage ou quand elle a changé
- Chemin : `storage/framework/views/`

## C2 : qui répond à `->whereNumber('id')`

**6.**
> Quel mot-clé montre que le fichier n'est pas une classe ? Quelle regex est associée à `whereNumber` ?

- `trait`
- `[0-9]+`
- Chemin : `Routing/CreatesRegularExpressionRouteConstraints.php` -> `whereNumber`

**7.**
> Quelle méthode appelle `assignExpressionToParameters` et à quoi associe-t-elle `id` ?

- Elle appelle `where()` et associe `id` à `[0-9]+`
- Chemin : même fichier -> `assignExpressionToParameters`

**8.**
> Sur quelle ligne `use` apparaît le trait et dans quelle classe ?

- Ligne 37, dans la classe `Route`
- `use Conditionable, CreatesRegularExpressionRouteConstraints, FiltersControllerMiddleware, Macroable, ResolvesRouteDependencies;`
- Chemin : `Routing/Route.php`

**9.**
> Dans quelle propriété `where` range la contrainte ?

- `$this->wheres`
- Chemin : `Routing/Route.php` -> `where`

**10.**
> Quelles regex pour `whereAlpha` et `whereAlphaNumeric` ? Donnez un exemple. Que remarquez-vous pour `whereUuid` et `whereIn` ?

- `whereAlpha` : `[a-zA-Z]+`, exemple `/game/zelda`
- `whereAlphaNumeric` : `[a-zA-Z0-9]+`, exemple `/game/zelda2`
- `whereUuid` et `whereIn` fonctionnent pareil avec une autre regex
- Chemin : le trait

**11.**
> Remplacez `whereNumber('id')` par `where('id', '[0-9]+')`. Que concluez-vous ?

- Le résultat est le même, `/game/1` marche et `/game/abc` fait une 404
- `whereNumber` est un raccourci de `where`
- Chemin : `routes/web.php`

## C3 : de `abort(404)` à la page 404

**12.**
> Quel appel fait `abort` et sur quel objet ?

- `app()->abort()`, sur l'objet Application
- Chemin : `Foundation/helpers.php` -> `abort`

**13.**
> Que lance `Application::abort` pour un 404 et pour un autre code ?

- Pour 404 une `NotFoundHttpException`
- Sinon une `HttpException`
- Chemin : `Foundation/Application.php` -> `abort`

**14.**
> Quelles sont les deux actions avant la réponse ? Quel nom de vue est construit pour un 404 ?

- Enregistrer les dossiers d'erreurs avec `registerErrorViewPaths` puis chercher la vue avec `getHttpExceptionView`
- La vue est `errors::404`
- Chemin : `Foundation/Exceptions/Handler.php` -> `renderHttpException`

**15.**
> Si la vue n'existe pas, quel nom de secours est essayé ? Et s'il n'existe pas non plus ?

- `errors::4xx`
- Sinon Laravel affiche sa page par défaut
- Chemin : `Handler.php` -> `getHttpExceptionView`

**16.**
> Quels dossiers pour `errors::` et dans quel ordre ? Pourquoi notre page 404 gagne-t-elle ?

- D'abord `resources/views/errors` puis les vues du framework
- Notre page gagne car notre dossier est cherché en premier
- Chemin : `Foundation/Exceptions/RegisterErrorViewPaths.php` -> `__invoke`

**17.**
> Quelle méthode lance la même exception pour une URL sans route ?

- `handleMatchedRoute`
- Chemin : `Routing/AbstractRouteCollection.php`

**18.**
> Remplacez `abort(404)` par `abort(403)`. Quelle page s'affiche et pourquoi ?

- La page 403 de Laravel, car on n'avait pas de `403.blade.php` à ce moment là
- Depuis la séance 6 c'est notre page 403 qui s'affiche
- Chemin : `RegisterErrorViewPaths.php`

**19.**
> Racontez en 3 à 5 phrases la chaîne entre `abort(404)` et votre page 404.

`abort(404)` appelle `Application::abort` qui lance une `NotFoundHttpException`. Une URL sans route lance la même exception dans `AbstractRouteCollection::handleMatchedRoute`. Le `Handler` la récupère et `renderHttpException` enregistre les dossiers d'erreurs. `getHttpExceptionView` cherche `errors::404`. Notre dossier passe en premier donc c'est notre `404.blade.php` qui s'affiche.

## Bonus

- Le filtre par catégorie est fait en séance 4 directement sur la base
- Tous les liens internes utilisent `route()`
- Tailwind et DaisyUI passent par Vite, les CDN sont supprimés
- Le lien actif de la navbar utilise `request()->routeIs()`

---

# Séance 3 : Sous le capot

## C1 : comment `Game` devine sa table

**1.**
> Recopiez le `return` de `getTable`. Que veut dire `$this->table ?? ...` ?

- `return $this->table ?? Str::snake(Str::pluralStudly(class_basename($this)));`
- Si le modèle a un `$table` on le prend, sinon le nom est calculé. `Game` n'en a pas
- Chemin : `Database/Eloquent/Model.php` -> `getTable`

**2.**
> Que renvoie chaque étape du calcul ?

- `class_basename` donne `Game`
- `pluralStudly` donne `Games`
- `snake` donne `games`
- Résultat : `games`
- Chemin : tinker

**3.**
> Quel nom de table pour un modèle `GameReview` ?

- `game_reviews`, vérifié dans tinker

**4.**
> Comment forcer un autre nom de table ?

- `protected $table = 'mes_jeux';`
- Chemin : `Model.php` -> `getTable`

## C2 : comment `belongsToMany` devine la pivot

**5.**
> Que fait Laravel sans nom de table ?

- Il appelle `joiningTable()`
- Chemin : `Database/Eloquent/Concerns/HasRelationships.php` -> `belongsToMany`

**6.**
> Quels sont les deux segments quand l'appel vient de `Game::platforms()` ?

- `platform` et `game`
- Chemin : `HasRelationships.php` -> `joiningTable`

**7.**
> Que font `sort` et `strtolower(implode(...))` ?

- `sort` met les segments dans l'ordre alphabétique
- La deuxième ligne les colle avec `_` en minuscules, ça donne `game_platform`

**8.**
> Depuis `Platform::games()`, quels segments avant et après le tri ? Pourquoi le tri est indispensable ?

- Avant : `game`, `platform`
- Après : `game`, `platform`
- Sans le tri les deux côtés pourraient chercher deux tables différentes

**9.**
> Que renvoie `joiningTable(Platform::class)` ?

- `game_platform`
- Chemin : tinker

**10.**
> Quel nom de pivot pour la wishlist entre `User` et `Game` ?

- `game_user`

## C3 : `$game->title` et `$game->category`

**11.**
> Pourquoi pas besoin de `public $title` ? Vers quelle méthode `__get` redirige ?

- PHP appelle `__get` quand la propriété n'existe pas
- `__get` appelle `getAttribute`
- Chemin : `Model.php` -> `__get`

**12.**
> Quel test sépare colonne et relation ? Quelles méthodes sont appelées ? Où sont les valeurs ?

- Le test est `hasAttribute($key)`
- Colonne : `getAttributeValue`
- Relation : `getRelationValue`
- Les valeurs sont dans `$this->attributes`
- Chemin : `Concerns/HasAttributes.php` -> `getAttribute`

**13.**
> Quel chemin pour `$game->title` puis `$game->category` ?

- `title` est une colonne donc `getAttributeValue`
- `category` est une relation donc `getRelationValue` puis `getRelationshipFromMethod`

**14.**
> Quelle méthode de `Game` est appelée pour `$game->category` ?

- `category()`
- Chemin : `HasAttributes.php` -> `getRelationshipFromMethod`

**15.**
> Quelle exception si la méthode ne renvoie pas une relation ? Recopiez le message.

- `LogicException`
- `App\Models\Game::category must return a relationship instance, but "null" was returned. Was the "return" keyword used?`
- Elle suggère qu'on a oublié le `return`

**16.**
> Que renvoie `relationLoaded` avant et après ? Quelle ligne en est responsable ?

- `false` avant et `true` après, la catégorie est gardée en mémoire
- La ligne est `$this->setRelation($method, $results);`

**17.**
> Combien de requêtes ? Pourquoi la deuxième lecture n'en ajoute pas ?

- 2 requêtes, une pour le jeu et une pour la catégorie
- La deuxième fois la catégorie est déjà dans `$this->relations`

**18.**
> Avec 20 jeux, combien de requêtes sur l'accueil ?

- 21 requêtes, c'est le problème N+1

**19.**
> Racontez en 3 à 5 phrases ce qui se passe entre la lecture de `$game->category` et l'affichage.

La propriété n'existe pas donc PHP appelle `__get` qui appelle `getAttribute`. Comme c'est une relation on passe par `getRelationValue` puis `getRelationshipFromMethod`. Cette méthode appelle `category()` et exécute la requête sur la table `categories`. Le résultat est gardé en mémoire avec `setRelation`. La fois suivante il n'y a pas de nouvelle requête.

## Bonus

- Le nombre de jeux par catégorie utilise `withCount('games')`
- L'URL de la fiche utilise un slug avec `/game/{game:slug}`
- Le statut est un enum `GameStatus`

---

# Séance 4 : N+1

**Avant**
> Notez le nombre de requêtes de l'accueil et le SQL qui se répète.

- 30 requêtes
- La requête répétée 20 fois : `select * from categories where categories.id = ? limit 1`

**Après**
> Notez le nombre de requêtes, le gain et ce que `with('category')` a changé.

- 13 requêtes
- Gain de 17 requêtes
- `with('category')` charge toutes les catégories en une seule requête avec `where id in (...)`
- Méthode : Debugbar, onglet Queries

# Séance 4 : Sous le capot

## C1 : d'où vient `when()`

**1.**
> Donnez la chaîne Builder -> trait -> trait.

- `Database/Eloquent/Builder.php` utilise `BuildsQueries`
- `Database/Concerns/BuildsQueries.php` utilise `Conditionable`
- `when` est dans `Conditionable/Traits/Conditionable.php`

**2.**
> Que renvoie `when` avec une valeur vide ? Pourquoi la chaîne continue ?

- Il renvoie `$this`, la requête ne change pas
- On a toujours un builder donc on peut continuer à chaîner
- Chemin : `Conditionable.php` -> `when`

**3.**
> Quels arguments reçoit la closure ? Et si elle ne renvoie rien ?

- La requête et la valeur testée
- Si elle ne renvoie rien, `?? $this` renvoie la requête
- Chemin : `Conditionable.php` -> `when`

**4.**
> Prédisez le SQL puis vérifiez avec `toSql()`.

- Prédiction : `select * from games where featured = ?`
- Résultat : ``select * from `games` where `featured` = ?``
- Chemin : tinker

## C2 : comment `paginate()` fabrique les pages

**5.**
> À quoi servent `resolveCurrentPage`, `getCountForPagination` et `forPage` ?

- `resolveCurrentPage` lit le numéro de page dans l'URL
- `getCountForPagination` compte le total de résultats
- `forPage` ne prend que les lignes de la page
- Chemin : `Database/Eloquent/Builder.php` -> `paginate`

**6.**
> Combien de requêtes pour `Game::paginate(5)` ? Recopiez le SQL.

- 2 requêtes
- ``select count(*) as `aggregate` from `games` ``
- ``select * from `games` limit 5 offset 0``
- Chemin : tinker avec `DB::getQueryLog()`

**7.**
> Quels `limit` et `offset` pour la page 3 avec 5 par page ?

- `limit 5 offset 10`
- Chemin : `Database/Query/Builder.php` -> `forPage`

**8.**
> Donnez `total`, `currentPage`, `lastPage`, `perPage` et la classe de `$p`.

- total 20, page 1, dernière page 4, 5 par page
- Classe : `Illuminate\Pagination\LengthAwarePaginator`
- Chemin : tinker

**9.**
> Racontez en 3 à 5 phrases ce qui se passe quand le navigateur demande `?page=2`.

Dans le contrôleur `paginate` lit le numéro de page dans l'URL. Une première requête compte tous les jeux et une deuxième récupère ceux de la page avec `limit` et `offset`. On obtient un objet paginé que la vue parcourt comme une collection. `links()` affiche les liens et `withQueryString()` garde les filtres.

## Bonus

- Classement des catégories avec `withAvg('games', 'rating')`
- Jeu à la une au hasard avec `inRandomOrder()`
- `simplePaginate` évite le `count(*)`, utile sur les grosses tables. J'ai gardé `paginate` pour avoir les numéros de page

---

# Séance 5 : Sous le capot

En Laravel 13 le code CSRF est dans `PreventRequestForgery`.

## C1 : qui refuse la requête sans jeton

**1.**
> Quelles conditions laissent passer une requête ? Pourquoi un GET n'est jamais vérifié ? D'où vient le jeton comparé ?

- La requête passe si c'est une lecture (GET, HEAD, OPTIONS), si on est en test, si l'URL est exclue, si elle vient du même site ou si le jeton est bon
- Un GET ne modifie rien donc il n'est pas vérifié
- `_token` est comparé au jeton de la session
- Sinon on a l'erreur 419
- Chemin : `Foundation/Http/Middleware/ValidateCsrfToken.php` -> `PreventRequestForgery.php` -> `handle` et `tokensMatch`

## C2 : comment `_method=PUT` devient un PUT

**2.**
> À quelle condition `_method` est pris en compte ? Que se passe-t-il avec un GET et `_method=DELETE` ?

- Seulement si la vraie méthode est POST et que l'option est activée par Laravel
- Avec un GET il est ignoré, donc rien n'est supprimé
- Chemin : `vendor/symfony/http-foundation/Request.php` -> `getMethod` et `enableHttpMethodParameterOverride`

## C3 : comment `{game}` devient un `Game`

**3.**
> Comment Laravel sait que c'est un modèle ? Quelle méthode charge l'enregistrement ? Quelle exception donne la 404 ?

- Il regarde le type du paramètre dans la méthode du contrôleur
- La méthode est `resolveRouteBinding`
- L'exception est `ModelNotFoundException`, transformée en 404
- Chemin : `Routing/ImplicitRouteBinding.php` -> `resolveForRoute` puis `Model.php` -> `resolveRouteBinding`

## Partie B et bonus

- CRUD des catégories et des plateformes avec `Route::resource` et des Form Requests
- Une catégorie avec des jeux ne peut pas être supprimée
- Un seul jeu à la une à la fois
- La logique des jeux est dans `GameService`
- On peut envoyer une image pour la jaquette

---

# Séance 6 : Sous le capot

## C1 : qui redirige vers `/login`

**1.**
> Quelle exception lance le middleware ? Où devient-elle une redirection ? Pourquoi la route doit s'appeler `login` ? Que reçoit une requête JSON ?

- `AuthenticationException`
- La redirection est faite dans le `Handler`, méthode `unauthenticated`
- Laravel redirige par défaut vers `route('login')`
- Une requête JSON reçoit une erreur 401
- Chemin : `Auth/Middleware/Authenticate.php` -> `handle`, `authenticate`, `unauthenticated` puis `Foundation/Exceptions/Handler.php` -> `unauthenticated`

## C2 : comment `Auth::attempt()` vérifie le mot de passe

**2.**
> Dans quel ordre l'utilisateur est cherché puis le mot de passe vérifié ? Quelle méthode compare ? Que fait `attempt()` si c'est bon ?

- L'utilisateur est d'abord cherché par son email, puis le mot de passe est vérifié
- `hasher->check()` compare la saisie avec l'empreinte
- Si c'est bon `attempt()` connecte l'utilisateur et renvoie `true`
- Chemin : `Auth/SessionGuard.php` -> `attempt`, `hasValidCredentials` puis `Auth/EloquentUserProvider.php` -> `validateCredentials`

## C3 : où la valeur liée quitte le SQL

**3.**
> Quand le SQL et les valeurs sont envoyés ? Quelle classe PHP fait le travail ? Pourquoi une apostrophe ne ferme plus la chaîne ?

- Le SQL avec les `?` est envoyé d'abord avec `prepare`, les valeurs ensuite avec `bindValues`
- C'est la classe PDO
- La valeur est traitée comme une donnée et pas comme du code
- Chemin : `Database/Connection.php` -> `select` et `bindValues`

## Partie B et bonus

- La page wishlist affiche mes jeux et permet de les retirer
- L'accueil montre les jeux déjà dans ma wishlist
- On peut créer un compte, il n'est jamais admin
- Catégories et plateformes sont réservées à l'admin
- Les jeux sont protégés par `GamePolicy`
- Page 403 personnalisée
