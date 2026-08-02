-- ============================================================
-- SCHEMA DE BASE DE DONNEES
-- Plateforme SaaS de gestion de garage automobile (multi-tenant)
-- Moteur cible : PostgreSQL
-- Chaque garage = un "tenant", isole via la colonne garage_id
-- ============================================================

-- ============================================================
-- MODULE 1 : PLATEFORME - GARAGES & ABONNEMENTS 
-- ============================================================

CREATE TABLE garages (
    id                              SERIAL PRIMARY KEY,
    nom                             VARCHAR(150) NOT NULL,
    adresse                         VARCHAR(255),
    telephone                       VARCHAR(30),
    email                           VARCHAR(150) UNIQUE NOT NULL,
    responsable                     VARCHAR(150),
    informations_complementaires    TEXT,
    statut                          VARCHAR(20) NOT NULL DEFAULT 'en_attente'
                                    CHECK (statut IN ('en_attente','actif','suspendu','desactive')),
    date_inscription                TIMESTAMP NOT NULL DEFAULT now(),
    date_activation                 TIMESTAMP
);

CREATE TABLE subscription_plans (
    id              SERIAL PRIMARY KEY,
    nom             VARCHAR(100) NOT NULL,
    type_periode    VARCHAR(20) NOT NULL CHECK (type_periode IN ('mensuel','trimestriel','annuel')),
    duree_jours     INT NOT NULL,
    prix            NUMERIC(12,2) NOT NULL,
    description     TEXT,
    actif           BOOLEAN DEFAULT TRUE,  
    max_fournisseur INT,--Limite fournisseur
    max_pieces      INT,--Limite pieces 
    max_services    INT,--Limite véhicules 
); 

CREATE TABLE subscriptions (

    id              BIGINT AUTO_INCREMENT PRIMARY KEY
                    COMMENT 'Identifiant unique de l''abonnement',

    garage_id       BIGINT NOT NULL
                    COMMENT 'Garage abonné',

    plan_id         BIGINT NOT NULL
                    COMMENT 'Formule souscrite',

    date_debut      DATE NOT NULL
                    COMMENT 'Date de début de validité',

    date_fin        DATE NOT NULL
                    COMMENT 'Date de fin de validité',

    statut          ENUM('EN_ATTENTE','ACTIF','EXPIRE','ANNULE') DEFAULT 'EN_ATTENTE'
                    COMMENT 'État de l''abonnement',

    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    COMMENT 'Date de création',

    CONSTRAINT fk_subscription_garage
        FOREIGN KEY (garage_id) REFERENCES garages(id) ON DELETE CASCADE,

    CONSTRAINT fk_subscription_plan
        FOREIGN KEY (plan_id) REFERENCES subscription_plans(id)
);
 

-- ============================================================
-- FACTURES D'ABONNEMENT (MODULE DE FACTURE, POUR ABONEMENT)
-- ============================================================

CREATE TABLE subscription_invoices (

    id                  BIGINT AUTO_INCREMENT PRIMARY KEY
                        COMMENT 'Identifiant unique de la facture d''abonnement',

    subscription_id     BIGINT NOT NULL
                        COMMENT 'Abonnement concerné',

    garage_id           BIGINT NOT NULL
                        COMMENT 'Garage destinataire de la facture',

    numero_facture      VARCHAR(50) NOT NULL UNIQUE
                        COMMENT 'Numéro unique de la facture',

    montant             DECIMAL(12,2) NOT NULL
                        COMMENT 'Montant total de la facture',

    statut              ENUM('EN_ATTENTE','PAYEE','ANNULEE')
                        DEFAULT 'EN_ATTENTE'
                        COMMENT 'État de la facture',

    date_emission       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                        COMMENT 'Date d''émission',

    date_paiement       TIMESTAMP NULL
                        COMMENT 'Date de règlement',

    numero_recu         VARCHAR(50) UNIQUE
                        COMMENT 'Numéro du reçu généré après paiement',

    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                        COMMENT 'Date de création',

    CONSTRAINT fk_subscription_invoice_subscription
        FOREIGN KEY (subscription_id) REFERENCES subscriptions(id) ON DELETE CASCADE,

    CONSTRAINT fk_subscription_invoice_garage
        FOREIGN KEY (garage_id) REFERENCES garages(id) ON DELETE CASCADE

);

