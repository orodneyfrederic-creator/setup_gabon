# Règles de gestion

## Catalogue et commandes

- **RG1.** Un produit appartient à une et une seule catégorie ; une catégorie regroupe zéro ou plusieurs produits.
- **RG2.** Un produit est fabriqué par une et une seule marque ; une marque fabrique zéro ou plusieurs produits.
- **RG3.** Un produit est illustré par zéro ou plusieurs images supplémentaires ; une image illustre un et un seul produit.
- **RG4.** Un client peut passer zéro ou plusieurs commandes ; une commande est passée par zéro ou un client ayant un compte.
- **RG5.** Une commande passée sans compte doit comporter un nom et un téléphone ; l'adresse e-mail est facultative.
- **RG6.** Une commande est composée d'une ou plusieurs lignes de commande ; une ligne de commande compose une et une seule commande. Une ligne de commande concerne un et un seul produit ; un produit est concerné par zéro ou plusieurs lignes de commande.
- **RG7.** Les conditions générales de vente doivent être acceptées pour commander ; la date d'acceptation et la version acceptée sont enregistrées avec la commande.
- **RG8.** Une commande est d'abord « en attente ». Elle peut ensuite être confirmée, livrée ou annulée ; une commande confirmée peut être livrée ou annulée ; une commande livrée peut encore être annulée ; une annulation est définitive.
- **RG9.** Le stock diminue lorsqu'une commande en attente est confirmée ou livrée directement, à condition d'être suffisant ; il est rétabli si cette commande est ensuite annulée.
- **RG10.** Un produit présent dans une commande en ligne ne peut pas être supprimé ; une catégorie ou une marque qui contient des produits non plus.

## Négociations et avis

- **RG11.** Un client ayant un compte peut mener zéro ou plusieurs négociations ; une négociation est menée par un et un seul client.
- **RG12.** Une négociation porte sur un et un seul produit ; un produit fait l'objet de zéro ou plusieurs négociations.
- **RG13.** Une négociation comporte zéro ou plusieurs offres ; une offre appartient à une et une seule négociation.
- **RG14.** Une négociation est décidée par zéro ou un membre du personnel ; un membre du personnel peut décider de zéro ou plusieurs négociations.
- **RG15.** Une négociation ne peut démarrer que si le produit est négociable et en stock, et si son prix plancher n'est pas inférieur à son prix d'achat lorsque celui-ci est renseigné.
- **RG16.** Une offre acceptée est valable 24 heures, pour la quantité convenue au maximum et tant que le prix catalogue n'a pas changé.
- **RG17.** Une ligne de commande utilise zéro ou une négociation ; une négociation peut être utilisée par zéro ou plusieurs lignes de commande, une seule à la fois. Une négociation déjà utilisée ne redevient disponible que si sa commande est annulée alors que l'offre est encore valable.
- **RG18.** Un client peut rédiger zéro ou plusieurs avis ; un avis est rédigé par un et un seul client.
- **RG19.** Un avis évalue un et un seul produit ; un produit est évalué par zéro ou plusieurs avis ; un client rédige au plus un avis par produit.
- **RG20.** Un avis est justifié par zéro ou une commande ; une commande peut justifier zéro ou plusieurs avis. Pour publier un avis, le client doit avoir une commande livrée contenant le produit.
- **RG21.** La note d'un avis va de 1 à 5 ; un motif est obligatoire pour masquer un avis.

## Gestion de la boutique

- **RG22.** Un mouvement de stock (entrée ou sortie) concerne un et un seul produit ; un produit fait l'objet de zéro ou plusieurs mouvements.
- **RG23.** Un mouvement de stock est effectué par zéro ou un membre du personnel ; un membre du personnel peut effectuer zéro ou plusieurs mouvements.
- **RG24.** Une sortie de stock saisie manuellement ne peut pas dépasser le stock disponible.
- **RG25.** Une vente est encaissée par zéro ou un membre du personnel ; un membre du personnel peut encaisser zéro ou plusieurs ventes.
- **RG26.** Une vente porte sur un ou plusieurs produits ; un produit est vendu dans zéro ou plusieurs ventes. La vente fait diminuer le stock immédiatement, à condition qu'il soit suffisant.
- **RG27.** Un devis chiffre un ou plusieurs produits ; un produit est chiffré dans zéro ou plusieurs devis.
- **RG28.** Seul un devis « brouillon » peut être modifié ; un devis « accepté » ne peut pas être supprimé. À l'écran, la suppression n'est proposée que pour un devis « brouillon ».
- **RG29.** Un devis génère zéro ou une facture ; une facture est générée à partir de zéro ou un devis. Une facture ne peut être créée qu'à partir d'un devis accepté ; le minimum zéro vient de la base, qui conserve la facture si son devis est supprimé.
- **RG30.** Une facture porte sur un ou plusieurs produits ; un produit est facturé dans zéro ou plusieurs factures.
- **RG31.** La création d'une facture fait diminuer le stock, à condition qu'il soit suffisant. Une facture émise peut être payée ou annulée ; une facture payée peut encore être annulée ; l'annulation rétablit le stock.
- **RG32.** Un ticket SAV est ouvert, en cours, résolu ou clos. Il n'est relié à aucun client ni à aucun produit enregistré : leurs informations y sont saisies en texte.

