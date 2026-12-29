<?php

/**
 * @package     mod_hitvacatures
 * @copyright   (C) 2026 HIT Scouting Nederland
 * @license     GNU General Public License version 2 or later
 */

namespace HITScoutingNL\Module\HitVacatures\Site\Helper;

use Joomla\CMS\Cache\CacheControllerFactoryInterface;
use Joomla\CMS\Cache\Controller\OutputController;
use Joomla\CMS\Date\Date;
use Joomla\CMS\Factory;
use Joomla\CMS\Http\Http;
use Joomla\CMS\Http\HttpFactory;
use Joomla\CMS\Log\Log;
use Joomla\Registry\Registry;

\defined('_JEXEC') or die;

/**
 * Haalt de HIT-vacatures op uit de vacaturebank van Scouting Nederland (scouting-hrm API).
 *
 * - Ophalen gebeurt op de server, niet in de browser van de bezoeker.
 * - Resultaat wordt gecachet (standaard 15 min), los van de globale Joomla-cache-instelling.
 * - Valt de API weg, dan tonen we de laatste goede lijst (maximaal een week oud).
 */
final class VacaturesHelper
{
    public const NATIONAL = 'Landelijk';

    private const DEFAULT_API     = 'https://vrijwilligers.scouting.nl/wp-json/scouting-hrm/v1/';
    private const VACANCY_SITE    = '#^https://vrijwilligers\.scouting\.nl/#';
    private const TIMEZONE        = 'Europe/Amsterdam';
    private const BACKUP_MINUTES  = 10080;
    private const HTTP_TIMEOUT    = 10;
    private const DAY             = 86400;

    /**
     * @return array{
     *   error: bool,
     *   items: list<array{title:string, tagline:string, url:string, place:string, search:string,
     *                     published:int, deadline:?int, deadlineLabel:?string, daysLeft:?int,
     *                     isNew:bool, isSoon:bool}>,
     *   places: array<string,int>
     * }
     */
    public function getVacatures(Registry $params): array
    {
        $raw = $this->load($params);

        if ($raw === null) {
            return ['error' => true, 'items' => [], 'places' => []];
        }

        $items  = $this->normalise($raw, $params);
        $places = array_count_values(array_column($items, 'place'));
        uksort($places, [self::class, 'comparePlaces']);

        return ['error' => false, 'items' => $items, 'places' => $places];
    }

    /** "Landelijk" eerst, daarna alfabetisch. */
    public static function comparePlaces(string $a, string $b): int
    {
        return match (true) {
            $a === $b             => 0,
            $a === self::NATIONAL => -1,
            $b === self::NATIONAL => 1,
            default               => strcoll($a, $b),
        };
    }

    // ---------------------------------------------------------------- ophalen + cache

    /** @return array{places: list<string>, items: list<array>}|null */
    private function load(Registry $params): ?array
    {
        $api = rtrim((string) $params->get('api_url', self::DEFAULT_API), '/') . '/';
        $org = trim((string) $params->get('organisation', 'HIT'));
        $key = md5($api . '|' . $org);
        // Backup alleen per organisatie: ook na een gewijzigd API-adres is er dan iets te tonen.
        $backupKey = md5($org);

        $fresh  = $this->cache('mod_hitvacatures', max(1, (int) $params->get('cache_minutes', 15)));
        $backup = $this->cache('mod_hitvacatures_backup', self::BACKUP_MINUTES);

        if (($data = $this->decode($fresh->get($key))) !== null) {
            return $data;
        }

        try {
            $data = $this->fetch($api, $org);
        } catch (\Throwable $e) {
            $this->log($e->getMessage());

            $data = $this->decode($backup->get($backupKey));

            if ($data !== null) {
                // Niet bij elke paginaweergave opnieuw de (kapotte) API proberen.
                $fresh->store(json_encode($data), $key);
            }

            return $data;
        }

        $json = json_encode($data);
        $fresh->store($json, $key);
        $backup->store($json, $backupKey);

        return $data;
    }

    /** Schrijft naar administrator/logs/mod_hitvacatures.php. */
    private function log(string $message): void
    {
        static $registered = false;

        if (!$registered) {
            Log::addLogger(['text_file' => 'mod_hitvacatures.php'], Log::ALL, ['mod_hitvacatures']);
            $registered = true;
        }

        Log::add($message, Log::WARNING, 'mod_hitvacatures');
    }

    private function cache(string $group, int $minutes): OutputController
    {
        return Factory::getContainer()
            ->get(CacheControllerFactoryInterface::class)
            ->createCacheController('output', [
                'defaultgroup' => $group,
                'lifetime'     => $minutes,
                'caching'      => true, // ook als de globale cache uit staat
            ]);
    }