-- ============================================================
-- MODULE 2 : UTILISATEURS & ROLES
-- ============================================================

CREATE TABLE users (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY COMMENT 'Identifiant unique de l''utilisateur',
    nom             VARCHAR(100) NOT NULL COMMENT 'Nom de famille',
    prenom          VARCHAR(100) COMMENT 'Prénom',
    email           VARCHAR(150) NOT NULL UNIQUE COMMENT 'Adresse e-mail utilisée pour la connexion',
    telephone       VARCHAR(30) COMMENT 'Numéro de téléphone',
    password        VARCHAR(255) NOT NULL COMMENT 'Mot de passe chiffré',
    is_superuser    BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'Indique si l''utilisateur est Super Administrateur de la plateforme',
    statut          ENUM('ACTIF','SUSPENDU')
                    DEFAULT 'ACTIF'
                    COMMENT 'Statut du compte utilisateur',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de création',
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    ON UPDATE CURRENT_TIMESTAMP COMMENT 'Dernière modification'
);

CREATE TABLE garage_users (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY 
                    COMMENT 'Identifiant de l''association',

    garage_id       BIGINT NOT NULL 
                    COMMENT 'Garage concerné',

    user_id         BIGINT NOT NULL 
                    COMMENT 'Utilisateur membre du garage',

    role            ENUM('ADMIN','CLIENT') NOT NULL
                     COMMENT 'Rôle de l''utilisateur dans ce garage',

    joined_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
                    COMMENT 'Date d''adhésion au garage',

    
    CONSTRAINT fk_garage_user_garage
        FOREIGN KEY (garage_id) REFERENCES garages(id) ON DELETE CASCADE,

    CONSTRAINT fk_garage_user_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

    CONSTRAINT uk_garage_user UNIQUE (garage_id, user_id)
);

-- ============================================================
-- MODULE 3 : PORTEFEUILLE 
-- ============================================================

CREATE TABLE wallets (

    id              BIGINT AUTO_INCREMENT PRIMARY KEY 
                    COMMENT 'Identifiant du portefeuille',
    
    owner_type      ENUM('USER','GARAGE','PLATFORM') NOT NULL 
                    COMMENT 'Type de propriétaire du portefeuille',
    
    owner_id        BIGINT NOT NULL 
                    COMMENT 'Identifiant du propriétaire',
    
    code            VARCHAR(30) 
                    COMMENT 'Code interne (utilisé uniquement pour PLATFORM : ESCROW, REVENUE)',
    
    balance         DECIMAL(15,2) NOT NULL DEFAULT 0 
                    COMMENT 'Solde actuel',
    
    currency        VARCHAR(10) NOT NULL DEFAULT 'USD' 
                    COMMENT 'Devise du portefeuille',
    
    status          ENUM('ACTIF','SUSPENDU') NOT NULL DEFAULT 'ACTIF' 
                    COMMENT 'État du portefeuille',
    
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
                    COMMENT 'Date de création'


    /*
        owner_type possibles :

        USER        -> Portefeuille personnel d'un utilisateur
        GARAGE      -> Portefeuille d'un garage
        PLATFORM    -> Portefeuille interne de la plateforme

        code possibles lorsque owner_type = PLATFORM :
        ESCROW      -> Fonds détenus pour le compte des utilisateurs/garages
        REVENUE     -> Revenus de la plateforme
    */
);

CREATE TABLE deposit_requests (

    id                  BIGINT AUTO_INCREMENT PRIMARY KEY COMMENT 'Identifiant de la demande',
    wallet_id           BIGINT NOT NULL COMMENT 'Portefeuille à créditer',
    amount              DECIMAL(15,2) NOT NULL COMMENT 'Montant demandé',
    payment_method      VARCHAR(100) COMMENT 'Moyen de paiement utilisé',
    payment_reference   VARCHAR(150) COMMENT 'Référence de la transaction externe',
    proof               TEXT COMMENT 'Preuve de paiement (image, reçu, etc.)',
    status              ENUM('PENDING','APPROVED','REJECTED')
                        DEFAULT 'PENDING' COMMENT 'État de la demande',
    processed_by        BIGINT COMMENT 'Super Administrateur ayant traité la demande',
    processed_at        TIMESTAMP NULL COMMENT 'Date de traitement',
    rejection_reason    TEXT COMMENT 'Motif du rejet',
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de création',

    CONSTRAINT fk_deposit_wallet FOREIGN KEY (wallet_id) REFERENCES wallets(id),
    CONSTRAINT fk_deposit_admin FOREIGN KEY (processed_by) REFERENCES users(id)
);

