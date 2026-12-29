DROP TABLE IF EXISTS `#__kampinfo_hitproject`;
DROP TABLE IF EXISTS `#__kampinfo_hitsite`;
DROP TABLE IF EXISTS `#__kampinfo_hitcamp`;
DROP TABLE IF EXISTS `#__kampinfo_hiticon`;
DROP TABLE IF EXISTS `#__kampinfo_downloads`;

CREATE TABLE `#__kampinfo_hitproject` (
    `id`                                    INT(11)         NOT NULL    AUTO_INCREMENT
,   `jaar`                                  YEAR(4)         NOT NULL
,   `shantiEvenementId`                     INT(5)
,   `loterijStartdatum`                     DATETIME
,   `loterijEinddatum`                      DATETIME
,   `inschrijvingStartdatum`                DATETIME
,   `inschrijvingEinddatum`                 DATETIME
,   `inschrijvingWijzigenTotDatum`          DATETIME
,   `inschrijvingKosteloosAnnulerenDatum`   DATETIME
,   `inschrijvingGeenRestitutieDatum`       DATETIME
,   `inningsdatum`                          DATETIME
,   `vrijdag`                               DATETIME
,   `maandag`                               DATETIME
,   `thema`                                 VARCHAR(255)
,   `ouderkind`                             TEXT
,   `zichtbaarVanaf`                        DATETIME
,   `courantOnlineVanaf`                    DATETIME
,   `courantLink`                           VARCHAR(255)
,   `courantVoorkant`                       VARCHAR(255)
,   `tweedeRondeTekst`                      VARCHAR(255)

,    PRIMARY KEY (`id`)
);

CREATE TABLE `#__kampinfo_hitsite` (
    `id`                                    INT(11)         NOT NULL    AUTO_INCREMENT
,   `asset_id`                              INT(10)         NOT NULL    DEFAULT '0'
,   `hitproject_id`                         INT(11)         NOT NULL
,   `naam`                                  VARCHAR(50)     NOT NULL
,   `projectcode`                           VARCHAR(50)
,   `hitCourantTekst`                       TEXT
,   `contactPersoonNaam`                    VARCHAR(50)
,   `contactPersoonEmail`                   VARCHAR(50)
,   `contactPersoonTelefoon`                VARCHAR(50)
,   `socialmediaFacebook`                   VARCHAR(100)
,   `socialmediaInstagram`                  VARCHAR(100)
,   `akkoordHitPlaats`                      BOOLEAN
,   `published`                             SMALLINT(3)     NOT NULL    DEFAULT '0'
,   `paginaRegio`                           VARCHAR(100)    NULL
,   `paginaTerrein`                         VARCHAR(150)    NULL
,   `paginaTerreinPlaats`                   VARCHAR(100)    NULL
,   `paginaIntro`                           MEDIUMTEXT      NULL
,   `paginaLogo`                            VARCHAR(255)    NULL
,   `paginaLogoLiggend`                     VARCHAR(255)    NULL
,   `paginaHero`                            VARCHAR(255)    NULL
,   `paginaFoto1`                           VARCHAR(255)    NULL
,   `paginaFoto1Alt`                        VARCHAR(150)    NULL
,   `paginaFoto2`                           VARCHAR(255)    NULL
,   `paginaFoto2Alt`                        VARCHAR(150)    NULL
,   `paginaFoto3`                           VARCHAR(255)    NULL
,   `paginaFoto3Alt`                        VARCHAR(150)    NULL
,   `paginaRoute`                           MEDIUMTEXT      NULL
,   `paginaEmail`                           VARCHAR(100)    NULL
,   `paginaEmailLabel`                      VARCHAR(150)    NULL
,   `paginaContact`                         MEDIUMTEXT      NULL
,    PRIMARY KEY (`id`)
);

alter table `#__kampinfo_hitsite`
    add constraint `#__kampinfo_hitsite_project_fk` foreign key (hitproject_id) references `#__kampinfo_hitproject` (id);


