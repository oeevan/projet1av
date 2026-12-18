# Guide pas à pas — Exercice 06 (Authentification et sécurité)

> ✅ **Exercice terminé** : ce guide sert à comprendre les étapes ou à les refaire. Petites différences avec le code final : le back-office des jeux utilise `GamePolicy` (bonus 3) au lieu de la Gate `admin`, et la pivot `game_user` a `cascadeOnDelete()`.

Adapté à **ce projet** (Laravel 13, `GameService`, Form Requests, CRUD catégories/plateformes, `preventLazyLoading`).
Énoncé complet : [exercice-06-authentification-securite.md](exercice-06-authentification-securite.md).

> Testé avant d'écrire ce guide : `laravel/breeze` **v2.4.2** s'installe sur Laravel 13. Il **écrase 8 fichiers** (`routes/web.php`, `layouts/app.blade.php`, `app.css`, `app.js`, `vite.config.js`, `package.json`, `composer.json`/`.lock`) et ajoute `tailwind.config.js` + `postcss.config.js` (Tailwind 3) → d'où l'étape A1.3.

Préfixe des commandes : `./vendor/bin/sail` (noté `sail`). Un commit à chaque point de contrôle.

---

## Étape 0 — Avant tout

```bash
sail up -d
git status            # doit dire "working tree clean" (sinon commit)
sail npm run dev      # 2e terminal, laisser ouvert
```

---

## Partie A

### A1 — Breeze (≈ 12 min)

1. Installer :
   ```bash
   sail composer require laravel/breeze --dev
   sail artisan breeze:install blade
   ```
   Questions posées : **Dark mode → No** · **Testing framework → PHPUnit** (⚠️ pas Pest : tes tests sont en PHPUnit).