CREATE TABLE transactions (

    id                  BIGINT AUTO_INCREMENT PRIMARY KEY COMMENT 'Identifiant de la transaction',
    wallet_id           BIGINT NOT NULL COMMENT 'Portefeuille concerné',
    type                ENUM('DEPOSIT', 'SUBSCRIPTION', 'REFUND', 'PAYMENT', 'TRANSFER', 'WITHDRAW') NOT NULL COMMENT 'Nature de la transaction',

    direction           ENUM('CREDIT','DEBIT') NOT NULL COMMENT 'Sens du mouvement',

    amount              DECIMAL(15,2) NOT NULL COMMENT 'Montant de la transaction',

    balance_before      DECIMAL(15,2) NOT NULL COMMENT 'Solde avant la transaction',

    balance_after       DECIMAL(15,2) NOT NULL COMMENT 'Solde après la transaction',

    reference_type      VARCHAR(50) COMMENT 'Type d''objet lié à cette transaction',

    reference_id        BIGINT COMMENT 'Identifiant de l''objet lié',

    description         TEXT COMMENT 'Description de la transaction',

    created_by          BIGINT COMMENT 'Utilisateur ayant initié l''opération',

    created_at          TIMESTAMP
                        DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de création',

    CONSTRAINT fk_transaction_wallet FOREIGN KEY (wallet_id) REFERENCES wallets(id),
    CONSTRAINT fk_transaction_user FOREIGN KEY (created_by) REFERENCES users(id)

    /*
        type possibles :
        DEPOSIT            -> Dépôt validé
        SUBSCRIPTION       -> Paiement d'un abonnement
        REFUND             -> Remboursement
        PAYMENT            -> Paiement d'un service
        TRANSFER           -> Transfert entre portefeuilles
        WITHDRAW           -> Retrait de fonds
    */
);
 
-- ============================================================
-- MODULE 3 : FOURNISSEURS & STOCK
-- ============================================================

CREATE TABLE fournisseurs (
    id          SERIAL PRIMARY KEY,
    garage_id   INT NOT NULL REFERENCES garages(id) ON DELETE CASCADE,
    nom_complet         VARCHAR(150) NOT NULL, 
    telephone   VARCHAR(30),
    email       VARCHAR(150),
    adresse     VARCHAR(255)
);

CREATE TABLE pieces ( -- pieces automobiles en stock
    id                          SERIAL PRIMARY KEY,
    garage_id                   INT NOT NULL REFERENCES garages(id) ON DELETE CASCADE,
    reference                   VARCHAR(100),
    nom                         VARCHAR(150) NOT NULL,
    unite                       VARCHAR(20) DEFAULT 'unite',
    prix_unitaire               NUMERIC(12,2) NOT NULL DEFAULT 0,
    quantite_stock              INT NOT NULL DEFAULT 0,
    seuil_minimal               INT NOT NULL DEFAULT 0,
    duree_garantie_mois         INT,     -- garantie fabricant / fournisseur 
    created_at                  TIMESTAMP DEFAULT now()
    updated_at                  TIMESTAMP DEFAULT now()
);

CREATE TABLE fournisseur_pieces ( -- produits fournis par chaque fournisseur
    id            SERIAL PRIMARY KEY,
    fournisseur_id   INT NOT NULL REFERENCES fournisseurs(id) ON DELETE CASCADE,
    piece_id       INT NOT NULL REFERENCES pieces(id) ON DELETE CASCADE,
    prix_achat    NUMERIC(12,2),
    UNIQUE(fournisseur_id, piece_id)
);

