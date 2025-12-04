1. Installer Symfony et le squelette API
composer create-project symfony/skeleton marketplace_api


Installer les composants HTTP nécessaires :

composer require symfony/framework-bundle symfony/http-foundation symfony/http-kernel symfony/routing symfony/dependency-injection

2. Installer Doctrine (ORM + DBAL + migrations)

Indispensable pour gérer la BDD :

composer require symfony/orm-pack


Ajoute automatiquement :

doctrine/orm

doctrine/dbal

doctrine/doctrine-bundle

doctrine/doctrine-migrations-bundle

Si migrations n’ont pas été installées :

composer require doctrine/migrations

3. MakerBundle (pour générer entités, contrôleurs, etc.)
composer require --dev symfony/maker-bundle

4. Fixtures (pour remplir la base)
composer require --dev doctrine/doctrine-fixtures-bundle

5. Faker (pour générer des données réalistes)
composer require fakerphp/faker

6. Sécurité et PasswordHasher
composer require symfony/security-bundle

7. JWT
Librairie Firebase pour signer les tokens :
composer require firebase/php-jwt

Structure du projet
src/
 ├── Controller/
 │    ├── Api/
 │    │    ├── ProductController.php
 │    │    ├── AuthController.php
 ├── Entity/
 │    ├── Product.php
 │    ├── Category.php
 │    ├── User.php
 │    ├── RefreshToken.php
 ├── Service/
 │    ├── JwtService.php
 ├── DataFixtures/
 │    ├── ProductFixtures.php
 │    ├── CategoryFixtures.php
 │    ├── UserFixtures.php
config/
 ├── packages/
 ├── routes/

 
Pagination
GET http://127.0.0.1:8000/api/products?page=2&limit=5
    {
        "page": 2,
        "limit": 5,
        "totalItems": 20,
        "totalPages": 4,
        "items": [
            {
                "id": 28,
                "name": "Enceinte connectée",
                "price": 38.54,
                "stock": 248,
                "createdAt": "2025-11-15"
            },
            {
                "id": 39,
                "name": "Enceinte connectée",
                "price": 431.75,
                "stock": 258,
                "createdAt": "2025-09-01"
            },
            {
                "id": 36,
                "name": "Four micro-ondes",
                "price": 388.55,
                "stock": 180,
                "createdAt": "2025-04-09"
            },
            {
                "id": 40,
                "name": "Four micro-ondes",
                "price": 161.04,
                "stock": 163,
                "createdAt": "2025-03-03"
            },
            {
                "id": 31,
                "name": "Lampe de chevet LED",
                "price": 53.52,
                "stock": 139,
                "createdAt": "2025-11-13"
            }
        ]
    }

2. Tri par prix décroissant
GET http://127.0.0.1:8000/api/products?sort=-price
    {
        "page": 1,
        "limit": 10,
        "totalItems": 20,
        "totalPages": 2,
        "items": [
            {
                "id": 37,
                "name": "Montre connectée",
                "price": 579.84,
                "stock": 180,
                "createdAt": "2025-10-17"
            },
            {
                "id": 21,
                "name": "Sac à dos de randonnée",
                "price": 515.78,
                "stock": 253,
                "createdAt": "2025-01-16"
            },
            {
                "id": 23,
                "name": "Bouteille isotherme",
                "price": 514.12,
                "stock": 155,
                "createdAt": "2025-02-01"
            },
            {
                "id": 24,
                "name": "Smartphone Android",
                "price": 513.99,
                "stock": 234,
                "createdAt": "2025-04-07"
            },
            {
                "id": 27,
                "name": "Ordinateur portable",
                "price": 499.05,
                "stock": 76,
                "createdAt": "2025-01-13"
            },
            {
                "id": 39,
                "name": "Enceinte connectée",
                "price": 431.75,
                "stock": 258,
                "createdAt": "2025-09-01"
            },
            {
                "id": 32,
                "name": "Montre connectée",
                "price": 427.8,
                "stock": 95,
                "createdAt": "2025-05-21"
            },
            {
                "id": 22,
                "name": "Bouteille isotherme",
                "price": 388.85,
                "stock": 94,
                "createdAt": "2025-03-08"
            },
            {
                "id": 36,
                "name": "Four micro-ondes",
                "price": 388.55,
                "stock": 180,
                "createdAt": "2025-04-09"
            },
            {
                "id": 35,
                "name": "Ordinateur portable",
                "price": 388.03,
                "stock": 137,
                "createdAt": "2025-03-03"
            }
        ]
    }
