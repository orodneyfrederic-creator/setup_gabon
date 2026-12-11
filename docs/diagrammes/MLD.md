# Modèle logique des données (MLD)

Clé primaire : <u>soulignée</u>. Clé étrangère : précédée de #.
Dans une relation issue d'une association maillée, la clé primaire est formée des clés étrangères : elles sont donc à la fois soulignées et précédées de #.

**CATEGORIE** (<u>Id_Categorie</u>, Nom_Categorie, Description_Categorie, Image_Categorie, Negociable_Categorie, Remise_max_Categorie, Garantie_jours) ;

**MARQUE** (<u>Id_Marque</u>, Nom_Marque, Logo_Marque) ;

**PRODUIT** (<u>Id_Produit</u>, #Id_Categorie, #Id_Marque, Reference_Produit, Designation, Description_Produit, Caracteristiques, Prix_unitaire, Prix_achat, Quantite_stock, Seuil_alerte, Image_Produit, Video_Produit, Negociable_Produit, Remise_max_Produit, Nb_tours_max, Decision_manuelle) ;

**IMAGE_PRODUIT** (<u>Id_Image</u>, #Id_Produit, Chemin_Image, Position_Image) ;

**CLIENT** (<u>Id_Client</u>, Nom_Client, Prenom_Client, Email_Client, Mot_de_passe_Client, Tel_Client, Role_Client) ;

**COMMANDE** (<u>Id_Commande</u>, #Id_Client, Date_Commande, Statut_Commande, Montant_Commande, Nom_contact, Tel_contact, Email_contact, Jeton_suivi, Adresse_livraison, Methode_paiement_Commande, Date_acceptation_CGV, Version_CGV) ;

**LIGNE_COMMANDE** (<u>Id_Ligne</u>, #Id_Commande, #Id_Produit, #Id_Negociation, Quantite_commandee, Prix_unitaire_commande, Prix_catalogue_commande, Prix_final_commande) ;

**PERSONNEL** (<u>Id_Personnel</u>, Nom_Personnel, Email_Personnel, Mot_de_passe_Personnel, Role_Personnel, Actif) ;

**NEGOCIATION** (<u>Id_Negociation</u>, #Id_Produit, #Id_Client, #Id_Personnel, Reference_Negociation, Date_Negociation, Quantite_negociee, Prix_catalogue_negocie, Prix_plancher, Prix_final_convenu, Statut_Negociation, Tours_utilises, Tours_max, Date_expiration, Date_fin_delai_relance, Notes_gerante) ;

**OFFRE** (<u>Id_Offre</u>, #Id_Negociation, Date_Offre, Auteur_Offre, Numero_tour, Montant_propose, Type_action, Message_Offre) ;

**AVIS** (<u>Id_Avis</u>, #Id_Produit, #Id_Client, #Id_Commande, Date_Avis, Note, Commentaire, Statut_Avis, Motif_masquage) ;

**MOUVEMENT_STOCK** (<u>Id_Mouvement</u>, #Id_Produit, #Id_Personnel, Date_Mouvement, Type_Mouvement, Quantite_Mouvement, Motif_Mouvement) ;

**VENTE** (<u>Id_Vente</u>, #Id_Personnel, Numero_Vente, Date_Vente, Montant_Vente, Methode_paiement_Vente) ;

**VENDRE** (<u>#Id_Vente</u>, <u>#Id_Produit</u>, Designation_vendue, Quantite_vendue, Prix_vente, Prix_catalogue_vente, Prix_final_vente, Total_ligne_vente, Motif_remise) ;

**DEVIS** (<u>Id_Devis</u>, #Id_Facture, Numero_Devis, Date_Devis, Nom_client_Devis, Email_client_Devis, Tel_client_Devis, Entreprise_Devis, Statut_Devis, Notes_Devis, Date_validite, Montant_Devis) ;

**CHIFFRER** (<u>#Id_Devis</u>, <u>#Id_Produit</u>, Designation_devis, Quantite_devis, Prix_devis, Prix_catalogue_devis, Prix_final_devis, Total_ligne_devis) ;

**FACTURE** (<u>Id_Facture</u>, #Id_Devis, Numero_Facture, Date_Facture, Nom_client_Facture, Email_client_Facture, Tel_client_Facture, Entreprise_Facture, Statut_Facture, Notes_Facture, Date_echeance, Montant_Facture) ;

**FACTURER** (<u>#Id_Facture</u>, <u>#Id_Produit</u>, Designation_facture, Quantite_facture, Prix_facture, Prix_catalogue_facture, Prix_final_facture, Total_ligne_facture) ;

**TICKET_SAV** (<u>Id_Ticket</u>, Reference_Ticket, Date_Ticket, Nom_client_SAV, Tel_client_SAV, Designation_produit_SAV, Description_panne, Statut_Ticket, Date_retour_prevue, Notes_Ticket) ;
