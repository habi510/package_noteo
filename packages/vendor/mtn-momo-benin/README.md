# MTN MOMO Bénin – Package Laravel

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)
![Laravel](https://img.shields.io/badge/Laravel-9%20%7C%2010%20%7C%2011-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-purple.svg)

Package Laravel complet et réutilisable permettant d'intégrer le paiement **MTN Mobile Money Bénin** dans n'importe quelle application Laravel.

---

## 📋 Description

Ce package fournit une intégration complète avec l'API MTN Open API pour le Bénin :
- ✅ Initiation de paiements (Request to Pay)
- ✅ Vérification du statut des transactions
- ✅ Gestion des tokens Bearer avec cache automatique
- ✅ Dashboard d'administration complet
- ✅ Liens de paiement partageables
- ✅ Export CSV des transactions
- ✅ Webhook pour les callbacks MTN
- ✅ Commande Artisan pour les transactions PENDING

---

## 🔧 Prérequis

- **PHP** 8.1 ou supérieur
- **Laravel** 9, 10 ou 11
- Compte développeur MTN Open API ([developer.mtn.com](https://developer.mtn.com))
- Credentials API MTN MOMO (api_user, api_key, subscription keys)

---

## 🚀 Installation

### 1. Installer via Composer

```bash
composer require vendor/mtn-momo-benin
```

### 2. Publier les ressources

```bash
# Publier la configuration
php artisan vendor:publish --tag=mtn-momo-config

# Publier les migrations
php artisan vendor:publish --tag=mtn-momo-migrations

# Publier les vues (optionnel, pour personnalisation)
php artisan vendor:publish --tag=mtn-momo-views
```

### 3. Exécuter les migrations

```bash
php artisan migrate
```

### 4. Configurer les variables d'environnement

Ajoutez ces variables dans votre fichier `.env` :

```env
MTN_MOMO_API_USER=your-api-user-uuid
MTN_MOMO_API_KEY=your-api-key
MTN_MOMO_PRIMARY_KEY=your-primary-subscription-key
MTN_MOMO_SECONDARY_KEY=your-secondary-subscription-key
MTN_MOMO_ENV=sandbox
MTN_MOMO_CURRENCY=XOF
MTN_MOMO_CALLBACK_URL=https://yourapp.com/mtn-momo/webhook
```

---

## ⚙️ Configuration

Fichier de configuration publié : `config/mtn_momo.php`

| Variable | Description | Défaut |
|----------|-------------|---------|
| `api_user` | UUID de l'utilisateur API MTN | `''` |
| `api_key` | Clé API associée à l'utilisateur | `''` |
| `subscription_keys` | Tableau [clé primaire, clé secondaire] | `['', '']` |
| `environment` | `sandbox` ou `production` | `sandbox` |
| `currency` | Devise (XOF = Franc CFA) | `XOF` |
| `callback_url` | URL webhook appelé par MTN | `''` |
| `token_cache_minutes` | Durée de cache du Bearer token | `50` |
| `dashboard_prefix` | Préfixe URL du dashboard | `mtn-admin` |
| `dashboard_middleware` | Middleware du dashboard | `['web', 'auth']` |
| `link_expiry_days` | Durée de validité des liens (jours) | `7` |

---

## 📖 Guide d'utilisation

### Via la Facade

```php
use Vendor\MtnMomoBenin\Facades\MtnMomo;

// Initier un paiement
$result = MtnMomo::requestToPay(
    phoneNumber:  '22997000000',
    amount:       5000,
    referenceId:  (string) \Illuminate\Support\Str::uuid(),
    payerMessage: 'Paiement frais de scolarité',
    payeeNote:    'Étudiant: Jean DUPONT'
);

// $result = ['status' => 'PENDING', 'referenceId' => 'uuid...']

// Vérifier le statut
$status = MtnMomo::getTransactionStatus('uuid-reference');
// $status = ['status' => 'SUCCESSFUL', 'amount' => '5000', ...]
```

### Via injection de dépendance

```php
use Vendor\MtnMomoBenin\Services\MtnMomoService;
use Vendor\MtnMomoBenin\Services\PaymentLinkService;

class PaymentController extends Controller
{
    public function __construct(
        private readonly MtnMomoService    $mtnService,
        private readonly PaymentLinkService $linkService
    ) {}

    public function pay(Request $request)
    {
        $referenceId = (string) \Illuminate\Support\Str::uuid();

        // Créer un paiement
        $result = $this->mtnService->requestToPay(
            phoneNumber: $request->phone_number,
            amount:      $request->amount,
            referenceId: $referenceId
        );

        return response()->json($result);
    }
}
```

### Créer un lien de paiement

```php
use Vendor\MtnMomoBenin\Services\PaymentLinkService;

$linkService = app(PaymentLinkService::class);

$link = $linkService->create([
    'nom'         => 'DUPONT',
    'prenom'      => 'Jean',
    'montant'     => 25000,
    'services'    => ['Frais de scolarité', 'Assurance'],
    'description' => 'Paiement des frais pour l\'année 2024',
    'expires_at'  => '2024-12-31 23:59:59',
]);

// URL du lien de paiement
$url = route('mtn-momo.payment.show', ['token' => $link->token]);
```

---

## 🗺️ Routes générées

### Routes publiques

| Méthode | URL | Description |
|---------|-----|-------------|
| GET | `/pay/{token}` | Page de paiement |
| POST | `/pay/{token}` | Soumettre le paiement |
| GET | `/pay/{token}/status` | Page de statut |
| GET | `/pay/{token}/check-status` | API de polling (JSON) |
| POST | `/mtn-momo/webhook` | Webhook MTN callback |

### Routes dashboard admin

Préfixe par défaut : `/mtn-admin`

| Méthode | URL | Description |
|---------|-----|-------------|
| GET | `/mtn-admin` | Tableau de bord |
| GET | `/mtn-admin/transactions` | Liste des transactions |
| POST | `/mtn-admin/transactions/{id}/refresh` | Rafraîchir statut |
| GET | `/mtn-admin/transactions/export` | Export CSV |
| GET | `/mtn-admin/links` | Liste des liens |
| GET | `/mtn-admin/links/create` | Formulaire création lien |
| POST | `/mtn-admin/links` | Créer un lien |
| GET | `/mtn-admin/users` | Liste des utilisateurs |
| POST | `/mtn-admin/users` | Créer un utilisateur |
| DELETE | `/mtn-admin/users/{user}` | Supprimer un utilisateur |

---

## 🖥️ Aperçu du Dashboard

```
┌─────────────────────────────────────────────────────────────────┐
│  M  MTN MOMO          │     📊 Tableau de bord                  │
│  Administration        │─────────────────────────────────────────│
│──────────────────────  │  ┌──────────┐ ┌──────────┐ ┌────────┐  │
│  📊 Tableau de bord   │  │  Total   │ │  Montant │ │ Taux   │  │
│  💳 Transactions      │  │  1,234   │ │  5.2M XOF│ │  87.3% │  │
│  🔗 Liens de paiement │  └──────────┘ └──────────┘ └────────┘  │
│  👥 Utilisateurs      │─────────────────────────────────────────│
│──────────────────────  │  Transactions récentes    [+ Créer lien]│
│  Admin (vous)          │  ┌─────────────────────────────────────┐│
│                        │  │ Client │Montant│Tél│ Statut │ Date ││
│                        │  │Jean D. │25 000 │229│ ✅ OK  │12/01 ││
│                        │  │Marie K.│ 5 000 │229│ ⏳ Att │12/01 ││
│                        │  └─────────────────────────────────────┘│
└─────────────────────────────────────────────────────────────────┘
```

---

## ⏰ Commande Artisan

```bash
# Vérifier et mettre à jour les transactions PENDING de plus de 2 minutes
php artisan mtn-momo:check-pending
```

### Planifier la commande (Laravel Scheduler)

Dans `app/Console/Kernel.php` :

```php
$schedule->command('mtn-momo:check-pending')->everyFiveMinutes();
```

---

## 🔒 Sécurité

- Les credentials (API User, API Key, clés de souscription) ne sont **jamais exposés** dans les logs
- La sélection aléatoire entre la clé primaire et secondaire offre une **redondance**
- Le token Bearer est mis en **cache** (pas de requête d'authentification à chaque paiement)
- Toutes les erreurs API sont loguées via `Log::error()` avec des informations anonymisées
- Les numéros de téléphone dans les logs sont **partiellement masqués**
- Protection CSRF sur tous les formulaires
- Le webhook MTN exclut le CSRF (appel externe)
- Validation stricte du format des numéros béninois (regex `^229\d{8}$`)
- Les transactions sont créées en BDD **avant** l'appel API MTN pour ne perdre aucune donnée

---

## 🧪 Seeder de test

```bash
php artisan db:seed --class="Vendor\MtnMomoBenin\Database\Seeders\AdminSeeder"
```

Crée un utilisateur admin :
- **Email** : `admin@mtnmomo.local`
- **Mot de passe** : `admin`

> ⚠️ Changez ce mot de passe en production !

---

## 🤝 Contribution

Les contributions sont les bienvenues ! Pour contribuer :

1. Forkez le dépôt
2. Créez votre branche feature (`git checkout -b feature/ma-fonctionnalite`)
3. Commitez vos modifications (`git commit -m 'Add: ma fonctionnalité'`)
4. Poussez sur la branche (`git push origin feature/ma-fonctionnalite`)
5. Ouvrez une Pull Request

---

## 📄 License

Ce package est distribué sous licence **MIT**. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

---

## 📞 Support

Pour toute question ou problème :
- Ouvrez une [issue](https://github.com/vendor/mtn-momo-benin/issues)
- Documentation API MTN : [developer.mtn.com](https://developer.mtn.com)