    private function decode(mixed $cached): ?array
    {
        if (!\is_string($cached) || $cached === '') {
            return null;
        }

        $data = json_decode($cached, true);

        return \is_array($data) ? $data : null;
    }

    /** @return array{places: list<string>, items: list<array>} */
    private function fetch(string $api, string $org): array
    {
        $http = HttpFactory::getHttp();

        $orgs = $this->getJson($http, $api . 'organisations?' . http_build_query(['search' => $org, 'per_page' => 100]));

        // "HIT" zelf plus "HIT Dwingeloo", "HIT Nijmegen", ...
        $hit = array_values(array_filter(
            $orgs['data'] ?? [],
            static fn(array $o): bool => ($o['name'] ?? '') === $org || str_starts_with($o['name'] ?? '', $org . ' ')
        ));

        $items = [];

        foreach ($hit as $o) {
            $list  = $this->getJson($http, $api . 'vacancies?' . http_build_query(['per_page' => 100, 'organisation_id' => $o['id']]));
            $items = array_merge($items, $list['data'] ?? []);
        }

        $places = array_values(array_filter(array_map(
            static fn(array $o): string => trim(substr($o['name'], \strlen($org))),
            $hit
        )));

        return ['org' => $org, 'places' => $places, 'items' => $items];
    }

    private function getJson(Http $http, string $url): array
    {
        $response = $http->get($url, ['Accept' => 'application/json'], self::HTTP_TIMEOUT);

        if ($response->getStatusCode() !== 200) {
            throw new \RuntimeException(sprintf('HTTP %d voor %s', $response->getStatusCode(), $url));
        }

        $json = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);

        if (!\is_array($json)) {
            throw new \UnexpectedValueException('Onverwacht antwoord van ' . $url);
        }

        return $json;
    }

    // ---------------------------------------------------------------- opschonen

    private function normalise(array $raw, Registry $params): array
    {
        $tz       = new \DateTimeZone(self::TIMEZONE);
        $now      = time();
        $newDays  = (int) $params->get('new_days', 7);
        $soonDays = (int) $params->get('soon_days', 14);
        $org      = (string) ($raw['org'] ?? 'HIT');
        $places   = $raw['places'] ?? [];
        $seen     = [];
        $items    = [];

        foreach ($raw['items'] ?? [] as $v) {
            $id  = (string) ($v['id'] ?? '');
            $url = (string) ($v['url'] ?? '');

            if (($v['status'] ?? '') !== 'published' || isset($seen[$id]) || !preg_match(self::VACANCY_SITE, $url)) {
                continue;
            }

            $deadline = $this->timestamp($v['apply_before_date'] ?? null, $tz);

            // Deadline voorbij (de dag zelf telt nog mee), maar nog niet offline gehaald.
            if ($deadline !== null && $deadline + self::DAY < $now) {
                continue;
            }

            $seen[$id] = true;
            $title     = trim((string) ($v['title'] ?? ''));
            $tagline   = trim((string) ($v['tagline'] ?? ''));
            $place     = $this->placeOf((string) ($v['organisation'] ?? ''), $title, $org, $places);
            $published = $this->timestamp($v['published_at'] ?? null, $tz) ?? 0;
            $daysLeft  = $deadline === null ? null : (int) ceil(($deadline - $now) / self::DAY);

            $items[] = [
                'title'         => $title,
                'tagline'       => $tagline,
                'url'           => $url,
                'place'         => $place,
                'search'        => mb_strtolower($title . ' ' . $tagline . ' ' . $place),
                'published'     => $published,
                'deadline'      => $deadline,
                'deadlineLabel' => $deadline === null ? null : mb_strtolower((new Date('@' . $deadline))->setTimezone($tz)->format('j M', true)),
                'daysLeft'      => $daysLeft,
                'isNew'         => $now - $published < $newDays * self::DAY,
                'isSoon'        => $daysLeft !== null && $daysLeft <= $soonDays,
            ];
        }

        // Standaard: nieuwste eerst. De template groepeert/sorteert verder.
        usort($items, static fn(array $a, array $b): int => $b['published'] <=> $a['published']);

        return $items;
    }

    /** De meeste vacatures hangen onder "HIT" zelf met de plaats in de titel. */
    private function placeOf(string $organisation, string $title, string $org, array $places): string
    {
        $own = trim(substr($organisation, \strlen($org)));

        if (str_starts_with($organisation, $org) && $own !== '') {
            return $own;
        }

        foreach ($places as $place) {
            if (preg_match('/\b' . preg_quote($place, '/') . '\b/iu', $title)) {
                return $place;
            }
        }

        return self::NATIONAL;
    }

    private function timestamp(?string $value, \DateTimeZone $tz): ?int
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        try {
            return (new \DateTimeImmutable($value, $tz))->getTimestamp();
        } catch (\Exception) {
            return null;
        }
    }
}