CREATE TABLE `#__kampinfo_hitcamp` (
    `id`                                    INT(11)         NOT NULL    AUTO_INCREMENT
,   `asset_id`                              INT(10)         NOT NULL    DEFAULT '0'
,   `hitsite_id`                            INT(11)         NOT NULL
,   `shantiFormuliernummer`                 INT(10)
,   `ouderShantiFormuliernummer`            INT(10)
,   `extraShantiFormuliernummer`            INT(10)
,   `naam`                                  VARCHAR(255)    NOT NULL
,   `geannuleerd`                           BOOLEAN                     DEFAULT 0
,   `isouderkind`                           BOOLEAN
,   `optieAlleenOuderLid`                   BOOLEAN         NULL        DEFAULT 0
,   `startElders`                           BOOLEAN
,   `sublocatie`                            VARCHAR(255)
,   `activiteitengebieden`                  TEXT
,   `titeltekst`                            VARCHAR(255)
,   `startDatumTijd`                        DATETIME
,   `eindDatumTijd`                         DATETIME
,   `deelnamekosten`                        SMALLINT(3)
,   `minimumLeeftijd`                       TINYINT
,   `maximumLeeftijd`                       TINYINT
,   `minimumLeeftijdOuder`                  TINYINT                        DEFAULT 21
,   `maximumLeeftijdOuder`                  TINYINT                        DEFAULT 88
,   `subgroepsamenstellingMinimum`          SMALLINT(2)
,   `subgroepsamenstellingMaximum`          SMALLINT(2)
,   `subgroepsamenstellingExtra`            SMALLINT(1)
,   `icoontjes`                             TEXT
,   `websiteAdres`                          VARCHAR(255)
,   `websiteTekst`                          TEXT
,   `webadresFoto1`                         VARCHAR(255)
,   `webadresFoto2`                         VARCHAR(255)
,   `webadresFoto3`                         VARCHAR(255)
,   `youtube`                               VARCHAR(11)
,   `websiteContactTelefoonnummer`          VARCHAR(255)
,   `websiteContactEmailadres`              VARCHAR(255)
,   `websiteContactpersoon`                 VARCHAR(255)
,   `minimumAantalDeelnemers`               SMALLINT(3)
,   `aantalDeelnemers`                      SMALLINT(3)
,   `gereserveerd`                          SMALLINT(3)
,   `maximumAantalDeelnemers`               SMALLINT(3)
,   `maximumAantalDeelnemersOrigineel`      SMALLINT(3)
,   `minimumAantalSubgroepjes`              SMALLINT(3)
,   `aantalSubgroepen`                      SMALLINT(2)
,   `maximumAantalSubgroepjes`              INT(6)
,   `maximumAantalUitEenGroep`              SMALLINT(3)
,   `margeAantalDagenTeJong`                SMALLINT(3)
,   `margeAantalDagenTeOud`                 SMALLINT(3)
,   `redenAfwijkingMarge`                   VARCHAR(255)
,   `doelstelling`                          TEXT
,   `hitCourantTekst`                       TEXT
,   `helpdeskOpmerkingen`                   TEXT
,   `helpdeskOverschrijdingAantal`          SMALLINT(3)
,   `helpdeskOverschrijdingLeeftijd`        BOOLEAN
,   `helpdeskTeJongMagAantal`               SMALLINT(3)
,   `helpdeskTeOudMagAantal`                SMALLINT(3)
,   `helpdeskContactEmailadres`             VARCHAR(50)
,   `helpdeskContactTelefoonnummer`         VARCHAR(50)
,   `helpdeskContactpersoon`                VARCHAR(50)

,   `akkoordHitKamp`                        BOOLEAN
,   `akkoordHitPlaats`                      BOOLEAN
,   `published`                             SMALLINT(3)     NOT NULL    DEFAULT '0'
,   `publish_up`                            DATETIME        NOT NULL    DEFAULT '0000-00-00 00:00:00'
,   `publish_down`                          DATETIME        NOT NULL    DEFAULT '0000-00-00 00:00:00'
,   PRIMARY KEY (`id`)
);


alter table `#__kampinfo_hitcamp`
    add constraint `#__kampinfo_hitcamp_site_fk` foreign key (hitsite_id) references `#__kampinfo_hitsite` (id);