CREATE TABLE approvisionnements ( -- historique des approvisionnements
    id                        SERIAL PRIMARY KEY,
    garage_id                 INT NOT NULL REFERENCES garages(id) ON DELETE CASCADE,
    fournisseur_id               INT NOT NULL REFERENCES fournisseurs(id),
    date_approvisionnement    TIMESTAMP NOT NULL DEFAULT now(),
    reference                 VARCHAR(100)
);

CREATE TABLE approvisionnements_details (
    id             SERIAL PRIMARY KEY,
    approvisionnements_id      INT NOT NULL REFERENCES approvisionnements(id) ON DELETE CASCADE,
    piece_id        INT NOT NULL REFERENCES pieces(id),
    quantite       INT NOT NULL,
    cout_unitaire  NUMERIC(12,2) NOT NULL
);

CREATE TABLE stock_movements ( -- entrees / sorties / ajustements
    id                SERIAL PRIMARY KEY,
    garage_id         INT NOT NULL REFERENCES garages(id) ON DELETE CASCADE,
    piece_id           INT NOT NULL REFERENCES pieces(id),
    type_mouvement    VARCHAR(20) NOT NULL CHECK (type_mouvement IN ('entree','sortie','ajustement')),
    quantite          INT NOT NULL,
    intervention_id   INT  DEFAULT NULL, -- FK ajoutee apres creation de la table interventions
    approvisionnements_id         INT REFERENCES approvisionnements(id) DEFAULT NULL,
    motif             VARCHAR(255),
    created_at        TIMESTAMP DEFAULT now()
);

CREATE TABLE stock_inventories (
    id                SERIAL PRIMARY KEY,
    garage_id         INT NOT NULL REFERENCES garages(id) ON DELETE CASCADE,
    date_inventaire   TIMESTAMP NOT NULL DEFAULT now(),
    statut            VARCHAR(20) DEFAULT 'en_cours' CHECK (statut IN ('en_cours','termine'))
);

CREATE TABLE stock_inventory_details (
    id                   SERIAL PRIMARY KEY,
    inventory_id         INT NOT NULL REFERENCES stock_inventories(id) ON DELETE CASCADE,
    piece_id              INT NOT NULL REFERENCES pieces(id),
    quantite_theorique   INT NOT NULL,
    quantite_reelle      INT NOT NULL,
    ecart                INT GENERATED ALWAYS AS (quantite_reelle - quantite_theorique) STORED
);


-- ============================================================
-- MODULE 4 : CLIENTS & VEHICULES
-- ============================================================

CREATE TABLE vehicles (

    id                      BIGINT AUTO_INCREMENT PRIMARY KEY
                            COMMENT 'Identifiant du véhicule',

    user_id                 BIGINT NOT NULL
                            COMMENT 'Propriétaire du véhicule',

    marque                  VARCHAR(80) NOT NULL
                            COMMENT 'Marque du véhicule',

    modele                  VARCHAR(80) NOT NULL
                            COMMENT 'Modèle du véhicule',

    annee                   INT
                            COMMENT 'Année de fabrication',

    plaque_immatriculation  VARCHAR(30) NOT NULL
                            COMMENT 'Numéro d''immatriculation',

    kilometrage             INT DEFAULT 0
                            COMMENT 'Kilométrage actuel',

    created_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                            COMMENT 'Date de création',

    updated_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                            ON UPDATE CURRENT_TIMESTAMP
                            COMMENT 'Dernière modification',

    CONSTRAINT fk_vehicle_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
-- MODULE 5 : RENDEZ-VOUS, DIAGNOSTICS, DEVIS  
-- ============================================================ 

CREATE TABLE services (

    id                  BIGINT AUTO_INCREMENT PRIMARY KEY
                        COMMENT 'Identifiant du service',

    garage_id           BIGINT NOT NULL
                        COMMENT 'Garage proposant le service',

    nom                 VARCHAR(150) NOT NULL
                        COMMENT 'Nom du service',

    description         TEXT
                        COMMENT 'Description du service',

    prix_base           DECIMAL(12,2)
                        DEFAULT NULL
                        COMMENT 'Prix indicatif du service',

    duree_estimee       INT
                        COMMENT 'Durée estimée en minutes',

    actif               BOOLEAN DEFAULT TRUE
                        COMMENT 'Indique si le service est disponible',

    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                        COMMENT 'Date de création',

    updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                        ON UPDATE CURRENT_TIMESTAMP
                        COMMENT 'Dernière modification',

    CONSTRAINT fk_service_garage
        FOREIGN KEY (garage_id)
        REFERENCES garages(id)
        ON DELETE CASCADE
);

CREATE TABLE rendez_vous (

    id                  BIGINT AUTO_INCREMENT PRIMARY KEY
                        COMMENT 'Identifiant du rendez-vous',

    garage_id           BIGINT NOT NULL
                        COMMENT 'Garage concerné',

    user_id             BIGINT NOT NULL
                        COMMENT 'Utilisateur ayant demandé le rendez-vous',

    vehicle_id          BIGINT NOT NULL
                        COMMENT 'Véhicule concerné',

    service_id          BIGINT
                        COMMENT 'Service demandé',

    probleme_signale    TEXT
                        COMMENT 'Description du problème',

    service_souhaite    VARCHAR(150)
                        COMMENT 'Service souhaité si non sélectionné',

    date_souhaitee      DATETIME
                        COMMENT 'Date souhaitée par le client',

    date_confirmee      DATETIME
                        COMMENT 'Date confirmée par le garage',

    statut              ENUM( 'EN_ATTENTE', 'ACCEPTE', 'REFUSE', 'REPORTE') DEFAULT 'EN_ATTENTE'
                        COMMENT 'Statut du rendez-vous',

    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                        COMMENT 'Date de création',

    FOREIGN KEY (garage_id) REFERENCES garages(id),

    FOREIGN KEY (user_id) REFERENCES users(id),

    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id),

    FOREIGN KEY (service_id) REFERENCES services(id)
);
 