2. `git status --short` → les `M` = tes fichiers écrasés, les `??` = fichiers Breeze à garder.
3. Récupérer tes fichiers :
   ```bash
   git restore .
   rm tailwind.config.js postcss.config.js
   sail npm install
   ```
   Puis relancer `sail npm run dev`. (`git restore .` retire aussi Breeze de `composer.json` : ce n'est pas grave, le paquet ne sert qu'à l'installation. Pour le garder listé, facultatif : `sail composer require laravel/breeze --dev`.)
4. 📄 `routes/web.php` :
   - supprimer `Route::get('/login', …)->name('login');`
   - ajouter tout en bas : `require __DIR__.'/auth.php';`
5. Nettoyer ce que tu n'utilises pas (sinon tests en échec) :
   ```bash
   rm tests/Feature/ProfileTest.php app/Http/Controllers/ProfileController.php app/Http/Requests/ProfileUpdateRequest.php resources/views/dashboard.blade.php
   rm -r resources/views/profile
   ```
6. Remplacer `dashboard` par `home` dans les redirections de Breeze :
   ```bash
   grep -rln "dashboard" app/Http/Controllers/Auth tests/Feature/Auth | xargs sed -i '' "s/route('dashboard'/route('home'/g"
   ```
   (sous Linux/WSL : `sed -i` sans `''`)

✅ `sail artisan route:list --path=login` → `GET login` + `POST login`. Accueil et fiche OK.

### A2 — La connexion (≈ 14 min)

1. 📄 `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
   - `create()` : `return view('login');`
   - `store()` : `return redirect()->intended(route('home', absolute: false));` (déjà fait par le `sed` de A1.6)
2. 📄 `resources/views/login.blade.php` — retirer le commentaire « GET uniquement », puis le formulaire devient :
   ```blade
   <form class="wish-login__form" method="POST" action="{{ route('login') }}">
     @csrf
     <label class="form-control" for="email">
       <span class="label-text">Email</span>
       <input id="email" type="email" name="email" value="{{ old('email') }}" class="input input-bordered" />
       @error('email') <p class="label text-error">{{ $message }}</p> @enderror
     </label>

     <label class="form-control" for="password">
       <span class="label-text">Mot de passe</span>
       <input id="password" type="password" name="password" class="input input-bordered" />
     </label>

     <label class="label">
       <input type="checkbox" name="remember" value="1" class="checkbox" />
       Se souvenir de moi
     </label>

     <button class="btn btn-primary" type="submit">Se connecter</button>
   </form>
   ```
   ⚠️ Pas de `old()` sur le mot de passe. Retirer `novalidate` n'est pas obligatoire.
3. Compte de test (Tinker) :
   ```php
   App\Models\User::create(['name' => 'Alice', 'email' => 'alice@wishflix.com', 'password' => 'secret123'])
   ```
4. 📄 `resources/views/partials/nav.blade.php` — remplacer **tout** le `<div class="navbar-end …">` par :
   ```blade
   <div class="navbar-end wishflix-shell__user">
     <a href="{{ route('games.create') }}" class="btn btn-sm btn-primary btn-outline">Nouveau jeu</a>

     @guest
       <span class="wishflix-shell__user-label">Invité</span>
       <a class="btn btn-primary btn-sm" href="{{ route('login') }}">Se connecter</a>
     @endguest

     @auth
       <span class="wishflix-shell__user-label">{{ Auth::user()->name }}</span>
       <form method="POST" action="{{ route('logout') }}">
         @csrf
         <button type="submit" class="btn btn-ghost btn-sm">Déconnexion</button>
       </form>
     @endauth
   </div>
   ```

✅ Mauvais mot de passe → erreur sous l'email, email conservé · `alice@wishflix.com` / `secret123` → « Alice » + « Déconnexion » · Déconnexion → « Invité ».

### A3 — Mot de passe haché (≈ 7 min)

1. Tinker :
   ```php
   App\Models\User::first()->password
   Illuminate\Support\Facades\Hash::check('secret123', App\Models\User::first()->password)
   ```
2. `sail artisan make:seeder UserSeeder` → 📄 `database/seeders/UserSeeder.php` :
   ```php
   use App\Models\User;
   // dans run()
   User::factory()->create([
       'name' => 'Joueur démo',
       'email' => 'demo@wishflix.com',
       'password' => 'demo1234',
   ]);
   ```
3. 📄 `database/seeders/DatabaseSeeder.php` : **supprimer** le bloc `User::factory()->create(['name' => 'Test User', …])` et mettre `UserSeeder::class` **en tête** de `$this->call([...])`.
4. `sail artisan migrate:fresh --seed`

✅ `demo@wishflix.com` / `demo1234` connecte · le mot de passe en base commence par `$2y$12$`.

**Commit** : `feat: connexion avec Breeze et compte démo`

### A4 — Middleware `auth` (≈ 7 min)

📄 `routes/web.php` — mettre la ligne `Route::resource('games', …)` dans un groupe :
```php
Route::middleware('auth')->group(function () {
    Route::resource('games', GameController::class)->except(['index', 'show']);
});
```
`home` et `games.show` restent **dehors**.

✅ Navigation privée : `/games/create` → `/login` ; après connexion → retour direct sur `/games/create`.

### A5 — Autorisation admin (≈ 15 min)

1. Migration :
   ```bash
   sail artisan make:migration add_is_admin_to_users_table --table=users
   ```
   `up()` : `$table->boolean('is_admin')->default(false);` — `down()` : `$table->dropColumn('is_admin');`
2. 📄 `app/Models/User.php` : dans `casts()` ajouter `'is_admin' => 'boolean',` — ⚠️ **ne pas** l'ajouter dans `#[Fillable([...])]`.
3. 📄 `UserSeeder` : 2e compte
   ```php
   User::factory()->create([
       'name' => 'Admin',
       'email' => 'admin@wishflix.com',
       'password' => 'admin1234',
       'is_admin' => true,
   ]);
   ```
   (la factory ignore `$fillable`, donc `is_admin` passe) → `sail artisan migrate:fresh --seed`
4. 📄 `app/Providers/AppServiceProvider.php` — dans `boot()`, sous `preventLazyLoading` :
   ```php
   Gate::define('admin', fn (User $user) => $user->is_admin);
   ```
   Imports : `use App\Models\User;` `use Illuminate\Support\Facades\Gate;`
5. 📄 `routes/web.php` : `Route::middleware(['auth', 'can:admin'])->group(...)`
6. Masquer avec `@can('admin') … @endcan` :
   - 📄 `partials/nav.blade.php` : le bouton « Nouveau jeu » (et, bonus 2, les liens Catégories / Plateformes)
   - 📄 `game-detail.blade.php` : la `<div class="flex gap-2 my-4">` (Modifier + Supprimer)
7. 📄 `app/Http/Requests/StoreGameRequest.php` → `authorize()` :
   ```php
   return $this->user()->can('admin');
   ```
   (`UpdateGameRequest` hérite de `StoreGameRequest` : rien à faire dedans.)
8. ⚠️ **Tes tests vont casser** (ils postent sans être connectés). Dans `GameFormTest`, `GameBonusTest` (et `CategoryCrudTest`/`PlatformCrudTest` si bonus 2), ajouter :
   ```php
   protected function setUp(): void
   {
       parent::setUp();
       $this->actingAs(User::factory()->create(['is_admin' => true]));
   }
   ```
   + `use App\Models\User;`. Puis `sail artisan test`.

✅ `demo` → `/games/create` = **403**, aucun bouton admin · `admin` → tout marche · déconnecté → `/login`.

**Commit** : `feat: back-office réservé aux administrateurs`

### A6 — Wishlist de l'utilisateur (≈ 15 min)

1. `sail artisan make:migration create_game_user_table` → `up()` :
   ```php
   Schema::create('game_user', function (Blueprint $table) {
       $table->foreignId('game_id')->constrained();
       $table->foreignId('user_id')->constrained();
       $table->primary(['game_id', 'user_id']);
   });
   ```
   puis `sail artisan migrate`
2. 📄 `User.php` :
   ```php
   use Illuminate\Database\Eloquent\Relations\BelongsToMany;

   public function wishlist(): BelongsToMany
   {
       return $this->belongsToMany(Game::class);
   }
   ```
3. `sail artisan make:controller WishlistController` :
   ```php
   use App\Models\Game;
   use Illuminate\Http\Request;

   public function store(Request $request, Game $game)
   {
       $request->user()->wishlist()->syncWithoutDetaching([$game->id]);

       return back()->with('success', 'Jeu ajouté à votre wishlist !');
   }
   ```
4. 📄 `routes/web.php` (+ `use App\Http\Controllers\WishlistController;`) :
   ```php
   Route::middleware('auth')->group(function () {
       Route::post('/wishlist/{game}', [WishlistController::class, 'store'])->name('wishlist.store');
   });
   ```
   ⚠️ `{game}` est résolu par **id** (pas par slug) : `route('wishlist.store', $game)` génère `/wishlist/1`.
5. 📄 `game-detail.blade.php`, dans `wish-detail__actions`, remplacer `<button class="btn btn-secondary">Ajouter a la wishlist</button>` par :
   ```blade
   @auth
     @if (Auth::user()->wishlist->contains($game))
       <span class="badge badge-success">Dans votre wishlist</span>
     @else
       <form method="POST" action="{{ route('wishlist.store', $game) }}">
         @csrf
         <button type="submit" class="btn btn-secondary">Ajouter à ma wishlist</button>
       </form>
     @endif
   @endauth
   ```

✅ Ajout → message + badge · double envoi → pas de 500 · Tinker : `User::where('email','demo@wishflix.com')->first()->wishlist`.

**Commit** : `feat: ajout d'un jeu à sa wishlist`

### A7 — XSS (≈ 7 min)

1. Connecté admin, créer un jeu titré `<script>alert('XSS')</script>` → fiche : texte affiché, pas d'alerte.
2. 📄 `game-detail.blade.php` : `{{ $game->title }}` du `<h1>` → `{!! $game->title !!}` → alerte. **Remettre `{{ }}`**.
3. VS Code `Cmd+Shift+F` : `{!!` dans `resources/views` → aucun résultat attendu.
4. Supprimer le jeu piégé.

### A8 — Injection SQL (≈ 6 min)

1. 📄 `routes/web.php` : imports `use Illuminate\Http\Request;` `use Illuminate\Support\Facades\DB;` + à la fin :
   ```php
   Route::get('/debug/recherche', function (Request $request) {
       $q = $request->query('q', '');

       return DB::select("SELECT id, title, rating FROM games WHERE title LIKE '%$q%'");
   });
   ```
2. Ouvrir :
   - `http://localhost/debug/recherche?q=Witcher`
   - `http://localhost/debug/recherche?q=' OR 1=1 -- x` → tous les jeux
   - `http://localhost/debug/recherche?q=zzz' UNION SELECT id, email, password FROM users -- x` → emails + empreintes
3. Corriger : `return DB::select('SELECT id, title, rating FROM games WHERE title LIKE ?', ["%{$q}%"]);` → l'URL 3 renvoie `[]`.
4. **Supprimer** la route et les 2 imports → `/debug/recherche` = 404.

**Commit** : `chore: audit XSS et injection SQL`

---

## Partie B

### US1 — Page `/wishlist` dynamique

1. 📄 `routes/web.php` : supprimer la route closure `GET /wishlist`, et dans le groupe `auth` :
   ```php
   Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
   Route::delete('/wishlist/{game}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
   ```
2. 📄 `WishlistController` :
   ```php
   public function index(Request $request)
   {
       return view('wishlist', [
           'games' => $request->user()->wishlist()->with(['category', 'platforms'])->get(),
       ]);
   }

   public function destroy(Request $request, Game $game)
   {
       $request->user()->wishlist()->detach($game->id);

       return back()->with('success', 'Jeu retiré de votre wishlist.');
   }
   ```
3. 📄 `partials/game-card.blade.php` : remplacer `<button class="btn btn-sm btn-outline">Wishlist</button>` par
   ```blade
   @if ($inWishlist ?? false)
     <form method="POST" action="{{ route('wishlist.destroy', $game) }}">
       @csrf
       @method('DELETE')
       <button type="submit" class="btn btn-sm btn-secondary">Retirer</button>
     </form>
   @else
     <button class="btn btn-sm btn-outline">Wishlist</button>  {{-- branché en US2 --}}
   @endif
   ```
4. 📄 `wishlist.blade.php` : garder `@extends`, titre et `@vite('…wishlist.css')`, remplacer les 3 `<article>` statiques de `wish-wishlist__grid` par :
   ```blade
   @forelse ($games as $game)
     @include('partials.game-card', ['game' => $game, 'inWishlist' => true])
   @empty
     <div role="alert" class="alert alert-info">
       <span>Votre wishlist est vide.</span>
       <a href="{{ route('home') }}" class="btn btn-sm btn-primary">Parcourir le catalogue</a>
     </div>
   @endforelse
   ```
5. 📄 `nav.blade.php` : le badge `3` devient
   ```blade
   @auth <span class="badge badge-secondary badge-sm">{{ Auth::user()->wishlist()->count() }}</span> @endauth
   ```

✅ Invité → `/login` · Debugbar : le nombre de requêtes ne grandit pas avec la wishlist · Retirer → message.

### US2 — Wishlist visible sur l'accueil

1. 📄 `GameController::index()` : ajouter à la vue
   ```php
   'wishlistIds' => $request->user()?->wishlist()->pluck('games.id')->all() ?? [],
   ```
2. 📄 `partials/game-card.blade.php`, branche `@else` de l'étape US1.3 :
   ```blade
   @auth
     @if (in_array($game->id, $wishlistIds ?? []))
       <span class="badge badge-success badge-sm">Dans ma wishlist</span>
     @else
       <form method="POST" action="{{ route('wishlist.store', $game) }}">
         @csrf
         <button type="submit" class="btn btn-sm btn-outline">Ajouter</button>
       </form>
     @endif
   @endauth
   ```
   (`$wishlistIds` est visible dans le partial car `@include` partage les variables de la vue.)

✅ Connecté : badge ou bouton sur chaque carte · invité : rien · Debugbar : **une** requête pour les ids.

**Commit** : `feat: wishlist de l'utilisateur (page et catalogue)`

---

## Partie C — Sous le capot (dans `REPONSES.md`, section « Séance 6 — Sous le capot »)

| Q | Fichier → méthode | À noter |
|---|---|---|
| C1 | `Illuminate/Auth/Middleware/Authenticate.php` → `handle`, `authenticate`, `unauthenticated` ; `Foundation/Exceptions/Handler.php` → `unauthenticated` | exception `AuthenticationException` → `redirect()->guest(route('login'))` (d'où le nom `login`) ; JSON → 401 |
| C2 | `Illuminate/Auth/SessionGuard.php` → `attempt`, `hasValidCredentials` ; `Auth/EloquentUserProvider.php` → `retrieveByCredentials`, `validateCredentials` | ordre : chercher l'user (sans le mot de passe) puis `$this->hasher->check()` ; succès → `login()` (session régénérée) |
| C3 | `Illuminate/Database/Connection.php` → `select`, `bindValues` | `prepare($query)` envoie le SQL avec `?`, puis `bindValues` → `PDOStatement::bindValue()` puis `execute()` ; classe **PDO** ; la valeur n'est jamais du SQL |

Méthode : `Cmd+P` pour ouvrir le fichier, `Cmd+Shift+O` pour la méthode, noter le chemin.

---

## Bonus (facultatif)

1. **Inscription** : `RegisteredUserController::create()` → `view('register')` (copie de `login.blade.php` avec `name`, `email`, `password`, `password_confirmation`) ; `store()` → `route('home')` ; lien « Créer un compte » sous le formulaire de connexion. `is_admin` hors `$fillable` → jamais admin.
2. **Tout le back-office** : `Route::resource('categories'…)` et `('platforms'…)` dans le groupe `['auth', 'can:admin']`, liens nav sous `@can('admin')`, `authorize()` des 4 Form Requests → `$this->user()->can('admin')`.
3. **`GamePolicy`** : `sail artisan make:policy GamePolicy --model=Game` → `create`, `update`, `delete` renvoient `$user->is_admin` ; vues `@can('update', $game)`.
4. **Page 403** : `resources/views/errors/403.blade.php` copié de `404.blade.php` (texte « Accès refusé »).

---

## Fin

```bash
sail artisan test
git push
```
Puis cocher la ligne Séance 6 du README.