CREATE TABLE `#__kampinfo_hiticon` (
    `id`                                    INT(11)         NOT NULL    AUTO_INCREMENT
,   `volgorde`                              INT(10)         NOT NULL
,   `bestandsnaam`                          VARCHAR(20)     NOT NULL
,   `tekst`                                 VARCHAR(255)    NOT NULL
,   `uitleg`                                TEXT
,   `soort`                                 CHAR(1)
,   `groep`                                 VARCHAR(50)
,   PRIMARY KEY (`id`)
);

INSERT INTO `#__kampinfo_hiticon` (
    `volgorde`
,    `bestandsnaam`
,    `tekst`
,    `soort`
,    `groep`
) VALUES
     (0, 'vol', 'Het kamp is vol!', 'S', 'kamppagina')
,    (0, 'loterij', 'Het kamp is vol en er moet geloot worden!', 'S', 'kamppagina')
,    (10, 'aantalnacht1', 'Je overnacht 1 keer', 'S', 'overnachten')
,    (10, 'aantalnacht2', 'Je overnacht 2 keer', 'S', 'overnachten')
,    (10, 'aantalnacht3', 'Je overnacht 3 keer', 'S', 'overnachten')
,    (10, 'aantalnacht4', 'Je overnacht 4 keer', 'S', 'overnachten')
,    (20, 'ouderkind', 'Dit is een ouder-kind kamp', 'S', 'inschrijven')

,    (101, 'staand', 'Staand kamp', 'B', 'soort')
,    (102, 'fiets', 'Trekken per fiets', 'B', 'soort')
,    (103, 'hike', 'Trekken met rugzak', 'B', 'soort')
,    (104, 'kano', 'Trekken per kano', 'B', 'soort')
,    (105, 'zeilboot', 'Trekken per boot', 'B', 'soort')
,    (106, 'geenrugz', 'Lopen zonder rugzak', 'B', 'soort')
,    (107, 'hikevr', 'Lopen met een ander voorwerp', 'B', 'soort')
,    (108, 'auto', 'Trekken per auto', 'B', 'soort')
,    (110, 'motor', 'Trekken per motor', 'B', 'soort')
,    (111, 'trein', 'Trekken per trein', 'B', 'soort')
,    (111, 'lucht', 'Je gaat vliegen', 'B', 'soort')

,    (209, '0pers', 'Inschrijven per persoon', 'I', 'inschrijven')
,    (210, 'groepje', 'Inschrijven per groep', 'I', 'inschrijven')
,    (211, 'meiden', 'Inschrijven voor alleen meiden', 'I', 'inschrijven')

,    (311, 'tent', 'Overnachten in een zelfmeegenomen tent', 'O', 'overnachten')
,    (312, 'friet', 'Overnachten in een frietbuil', 'O', 'overnachten')
,    (313, 'nacht', 'Overnachten zonder tent', 'O', 'overnachten')
,    (314, 'tent_opgezet', 'Overnachten in tenten verzorgd door staf', 'O', 'overnachten')
,    (315, 'gebouw', 'Overnachten in gebouw', 'O', 'overnachten')
,    (316, 'bootslaap', 'Overnachten op een boot', 'O', 'overnachten')
,    (317, 'vlotslaap', 'Overnachten op een vlot of drijvend voorwerp ', 'O', 'overnachten')

