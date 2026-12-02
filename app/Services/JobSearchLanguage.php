<?php

namespace App\Services;

class JobSearchLanguage
{
    private const WORK_SETUPS = [
        'any-remote' => 'work[ -]+from[ -]+home|work[ -]+at[ -]+home|w\.?\s*f\.?\s*h\.?|remote',
        'hybrid' => 'hybrid',
        'on-site' => 'on[ -]?site|office[ -]+based',
        'field-work' => 'field[ -]+work|field[ -]+based',
    ];

    private const EXPERIENCE_LEVELS = [
        'no-experience' => '(?:no|without) experience(?: required)?|walang experience|walang karanasan',
        'fresh-graduate' => '(?:fresh|recent|new)[ -]+grad(?:uate)?s?|bagong graduate|bagong nagtapos',
        'entry-level' => 'entry[ -]+level|beginner',
        'mid-level' => 'mid[ -]+level',
        'senior-level' => 'senior[ -]+level',
    ];

    /**
     * @return array<string, string>
     */
    public function filters(string $phrase): array
    {
        $phrase = trim(preg_replace('/[?!,;:]+|\.(?=\s|$)/u', ' ', $phrase));
        $phrase = preg_replace('/\s+/u', ' ', $phrase);

        $workSetup = $this->extract($phrase, self::WORK_SETUPS);
        $experience = $this->extract($phrase, self::EXPERIENCE_LEVELS);

        $phrase = trim(preg_replace('/\s+/u', ' ', $phrase));
        $phrase = preg_replace('/^(?:(?:may(?:roon)? |meron )?available (?:(?:po )?ba(?:ng)?(?: na)?|for)|(?:are|is) there(?: (?:anything|any jobs|any openings) available for)?)\b\s*/iu', '', $phrase);
        $phrase = preg_replace('/^(?:(?:please |can you |could you )?(?:find|show|search(?: for)?|look for)(?: me)?|i(?: am|\x27m) looking for|(?:may(?:roon)?|meron)(?: ba(?:ng)?| po)?|(?:puwede|pwede) bang|(?:paki)?hanap(?:in)?(?: mo)?|(?:nag)?hahanap(?: ako)?(?: ng)?)\s+/iu', '', $phrase);
        $phrase = preg_replace('/\b(?:na? open (?:to|for|sa)|open (?:to|for|sa)|good for|suitable for)\b/iu', ' ', $phrase);
        $phrase = preg_replace('/\b(?:mga |any )?(?:jobs|openings|vacancies|positions|opportunities|trabaho)\b|\b(?:job|opening|vacancy|position)(?=\s+(?:in|near|sa|around|for|with|para)\b|\s*$)/iu', ' ', $phrase);
        $phrase = $this->trimConnectors($phrase);

        $location = null;
        if (preg_match('/(?:^|\s)(?:based in|located in|in|near|sa|around)\s+([\p{L}\p{N}][\p{L}\p{N} .\x27-]*)$/iu', $phrase, $match, PREG_OFFSET_CAPTURE)) {
            $location = $this->trimConnectors($match[1][0]);
            $phrase = substr($phrase, 0, $match[0][1]);
        }

        return array_filter([
            'keyword' => $this->trimConnectors($phrase),
            'location' => $location,
            'work_setup' => $workSetup,
            'experience_level' => $experience,
        ], static fn ($value) => $value !== null && $value !== '');
    }

    private function extract(string &$phrase, array $aliases): ?string
    {
        $patterns = [];
        foreach ($aliases as $slug => $pattern) {
            $group = str_replace('-', '_', $slug);
            $patterns[] = "(?<{$group}>{$pattern})";
        }

        $filter = null;
        $phrase = preg_replace_callback('/\b(?:'.implode('|', $patterns).')\b/iu', function (array $match) use (&$filter, $aliases) {
            foreach ($aliases as $slug => $pattern) {
                if (!empty($match[str_replace('-', '_', $slug)])) {
                    $filter ??= $slug;
                    break;
                }
            }

            return ' ';
        }, $phrase);

        return $filter;
    }

    private function trimConnectors(string $phrase): string
    {
        $phrase = trim(preg_replace('/\s+/u', ' ', $phrase));
        $phrase = preg_replace('/^(?:(?:ba|bang|po|ako|ng|na|mga|any|some|a|an|the)(?:\s+|$))+/iu', '', $phrase);

        return trim(preg_replace('/(?:^|\s)(?:(?:para sa|with|and|or|at|for|to|ng|na|na may|na pang|pang|ba|bang|po)\b\s*)+$/iu', '', $phrase));
    }
}