## Correspondance avec la base de données

Les 19 tables métier sont toutes représentées : 16 par une entité et 3 par une association maillée porteuse de propriétés. Le MLD compte donc 19 relations, une par table.

| Table réelle | Dans le MCD | Relation du MLD |
|---|---|---|
| `categories` | Entité CATEGORIE | CATEGORIE |
| `marques` | Entité MARQUE | MARQUE |
| `produits` | Entité PRODUIT | PRODUIT |
| `produit_images` | Entité IMAGE_PRODUIT | IMAGE_PRODUIT |
| `users` | Entité CLIENT | CLIENT |
| `commandes` | Entité COMMANDE | COMMANDE |
| `lignes_commandes` | Entité LIGNE_COMMANDE | LIGNE_COMMANDE |
| `staff` | Entité PERSONNEL | PERSONNEL |
| `negociations` | Entité NEGOCIATION | NEGOCIATION |
| `negociation_offres` | Entité OFFRE | OFFRE |
| `avis` | Entité AVIS | AVIS |
| `mouvement_stocks` | Entité MOUVEMENT_STOCK | MOUVEMENT_STOCK |
| `vente_pos` | Entité VENTE | VENTE |
| `ligne_vente_pos` | Association Vendre | VENDRE |
| `devis` | Entité DEVIS | DEVIS |
| `ligne_devis` | Association Chiffrer | CHIFFRER |
| `factures` | Entité FACTURE | FACTURE |
| `ligne_factures` | Association Facturer | FACTURER |
| `sav_tickets` | Entité TICKET_SAV | TICKET_SAV |

Ne sont pas représentées les 8 tables techniques de Laravel : `migrations`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` et `password_reset_tokens`.

Les 8 anciennes tables que le site n'utilisait plus (`adresses`, `paiements`, `notifications`, `conversations`, `messages`, `chat_messages`, `vente_caisses` et `ligne_vente_caisses`), toutes vides, ont été supprimées de la base le 4 décembre 2026, après sauvegarde.

## Choix de modélisation et différences avec la base

1. **Ligne de commande.** La table `lignes_commandes` relie une commande, un produit et, quand le prix a été négocié, une négociation. Comme la négociation est facultative, elle ne peut pas faire partie d'une association ternaire ni d'une clé primaire. La ligne de commande est donc une entité, LIGNE_COMMANDE, avec son propre identifiant, comme dans la base.
2. **Clé des associations maillées.** Selon la règle du cours, la clé primaire de VENDRE, CHIFFRER et FACTURER est formée des clés des entités reliées. Dans la base, chaque ligne a son propre numéro (`id`). De ce fait, un même produit peut y figurer deux fois dans un devis, et donc dans sa facture.
3. **Produit supprimé.** Dans la base, les lignes de vente, de devis et de facture restent enregistrées sans lien vers le produit si celui-ci est supprimé.
4. **Générer.** Selon la règle du cours pour une association fonctionnelle, la clé primaire de chaque entité migre dans l'autre relation : DEVIS reçoit #Id_Facture et FACTURE reçoit #Id_Devis. La base, elle, ne garde que la clé du devis dans la facture (`factures.id_devis`) ; l'application retrouve la facture d'un devis à partir de cette clé.
5. **Noms et dates.** Les propriétés portent des noms plus explicites que les colonnes. Les dates de négociation, d'offre, d'avis, de mouvement, de vente, de devis, de facture et de ticket correspondent à la colonne `created_at`.
6. **Colonnes techniques.** `updated_at`, `email_verified_at`, `remember_token` et les autres `created_at` ne sont pas repris.
7. **Minimums à 1.** Une commande, une vente, un devis ou une facture contient au moins un produit : c'est l'application qui l'impose, pas la base.
