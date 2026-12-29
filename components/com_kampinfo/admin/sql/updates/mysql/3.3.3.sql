DELETE FROM `#__kampinfo_hiticon` WHERE 1=1;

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