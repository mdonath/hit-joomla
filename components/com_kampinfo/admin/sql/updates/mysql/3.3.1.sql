ALTER TABLE `#__kampinfo_hitsite`
  ADD COLUMN `paginaRegio`         VARCHAR(100) NULL
, ADD COLUMN `paginaTerrein`       VARCHAR(150) NULL
, ADD COLUMN `paginaTerreinPlaats` VARCHAR(100) NULL
, ADD COLUMN `paginaIntro`         MEDIUMTEXT   NULL
, ADD COLUMN `paginaLogo`          VARCHAR(255) NULL
, ADD COLUMN `paginaLogoLiggend`   VARCHAR(255) NULL
, ADD COLUMN `paginaHero`          VARCHAR(255) NULL
, ADD COLUMN `paginaFoto1`         VARCHAR(255) NULL
, ADD COLUMN `paginaFoto1Alt`      VARCHAR(150) NULL
, ADD COLUMN `paginaFoto2`         VARCHAR(255) NULL
, ADD COLUMN `paginaFoto2Alt`      VARCHAR(150) NULL
, ADD COLUMN `paginaFoto3`         VARCHAR(255) NULL
, ADD COLUMN `paginaFoto3Alt`      VARCHAR(150) NULL
, ADD COLUMN `paginaRoute`         MEDIUMTEXT   NULL
, ADD COLUMN `paginaEmail`         VARCHAR(100) NULL
, ADD COLUMN `paginaEmailLabel`    VARCHAR(150) NULL
, ADD COLUMN `paginaContact`       MEDIUMTEXT   NULL
;