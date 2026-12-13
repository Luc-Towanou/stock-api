# Stock API

API REST de gestion de stock multi-magasins (magasins, vendeurs, articles, stocks, historique des opérations), construite avec **Laravel 13**, **PHP 8.4+** et **SQLite**. Authentification par token (Laravel Sanctum).

## Prérequis

- PHP >= 8.4 avec les extensions `pdo_sqlite` et `sqlite3` (vérifier : `php -m | grep -i sqlite`)
- Composer 2
- Aucun service externe : tout tourne en local avec SQLite

## Installation

```bash
git clone <url-du-depot> stock-api
cd stock-api
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
```

Le seeding crée 3 magasins, 4 articles, 6 vendeurs et des stocks de démonstration (créés via l'action d'approvisionnement, donc avec leur historique).

## Lancement

```bash
php artisan serve
```

L'API est disponible sur `http://localhost:8000/api`.

## Tests

```bash
php artisan test
```

Les tests couvrent les cas nominaux et surtout les **refus** : vente supérieure au stock, vendeur d'un autre magasin, vendeur inactif, transfert impossible (aucun des deux stocks ne change), transfert vers le même magasin, requêtes non authentifiées.

## Authentification

Toutes les routes sauf `POST /api/login` exigent un header `Authorization: Bearer <token>`.

```bash
curl -X POST localhost:8000/api/login -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"email":"alice.johnson@example.com","password":"password"}'
```

Comptes de démonstration (mot de passe `password`, **démo uniquement**) :

| Vendeur | Email | Magasin | Actif |
|---|---|---|---|
| Alice Johnson | alice.johnson@example.com | NYC-01 | oui |
| Bob Smith | bob.smith@example.com | NYC-01 | oui |
| Carla Gomez | carla.gomez@example.com | LAX-01 | oui |
| David Lee | david.lee@example.com | LAX-01 | non (connexion refusée) |
| Emma Brown | emma.brown@example.com | CHI-01 | oui |
| Frank Miller | frank.miller@example.com | CHI-01 | oui |

Pour les ventes et transferts, le vendeur est **toujours le vendeur authentifié** : il n'est pas envoyé dans le corps de la requête.

## Collection des scénarios

Fichier : `docs/stock-api.postman_collection.json` (importable dans Postman, Insomnia ou Bruno).

1. Démarrer sur une base fraîche : `php artisan migrate:fresh --seed`, puis `php artisan serve`.
2. Importer la collection et lancer le **Runner** sur la collection entière, dans l'ordre des dossiers.

Les identifiants créés (magasin, article, vendeur) et les tokens sont capturés automatiquement dans des variables par des scripts de test ; chaque requête vérifie ses statuts et ses codes d'erreur. Les codes des entités créées contiennent un suffixe horodaté : la collection peut être rejouée sans repasser par un `migrate:fresh`.

Dossiers : 0 connexion, 1 création magasin/article/vendeur, 2 approvisionnement, 3 consultation du stock, 4 vente, 5 vente supérieure au stock (refusée), 6 vendeur d'un autre magasin (refusée), 7 transfert, 8 transfert impossible (refusé, stocks inchangés), 9 historique, plus un dossier bonus (seuil d'alerte, accès sans token).

## Endpoints

Préfixe `/api`. Les listes sont paginées (`?page=`, `?per_page=`, maximum 100).

| Méthode | Route | Rôle |
|---|---|---|
| POST | `/login` | Obtenir un token (public) |
| POST | `/logout` | Révoquer le token courant |
| GET, POST | `/stores` | Lister / créer des magasins |
| GET, POST | `/articles` | Lister (`?search=`) / créer des articles |
| GET, POST | `/sellers` | Lister (`?store_id=`, `?is_active=`) / créer des vendeurs |
| GET | `/stores/{store}/stocks` | Stock d'un magasin (`?article_id=`, `?low_stock=1`) |
| POST | `/stores/{store}/supplies` | Approvisionnement |
| POST | `/stores/{store}/sales` | Vente par le vendeur authentifié |
| POST | `/transfers` | Transfert entre deux magasins |
| GET | `/stores/{store}/articles/{article}/movements` | Historique (`?type=in|out`) |
| PATCH | `/stores/{store}/articles/{article}/threshold` | Définir le seuil d'alerte |
| GET | `/low-stock` | Stocks strictement sous leur seuil (`?store_id=`) |