CREATE TABLE diagnostics (

    id                          BIGINT AUTO_INCREMENT PRIMARY KEY
                                COMMENT 'Identifiant du diagnostic',

    garage_id                   BIGINT NOT NULL
                                COMMENT 'Garage ayant réalisé le diagnostic',

    vehicle_id                  BIGINT NOT NULL
                                COMMENT 'Véhicule diagnostiqué',

    rendez_vous_id              BIGINT
                                COMMENT 'Rendez-vous associé',

    reclamation_garantie_id     BIGINT NULL
                                COMMENT 'Réclamation de garantie associée',

    constat                     TEXT
                                COMMENT 'Constat réalisé',

    gravite                     ENUM('MINEURE','MAJEURE')
                                COMMENT 'Niveau de gravité',

    created_at                  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                                COMMENT 'Date de création',

    FOREIGN KEY (garage_id)
        REFERENCES garages(id),

    FOREIGN KEY (vehicle_id)
        REFERENCES vehicles(id),

    FOREIGN KEY (rendez_vous_id)
        REFERENCES rendez_vous(id)
);

CREATE TABLE devis (

    id                      BIGINT AUTO_INCREMENT PRIMARY KEY
                            COMMENT 'Identifiant du devis',

    garage_id               BIGINT NOT NULL
                            COMMENT 'Garage ayant établi le devis',

    diagnostic_id           BIGINT
                            COMMENT 'Diagnostic associé',

    user_id                 BIGINT NOT NULL
                            COMMENT 'Client concerné',

    vehicle_id              BIGINT NOT NULL
                            COMMENT 'Véhicule concerné',

    main_oeuvre_estimee     DECIMAL(12,2) DEFAULT 0
                            COMMENT 'Montant estimé de la main-d''œuvre',

    montant_total_estime    DECIMAL(12,2) DEFAULT 0
                            COMMENT 'Montant total estimé',

    statut                  ENUM('EN_ATTENTE','ACCEPTE','REFUSE','MODIFICATION_DEMANDEE') DEFAULT 'EN_ATTENTE'
                            COMMENT 'Statut du devis',

    created_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                            COMMENT 'Date de création',

    updated_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                            COMMENT 'Dernière modification',

    FOREIGN KEY (garage_id) REFERENCES garages(id),

    FOREIGN KEY (diagnostic_id) REFERENCES diagnostics(id),

    FOREIGN KEY (user_id) REFERENCES users(id),

    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
);
 