3. Filtrer par prix minimum
GET http://127.0.0.1:8000/api/products?min_price=50
    {
        "page": 1,
        "limit": 10,
        "totalItems": 19,
        "totalPages": 2,
        "items": [
            {
                "id": 22,
                "name": "Bouteille isotherme",
                "price": 388.85,
                "stock": 94,
                "createdAt": "2025-03-08"
            },
            {
                "id": 23,
                "name": "Bouteille isotherme",
                "price": 514.12,
                "stock": 155,
                "createdAt": "2025-02-01"
            },
            {
                "id": 26,
                "name": "Chaise de bureau ergonomique",
                "price": 98.58,
                "stock": 29,
                "createdAt": "2024-12-05"
            },
            {
                "id": 30,
                "name": "Chaise de bureau ergonomique",
                "price": 268.23,
                "stock": 196,
                "createdAt": "2024-12-14"
            },
            {
                "id": 38,
                "name": "Disque dur externe",
                "price": 325.52,
                "stock": 192,
                "createdAt": "2025-02-09"
            },
            {
                "id": 39,
                "name": "Enceinte connectée",
                "price": 431.75,
                "stock": 258,
                "createdAt": "2025-09-01"
            },
            {
                "id": 36,
                "name": "Four micro-ondes",
                "price": 388.55,
                "stock": 180,
                "createdAt": "2025-04-09"
            },
            {
                "id": 40,
                "name": "Four micro-ondes",
                "price": 161.04,
                "stock": 163,
                "createdAt": "2025-03-03"
            },
            {
                "id": 31,
                "name": "Lampe de chevet LED",
                "price": 53.52,
                "stock": 139,
                "createdAt": "2025-11-13"
            },
            {
                "id": 25,
                "name": "Montre connectée",
                "price": 297.79,
                "stock": 80,
                "createdAt": "2025-03-13"
            }
        ]
    }
4. Projection
GET http://127.0.0.1:8000/api/products?fields=name,price
    {
        "page": 1,
        "limit": 10,
        "totalItems": 20,
        "totalPages": 2,
        "items": [
            {
                "name": "Bouteille isotherme",
                "price": 388.85
            },
            {
                "name": "Bouteille isotherme",
                "price": 514.12
            },
            {
                "name": "Chaise de bureau ergonomique",
                "price": 98.58
            },
            {
                "name": "Chaise de bureau ergonomique",
                "price": 268.23
            },
            {
                "name": "Disque dur externe",
                "price": 325.52
            },
            {
                "name": "Enceinte connectée",
                "price": 38.54
            },
            {
                "name": "Enceinte connectée",
                "price": 431.75
            },
            {
                "name": "Four micro-ondes",
                "price": 388.55
            },
            {
                "name": "Four micro-ondes",
                "price": 161.04
            },
            {
                "name": "Lampe de chevet LED",
                "price": 53.52
            }
        ]
    }