Les prix sont des **entiers en centimes de dollar US** (`1999` = 19,99 $).

Format d'erreur métier (HTTP 422) :

```json
{ "message": "Insufficient stock: requested 100, available 15.", "code": "insufficient_stock", "context": { "store_id": 1, "article_id": 1, "requested": 100, "available": 15 } }
```

Codes : `insufficient_stock`, `seller_not_in_store`, `seller_inactive`, `same_store_transfer`. La validation des entrées renvoie le format standard de Laravel (422 avec `errors`). Sans token : 401.

## Mes choix

- **Couches séparées** : route, FormRequest (validation), contrôleur fin, Action (un cas d'usage : `SupplyStock`, `SellArticle`, `TransferStock`), `StockLedger`, Eloquent, API Resource. Chaque couche a une seule responsabilité ; les contrôleurs ne contiennent aucune règle métier.
- **Pas de couche Repository** : Eloquent est déjà l'abstraction d'accès aux données, un repository par-dessus n'aurait ajouté que des fichiers.
- **`StockLedger` est le seul point de modification des quantités.** Une sortie est un `UPDATE ... WHERE quantity >= N` unique : la vérification et l'écriture sont atomiques, sans lecture-puis-écriture. Si 0 ligne est modifiée, l'opération est refusée. Cela évite un stock négatif sous opérations simultanées.
- **Une transaction par Action** (avec 3 tentatives en cas de verrou) : si une étape échoue, tout est annulé, y compris l'opération déjà insérée. Un transfert est **1 opération + 2 mouvements** (sortie, entrée) liés par le même `operation_id`.
- **SQLite configuré pour l'écriture concurrente** : clés étrangères actives, mode WAL, `busy_timeout`, transactions en mode `IMMEDIATE`.
- **Refus métier = exceptions typées** avec un code stable lisible par une machine et un contexte, rendues par un handler unique en 422. Les clients se basent sur `code`, jamais sur le message.
- **Historique immuable** : `stock_after` est relu dans la même transaction que l'écriture, donc toujours exact. `restrictOnDelete` empêche de supprimer des données référencées par l'historique.
- **Compléments au schéma** : `timestamps` partout (le « quand » de l'énoncé) ; le seuil d'alerte est la colonne `low_stock_threshold` de `stocks` (un seuil par article et par magasin, nullable = pas d'alerte).
- **Seeders déterministes** (codes, SKU, e-mails fixes) pour que la collection soit rejouable ; les stocks de démonstration passent par `SupplyStock`, jamais par une insertion directe, pour que l'historique reste cohérent.
- **Authentification Sanctum** : le vendeur d'une vente ou d'un transfert vient du token, pas du corps de la requête (pas d'usurpation possible). Un vendeur inactif ne peut ni se connecter ni opérer. Un transfert exige un vendeur du magasin **source**.
- **Strict mode Eloquent** (hors production) : le lazy loading et les attributs inconnus lèvent une exception, ce qui rend les N+1 visibles dès le développement.

## Limites

- **Pas de contrainte `CHECK (quantity >= 0)` en base** : SQLite ignore `unsigned`. La garantie vient de la requête conditionnelle et des tests, pas de la base.
- **Concurrence non testée en parallèle réel** : PHPUnit est mono-processus. Le comportement sous charge repose sur le raisonnement (requête atomique, transaction `IMMEDIATE`) ; avec plus de temps, j'ajouterais un script lançant des requêtes simultanées contre l'API.
- **Ordre de verrouillage des transferts** : sur MySQL ou PostgreSQL, deux transferts croisés A→B et B→A pourraient créer un deadlock (rattrapé par les tentatives). Il faudrait verrouiller toujours par `store_id` croissant. Sans effet sur SQLite.
- **Pas de rôles** : tout vendeur authentifié peut créer magasins, articles et vendeurs, et approvisionner n'importe quel magasin. L'approvisionnement n'enregistre pas le vendeur.
- **Authentification minimale** : pas d'expiration de token, de réinitialisation de mot de passe ni de verrouillage de compte (seul un throttle sur `/login`). Les mots de passe de démonstration sont triviaux.
- **Prix non historisé** : un mouvement ne conserve pas le prix de l'article au moment de la vente.
- **Pas de Docker, pas de documentation OpenAPI**.
- **Tests d'API ciblés sur les refus** ; les listes filtrées et paginées sont couvertes par la collection, pas par des tests automatisés.