CREATE TABLE devis_details (
    id                        SERIAL PRIMARY KEY,
    devis_id                  INT NOT NULL REFERENCES devis(id) ON DELETE CASCADE, 
    piece_id                  INT REFERENCES pieces(id),
    quantite                  INT NOT NULL DEFAULT 1,
    prix_unitaire_estime      NUMERIC(12,2) NOT NULL
);

-- ============================================================
-- MODULE 7 : INTERVENTIONS | warranty_claims
-- ============================================================

CREATE TABLE interventions (

    id                          BIGINT AUTO_INCREMENT PRIMARY KEY
                                COMMENT 'Identifiant unique de l''intervention',

    garage_id                   BIGINT NOT NULL
                                COMMENT 'Garage réalisant l''intervention',

    user_id                     BIGINT NULL
                                COMMENT 'Utilisateur propriétaire du véhicule',

    vehicle_id                  BIGINT NULL
                                COMMENT 'Véhicule concerné par l''intervention',

    type_intervention           ENUM('PLANIFIEE','DIRECTE','GARANTIE') NOT NULL
                                COMMENT 'Origine de l''intervention',

    devis_id                    BIGINT NULL
                                COMMENT 'Devis ayant donné lieu à cette intervention',

    rendez_vous_id              BIGINT
                                COMMENT 'Rendez-vous associé',

    reclamation_garantie_id     BIGINT
                                COMMENT 'Réclamation de garantie associée',

    intervention_origine_id     BIGINT
                                COMMENT 'Intervention d''origine (cas d''une garantie)',

    date_planifiee              DATETIME
                                COMMENT 'Date prévue de l''intervention',

    duree_estimee_minutes       INT
                                COMMENT 'Durée estimée de l''intervention',

    date_debut                  DATETIME
                                COMMENT 'Date réelle de début',

    date_fin                    DATETIME
                                COMMENT 'Date réelle de fin',

    temps_reel_minutes          INT
                                COMMENT 'Durée réelle de l''intervention',

    travaux_effectues           TEXT
                                COMMENT 'Travaux réellement effectués',

    observations_techniques     TEXT
                                COMMENT 'Observations techniques du garage',

    statut                      ENUM('PLANIFIEE','EN_COURS','TERMINEE','ANNULEE') DEFAULT 'PLANIFIEE'
                                COMMENT 'État actuel de l''intervention',

    created_at                  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                                COMMENT 'Date de création',

    updated_at                  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                                COMMENT 'Dernière modification',

    CONSTRAINT fk_intervention_garage
        FOREIGN KEY (garage_id) REFERENCES garages(id) ON DELETE CASCADE,

    CONSTRAINT fk_intervention_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,

    CONSTRAINT fk_intervention_vehicle
        FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL,

    CONSTRAINT fk_intervention_devis
        FOREIGN KEY (devis_id) REFERENCES devis(id) ON DELETE SET NULL,

    CONSTRAINT fk_intervention_rdv
        FOREIGN KEY (rendez_vous_id) REFERENCES rendez_vous(id) ON DELETE SET NULL,

    CONSTRAINT fk_intervention_parent
        FOREIGN KEY (intervention_origine_id) REFERENCES interventions(id) ON DELETE SET NULL
);
 
CREATE TABLE intervention_details (

    id                      BIGINT AUTO_INCREMENT PRIMARY KEY
                            COMMENT 'Identifiant de la ligne d''intervention',

    intervention_id         BIGINT NOT NULL
                            COMMENT 'Intervention concernée',

    piece_id                BIGINT NOT NULL
                            COMMENT 'Pièce utilisée',

    quantite_utilisee       INT NOT NULL DEFAULT 1
                            COMMENT 'Quantité réellement consommée',

    prix_unitaire           DECIMAL(12,2) NOT NULL
                            COMMENT 'Prix unitaire appliqué',

    couverte_par_garantie   BOOLEAN DEFAULT FALSE
                            COMMENT 'Indique si la pièce est prise en charge par la garantie',

    created_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                            COMMENT 'Date de création',

    CONSTRAINT fk_intervention_detail_interventionFOREIGN KEY (intervention_id)
        REFERENCES interventions(id) ON DELETE CASCADE,

    CONSTRAINT fk_intervention_detail_pieceFOREIGN KEY (piece_id)
        REFERENCES pieces(id)
);

