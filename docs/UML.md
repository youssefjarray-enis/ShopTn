# Modélisation UML & conception de la base de données

Les diagrammes sont fournis en PNG (`docs/uml/*.png`) et leurs sources Graphviz (`*.dot`) sont modifiables.

| Diagramme | Fichier |
|---|---|
| Cas d'utilisation | `uml/usecase.png` |
| Diagramme de classes | `uml/classes.png` |
| Modèle relationnel (MLD / ER) | `uml/er.png` |
| Architecture MVC | `uml/mvc.png` |

## Diagramme de séquence — passer une commande (Mermaid)

```mermaid
sequenceDiagram
  actor C as Client
  participant JS as app.js (Fetch)
  participant API as api.php (ApiController)
  participant M as Models (PDO)
  actor A as Administrateur
  C->>JS: Clique « Passer la commande »
  JS->>API: POST /api.php?path=orders (X-CSRF-Token)
  API->>API: Vérifie session client + panier
  API->>M: Order::create() [transaction]
  M-->>API: order_id (stock décrémenté)
  API-->>JS: 201 {order_id, message}
  A->>API: Back Office : valider + date de livraison
  API->>M: Order::validate()
  API-->>C: Mailer::send() — e-mail de confirmation
```

## Règles de gestion
- Un produit appartient à **une** catégorie ; une catégorie contient 0..N produits (suppression refusée si non vide).
- Le prix de vente effectif = `prix_promo` si `promo = 1`, sinon `prix`. Les prix du panier sont **toujours relus en base**.
- Une commande fige désignation et prix unitaire dans `order_items` (historique fiable).
- Création de commande : transaction + `UPDATE … WHERE stock >= qte` (pas de survente).
- Statuts : `en_attente` → `validee` (e-mail + date de livraison) ou `annulee` (stock restitué).