5. Include Category
GET http://127.0.0.1:8000/api/products?include=category
    {
        "page": 1,
        "limit": 10,
        "totalItems": 20,
        "totalPages": 2,
        "items": [
            {
                "id": 22,
                "name": "Bouteille isotherme",
                "price": 388.85,
                "stock": 94,
                "createdAt": "2025-03-08",
                "category": {
                    "id": 9,
                    "name": "Sport",
                    "description": "Équipements sportifs"
                }
            },
            {
                "id": 23,
                "name": "Bouteille isotherme",
                "price": 514.12,
                "stock": 155,
                "createdAt": "2025-02-01",
                "category": {
                    "id": 8,
                    "name": "Maison",
                    "description": "Décoration et meubles"
                }
            },
            {
                "id": 26,
                "name": "Chaise de bureau ergonomique",
                "price": 98.58,
                "stock": 29,
                "createdAt": "2024-12-05",
                "category": {
                    "id": 9,
                    "name": "Sport",
                    "description": "Équipements sportifs"
                }
            },
            {
                "id": 30,
                "name": "Chaise de bureau ergonomique",
                "price": 268.23,
                "stock": 196,
                "createdAt": "2024-12-14",
                "category": {
                    "id": 7,
                    "name": "Informatique",
                    "description": "Matériel, ordinateurs, accessoires"
                }
            },
            {
                "id": 38,
                "name": "Disque dur externe",
                "price": 325.52,
                "stock": 192,
                "createdAt": "2025-02-09",
                "category": {
                    "id": 8,
                    "name": "Maison",
                    "description": "Décoration et meubles"
                }
            },
            {
                "id": 39,
                "name": "Enceinte connectée",
                "price": 431.75,
                "stock": 258,
                "createdAt": "2025-09-01",
                "category": {
                    "id": 8,
                    "name": "Maison",
                    "description": "Décoration et meubles"
                }
            },
            {
                "id": 28,
                "name": "Enceinte connectée",
                "price": 38.54,
                "stock": 248,
                "createdAt": "2025-11-15",
                "category": {
                    "id": 8,
                    "name": "Maison",
                    "description": "Décoration et meubles"
                }
            },
            {
                "id": 36,
                "name": "Four micro-ondes",
                "price": 388.55,
                "stock": 180,
                "createdAt": "2025-04-09",
                "category": {
                    "id": 7,
                    "name": "Informatique",
                    "description": "Matériel, ordinateurs, accessoires"
                }
            },
            {
                "id": 40,
                "name": "Four micro-ondes",
                "price": 161.04,
                "stock": 163,
                "createdAt": "2025-03-03",
                "category": {
                    "id": 8,
                    "name": "Maison",
                    "description": "Décoration et meubles"
                }
            },
            {
                "id": 31,
                "name": "Lampe de chevet LED",
                "price": 53.52,
                "stock": 139,
                "createdAt": "2025-11-13",
                "category": {
                    "id": 8,
                    "name": "Maison",
                    "description": "Décoration et meubles"
                }
            }
        ]
    }
6. Test complet
GET http://127.0.0.1:8000/api/products?page=2&limit=5&sort=-price&category=1&min_price=20&fields=name,price&include=category
    {
        "page": 2,
        "limit": 5,
        "totalItems": 0,
        "totalPages": 0,
        "items": []
    }
Authentification JWT
Login
POST https://127.0.0.1:8000/api/auth/login
{
  "email": "admin@example.com",
  "password": "password"
}


Réponse :

"access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOjQsImVtYWlsIjoiYWRtaW5AZXhhbXBsZS5jb20iLCJyb2xlcyI6WyJST0xFX0FETUlOIiwiUk9MRV9VU0VSIl0sImV4cCI6MTc2NDg1MzY4NH0.oDVYooval9zDSUk5KHdf874y649o3tXQ0gaQ0a8QKak",

"expires_in": 300,

"refresh_token": "742dfbf2ccbef5c11a56ed7f2868cfb0da50dde2ef1d6fdac7cf2b144c7d5477668be7a43c78ae7490e066a13e8d6b81b6471df7ed7af7af26180ed0eb087d79"


Me (route protégée)
GET https://127.0.0.1:8000/api/auth/me
Authorization: Bearer <ACCESS_TOKEN>
    {
        "id": 7,
        "email": "admin@example.com",
        "roles": [
            "ROLE_ADMIN",
            "ROLE_USER"
        ],
        "createdAt": "2025-12-04 13:46:06"
    }


Refresh (rotation)
POST https://127.0.0.1:8000/api/auth/refresh
{
  "refresh_token": "<REFRESH_TOKEN>"
}

Logout
POST https://127.0.0.1:8000/api/auth/logout
{
  "refresh_token": "<REFRESH_TOKEN>"
}