ALTER TABLE stock_movements ADD CONSTRAINT fk_stock_intervention
    FOREIGN KEY (intervention_id) REFERENCES interventions(id);


-- ============================================================
-- MODULE 8 : GARANTIES & RECLAMATIONS
-- ============================================================
-- .----------------------------------------------------------
-- Garantie associée à une intervention
-- Une intervention terminée peut bénéficier d'une garantie
-- définie par le garage.
-- .----------------------------------------------------------

CREATE TABLE intervention_garanties (

    id                          SERIAL PRIMARY KEY
                                COMMENT 'Identifiant unique de la garantie',

    intervention_id             INT NOT NULL UNIQUE
                                COMMENT 'Intervention concernée par la garantie',

    duree_garantie_mois         INT
                                COMMENT 'Durée de garantie accordée en mois',

    type_couverture             VARCHAR(20) NOT NULL
                                CHECK ( type_couverture IN ('pieces','main_oeuvre','les_deux'))
                                COMMENT 'Éléments couverts par la garantie',

    date_debut                  DATE
                                COMMENT 'Date de début de validité de la garantie',

    date_expiration             DATE
                                COMMENT 'Date de fin de validité de la garantie',

    created_at                  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                                COMMENT 'Date de création',

    updated_at                  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                                COMMENT 'Dernière modification',

    CONSTRAINT fk_garantie_intervention
        FOREIGN KEY (intervention_id) REFERENCES interventions(id) ON DELETE CASCADE
);
 
-- -------------------------------------------------------------
-- Réclamations de garantie
-- Une réclamation est créée lorsqu'un client signale un problème
-- lié à une intervention précédente.
-- -------------------------------------------------------------

CREATE TABLE reclamations_garanties (

    id                          SERIAL PRIMARY KEY
                                COMMENT 'Identifiant unique de la réclamation',

    garage_id                   INT NOT NULL
                                COMMENT 'Garage chargé d''examiner la garantie',

    user_id                     BIGINT
                                COMMENT 'Utilisateur ayant effectué la réclamation',

    intervention_origine_id    INT NOT NULL
                                COMMENT 'Intervention initialement concernée',

    motif                       TEXT NOT NULL
                                COMMENT 'Description du problème signalé par le client',

    decision                    VARCHAR(20) NOT NULL DEFAULT 'en_attente'
                                CHECK (decision IN ('en_attente','acceptee','refusee'))
                                COMMENT 'Décision prise par le garage',

    couverture                  VARCHAR(20)
                                CHECK (couverture IN ('totale','partielle','refusee'))
                                COMMENT 'Niveau de prise en charge appliqué',

    intervention_resultante_id INT
                                COMMENT 'Nouvelle intervention créée après acceptation',

    motif_refus                 TEXT
                                COMMENT 'Justification en cas de refus de garantie',

    created_at                  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                                COMMENT 'Date de création',

    updated_at                  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                                COMMENT 'Dernière modification',


    CONSTRAINT fk_reclamation_garage
        FOREIGN KEY (garage_id) REFERENCES garages(id) ON DELETE CASCADE,


    CONSTRAINT fk_reclamation_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,


    CONSTRAINT fk_reclamation_intervention_origine
        FOREIGN KEY (intervention_origine_id) REFERENCES interventions(id) ON DELETE CASCADE,


    CONSTRAINT fk_reclamation_intervention_resultante
        FOREIGN KEY (intervention_resultante_id) REFERENCES interventions(id) ON DELETE SET NULL
);
 

ALTER TABLE interventions
    ADD CONSTRAINT fk_interv_garantis FOREIGN KEY (reclamation_garantie_id) REFERENCES reclamations_garanties(id);


-- ============================================================
-- MODULE 9 : FACTURATION, PAIEMENTS, RECOUVREMENT
-- ============================================================

