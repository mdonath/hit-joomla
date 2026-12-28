<?php

/**
 * Bouwt de installeerbare ZIP's van alle KampInfo-extensies.
 *
 *   php tools/build.php                  alles bouwen in dist/
 *   php tools/build.php com_kampinfo     alleen deze extensie(s)
 *   php tools/build.php pkg_kampinfo     het package, inclusief onderdelen
 *
 * Opties:
 *   --build=123   buildnummer achter de versie
 */

declare(strict_types=1);

const ROOT   = __DIR__ . '/..';
const DIST   = ROOT . '/dist';

// Waar extensies staan; elke map met een manifest is een extensie.
const LOCATIONS = ['libraries/*', 'components/*', 'plugins/*/*', 'modules/*/*', 'templates/*', 'packages/*'];

// Bestanden en mappen die nooit in een ZIP komen (reguliere expressie op het relatieve pad).
const EXCLUDE = '#(^build\.|(^|/)(\.git[^/]*|\.vscode|\.DS_Store|node_modules|vendor|dist|doc|tests|coverage|packages)(/|$)'
    . '|(^|/)package(-lock)?\.json$|\.(spec|max)\.js$|~$)#';

function fail(string $message): never
{
    fwrite(STDERR, "FOUT: $message\n");
    exit(1);
}

/** @return array{0: string, 1: SimpleXMLElement} bestandsnaam en inhoud van het manifest */
function manifest(string $dir): array
{
    foreach (glob("$dir/*.xml") as $file) {
        if (basename($file) === 'build.xml') {
            continue;
        }

        $xml = simplexml_load_file($file);

        if ($xml !== false && $xml->getName() === 'extension') {
            return [basename($file), $xml];
        }
    }

    fail("geen manifest gevonden in $dir");
}

/** Controleert of alles wat het manifest noemt ook echt bestaat. */
function validate(string $dir, SimpleXMLElement $xml): void
{
    $groups = $xml->xpath('//files | //media | //languages');

    foreach ($groups as $group) {
        // De <files> van een package verwijzen naar ZIP's die pas tijdens het bouwen ontstaan.
        if ((string) $xml['type'] === 'package' && $group->getName() === 'files') {
            continue;
        }

        $base = rtrim("$dir/" . $group['folder'], '/');

        foreach ($group->children() as $entry) {
            $path = "$base/" . trim((string) $entry);

            if (!file_exists($path)) {
                fail("het manifest noemt '$path', maar dat bestaat niet");
            }
        }
    }
}

/** @param array<string, string> $extra pad in de ZIP => bestand op schijf */
function zip(string $dir, string $target, array $extra = []): void
{
    $zip = new ZipArchive();

    if ($zip->open($target, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        fail("kan $target niet aanmaken");
    }

    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));

    foreach ($files as $file) {
        $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($dir) + 1));

        if (!preg_match(EXCLUDE, $relative)) {
            $zip->addFile($file->getPathname(), $relative);
        }
    }

    foreach ($extra as $name => $source) {
        $zip->addFile($source, $name);
    }

    if (!$zip->close()) {
        fail("schrijven van $target is mislukt");
    }
}

/** Bouwt één extensie (en bij een package eerst de onderdelen). Geeft het pad van de ZIP terug. */
function build(string $name, array $extensions, string $build): string
{
    static $done = [];

    if (isset($done[$name])) {
        return $done[$name];
    }

    $dir = $extensions[$name] ?? fail("onbekende extensie '$name'. Bekend: " . implode(', ', array_keys($extensions)));

    [, $xml] = manifest($dir);
    validate($dir, $xml);

    $extra = [];

    if ((string) $xml['type'] === 'package') {
        foreach ($xml->files->file as $file) {
            $zipName = (string) $file;
            $source  = build(basename($zipName, '.zip'), $extensions, $build);
            $extra[trim($xml->files['folder'] . "/$zipName", '/')] = $source;
        }
    }

    $version = trim((string) $xml->version) ?: fail("geen <version> in het manifest van $name");

    if ($build !== '') {
        $version .= "-$build";
    }

    $target = DIST . "/$name-{$version}_" . date('Ymd') . '.zip';
    zip($dir, $target, $extra);
    echo 'gebouwd: dist/' . basename($target) . "\n";

    return $done[$name] = $target;
}

$build  = '';
$names  = [];

foreach (array_slice($argv, 1) as $argument) {
    if (str_starts_with($argument, '--build=')) {
        $build = substr($argument, 8);
    } elseif (str_starts_with($argument, '-')) {
        fail("onbekende optie $argument");
    } else {
        $names[] = $argument;
    }
}

$extensions = [];

foreach (LOCATIONS as $location) {
    foreach (glob(ROOT . "/$location", GLOB_ONLYDIR) as $dir) {
        $extensions[basename($dir)] = $dir;
    }
}

// Altijd schoon beginnen, zodat er geen oude versies in dist/ achterblijven.
if (!is_dir(DIST) && !mkdir(DIST)) {
    fail('kan dist/ niet aanmaken');
}

array_map('unlink', glob(DIST . '/*.zip'));

$results = [];

foreach ($names ?: array_keys($extensions) as $name) {
    $results[$name] = build($name, $extensions, $build);
}