,    (417, '0km', 'Totale afstand is 0 km', 'A', 'afstand')
,    (418, '5km', 'Totale afstand is 5 km', 'A', 'afstand')
,    (419, '10km', 'Totale afstand is 10 km', 'A', 'afstand')
,    (419, '15km', 'Totale afstand is 15 km', 'A', 'afstand')
,    (420, '20km', 'Totale afstand is 20 km', 'A', 'afstand')
,    (421, '25km', 'Totale afstand is 25 km', 'A', 'afstand')
,    (422, '30km', 'Totale afstand is 30 km', 'A', 'afstand')
,    (423, '35km', 'Totale afstand is 35 km', 'A', 'afstand')
,    (424, '40km', 'Totale afstand is 40 km', 'A', 'afstand')
,    (425, '45km', 'Totale afstand is 45 km', 'A', 'afstand')
,    (426, '50km', 'Totale afstand is 50 km', 'A', 'afstand')
,    (427, '55km', 'Totale afstand is 55 km', 'A', 'afstand')
,    (428, '60km', 'Totale afstand is 60 km', 'A', 'afstand')
,    (429, '65km', 'Totale afstand is 65 km', 'A', 'afstand')
,    (430, '70km', 'Totale afstand is 70 km', 'A', 'afstand')
,    (431, '75km', 'Totale afstand is 75 km', 'A', 'afstand')
,    (432, '80km', 'Totale afstand is 80 km', 'A', 'afstand')
,    (433, '85km', 'Totale afstand is 85 km', 'A', 'afstand')
,    (434, '90km', 'Totale afstand is 90 km', 'A', 'afstand')
,    (435, '100km', 'Totale afstand is 100 km', 'A', 'afstand')
,    (436, '120km', 'Totale afstand is 120 km', 'A', 'afstand')
,    (437, '150km', 'Totale afstand is 150 km', 'A', 'afstand')
,    (450, 'fiets45', 'Afstand per fiets is 45 km', 'A', 'afstand')
,    (451, 'fiets60', 'Afstand per fiets is 60 km', 'A', 'afstand')
,    (460, 'kano10', 'Afstand per kano is 10 km', 'A', 'afstand')
,    (461, 'kano25', 'Afstand per kano is 25 km', 'A', 'afstand')
,    (462, 'kano50', 'Afstand per kano is 50 km', 'A', 'afstand')

,    (540, 'vuur', 'Koken op houtvuur zonder pannen', 'K', 'eten')
,    (541, 'opvuur', 'Koken op houtvuur met pannen', 'K', 'eten')
,    (542, 'gas', 'Koken op gas met pannen', 'K', 'eten')
,    (543, 'stafkookt', 'Gekookt door de staf', 'K', 'eten')

,    (640, 'pios', 'Kennis van pionieren en knopen op eenvoudig niveau ', '?', 'kennis')
,    (641, 'piov', 'Kennis van pionieren en knopen op gevorderd niveau ', '?', 'kennis')
,    (642, 'piogv', 'Kennis van pionieren en knopen op specialistisch niveau ', '?', 'kennis')

,    (645, 'k_ks', 'Kennis van kaart en kompas op eenvoudig niveau', '?', 'kennis')
,    (646, 'k_kv', 'Kennis van kaart en kompas op gevorderd niveau', '?', 'kennis')
,    (647, 'k_kgv', 'Kennis van kaart en kompas op specialistisch niveau', '?', 'kennis')
,    (649, 'insigne', 'Activiteit waarmee een insigne kan worden behaald', '?', 'kennis')

,    (650, 'zwem', 'Zwemdiploma verplicht', '?', 'regels')
,    (651, 'mobieltje', 'Mobieltje meenemen', '?', 'regels')
,    (652, 'geenmobieltje', 'Mobieltjes zijn verboden', '?', 'regels')
,    (653, 'rolstoel', 'Geschikt voor minder validen (rolstoel)', '?', 'inschrijven')
,    (654, 'vraagt', 'Vraagteken Mysterie elementen', '?', 'regels')
,    (655, 'buitenland', 'Buitenland - ID kaart of paspoort verplicht', '?', 'regels')
,    (656, 'idee', 'Hier doe je nieuwe ideeën op en verbeter je je Scoutingtechniek ', '?', 'kennis')

,    (700, 'geenalcohol', 'Er mag geen alcohol worden gedronken', '?', 'regels')
,    (701, 'nietroken', 'Rookvrije HIT ', '?', 'regels')
;

CREATE TABLE `#__kampinfo_downloads` (
    `id`                                    INT(11)     NOT NULL    AUTO_INCREMENT
,   `jaar`                                  YEAR(4)     NOT NULL
,   `soort`                                 VARCHAR(4)  NOT NULL
,   `bijgewerktOp`                          TIMESTAMP   NOT NULL    DEFAULT CURRENT_TIMESTAMP
,   `melding`                               TEXT
,	PRIMARY KEY (`id`)
);