CREATE TABLE factures (
    id                        SERIAL PRIMARY KEY,
    garage_id                 INT NOT NULL REFERENCES garages(id) ON DELETE CASCADE,
    intervention_id           INT NOT NULL REFERENCES interventions(id),
    client_id                 INT REFERENCES clients(id),
    sous_total_pieces         NUMERIC(12,2) DEFAULT 0,
    sous_total_main_oeuvre    NUMERIC(12,2) DEFAULT 0,
    montant_taxes             NUMERIC(12,2) DEFAULT 0,
    montant_total             NUMERIC(12,2) NOT NULL,
    
    statut                    BOOLEAN DEFAULT FALSE,
    date_emission             TIMESTAMP DEFAULT now(),
    numero_recu     VARCHAR(50) UNIQUE NOT NULL,
    date_emission   TIMESTAMP DEFAULT now()
    -- les colonnes numero_recu et date_emission serons modifie quand le client aura payer
    
);

CREATE TABLE facture_details (
    id                SERIAL PRIMARY KEY,
    facture_id        INT NOT NULL REFERENCES factures(id) ON DELETE CASCADE,
    type_ligne        VARCHAR(20) NOT NULL CHECK (type_ligne IN ('piece','main_oeuvre')),
    piece_id          INT REFERENCES pieces(id), 
    quantite          INT DEFAULT 1,
    prix_unitaire     NUMERIC(12,2) NOT NULL,
    montant_ligne     NUMERIC(12,2) NOT NULL
);

CREATE TABLE methode_paiements ( -- moyens de paiement configures par chaque garage
    id           SERIAL PRIMARY KEY,
    garage_id    INT NOT NULL REFERENCES garages(id) ON DELETE CASCADE,
    nom          VARCHAR(50) NOT NULL, -- ex: en ligne, especes, virement...
    actif        BOOLEAN DEFAULT TRUE
);

-- ============================================================
-- MODULE 13 : NOTIFICATIONS
-- ============================================================

CREATE TABLE notifications (
    id                    SERIAL PRIMARY KEY,
    user_id               INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    garage_id             INT REFERENCES garages(id),
    type_notification     VARCHAR(50) NOT NULL, -- ex: nouvelle_demande_rdv, devis_en_attente, facture_impayee...
    titre                 VARCHAR(150),
    message               TEXT NOT NULL,
    lu                    BOOLEAN DEFAULT FALSE,
    envoye_par_email      BOOLEAN DEFAULT FALSE,
    entite_type           VARCHAR(50), -- la table concerne rendez-vous, devis, facture, intervention, warranty_claim...
    entite_id             INT, -- l'identifiant de l'enregistrement concerné par la
    created_at            TIMESTAMP DEFAULT now()
);
 
-- ============================================================
-- MODULE 14 : RAPPORTS & STATISTIQUES 
-- ============================================================
 
-- ============================================================
-- INDEX RECOMMANDES (performance multi-tenant)
-- ============================================================
 
-- Abonnements
CREATE INDEX idx_subscriptions_garage
    ON subscriptions(garage_id);

CREATE INDEX idx_subscriptions_statut
    ON subscriptions(statut);

-- Utilisateurs d'un garage
CREATE INDEX idx_garage_users_garage
    ON garage_users(garage_id);

CREATE INDEX idx_garage_users_user
    ON garage_users(user_id);

-- Véhicules
CREATE INDEX idx_vehicles_user
    ON vehicles(user_id);

-- Rendez-vous
CREATE INDEX idx_rendez_vous_garage
    ON rendez_vous(garage_id, statut);

CREATE INDEX idx_rendez_vous_user
    ON rendez_vous(user_id);

-- Interventions
CREATE INDEX idx_interventions_garage
    ON interventions(garage_id, statut);

CREATE INDEX idx_interventions_user
    ON interventions(user_id);

CREATE INDEX idx_interventions_vehicle
    ON interventions(vehicle_id);

-- Factures clients
CREATE INDEX idx_factures_garage
    ON factures(garage_id, statut);

CREATE INDEX idx_factures_client
    ON factures(client_id);

-- Factures d'abonnement
CREATE INDEX idx_subscription_invoices_garage
    ON subscription_invoices(garage_id, statut);

-- Stock
CREATE INDEX idx_pieces_garage
    ON pieces(garage_id);

CREATE INDEX idx_stock_movements_garage
    ON stock_movements(garage_id);

-- Notifications
CREATE INDEX idx_notifications_user
    ON notifications(user_id, lu);

CREATE INDEX idx_notifications_garage
    ON notifications(garage_id);