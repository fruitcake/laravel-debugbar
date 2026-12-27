# Changelog

## v4.4.6 - 2026-12-27

### What's Changed

* Fix dead Twig docs link in usage docs by @Solimansorks in https://github.com/fruitcake/laravel-debugbar/pull/2106
* Fix typos in comments by @JayPokale in https://github.com/fruitcake/laravel-debugbar/pull/2113
* Remove unmatched phpstan ignore in RequestCollector by @clfer in https://github.com/fruitcake/laravel-debugbar/pull/2110
* Use --no-blocking only for the Laravel 11 CI jobs by @clfer in https://github.com/fruitcake/laravel-debugbar/pull/2111
* Wait for the Livewire request in LivewireBrowserTest::testLivewireCollectsView by @clfer in https://github.com/fruitcake/laravel-debugbar/pull/2109
* Fix typos in documentation by @hamidzr in https://github.com/fruitcake/laravel-debugbar/pull/2108
* Keep IPv4-mapped LAN addresses out of the default storage.open check by @eastagile-tracker in https://github.com/fruitcake/laravel-debugbar/pull/2107
* Store failed queue jobs before the next job starts by @lazerg in https://github.com/fruitcake/laravel-debugbar/pull/2105
* Fix job class resolution for Laravel 11 compatibility by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2117
* Upgrade old error handling code, by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2116
* Update VarDumper handler to include missing label parameter by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2115
* Refactor debug toolbar methods for clarity by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2118
* Fix nested props and page link in the Inertia tab by @skybleak333 in https://github.com/fruitcake/laravel-debugbar/pull/2123
* Don't load large HTTP client responses into memory by @skybleak333 in https://github.com/fruitcake/laravel-debugbar/pull/2124
* Reset the Gate, AI and Clockwork collectors between requests by @skybleak333 in https://github.com/fruitcake/laravel-debugbar/pull/2122
* Add shouldBeStrict toggle to Models tab by @rabbybubun in https://github.com/fruitcake/laravel-debugbar/pull/2121
* Count failed queries in the query totals by @farisbasha in https://github.com/fruitcake/laravel-debugbar/pull/2120
* Read the log level from the entry header in LogsCollector by @manch1915 in https://github.com/fruitcake/laravel-debugbar/pull/2119
* Remove laravel/pint, laravel/pao, and laravel/pail by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2125
* Fix memory reset_peak option being ignored by @monlex13 in https://github.com/fruitcake/laravel-debugbar/pull/2134
* Format route action values so unit enum group attributes keep the dataset valid by @clean99 in https://github.com/fruitcake/laravel-debugbar/pull/2132
* Show laravel.log in the Logs tab when no file is configured by @clean99 in https://github.com/fruitcake/laravel-debugbar/pull/2131
* Keep query counts stable across repeated collections by @TosunDebug in https://github.com/fruitcake/laravel-debugbar/pull/2127
* Link the called Livewire action in the Route and Request tabs by @farisbasha in https://github.com/fruitcake/laravel-debugbar/pull/2126
* Bump minimatch, eslint, @typescript-eslint/eslint-plugin, @typescript-eslint/parser, @typescript-eslint/utils and @typescript-eslint/typescript-estree by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2114
* Fix query soft and hard limits set to null being ignored by @clean99 in https://github.com/fruitcake/laravel-debugbar/pull/2135
* Handle array and object messages in QueryCollector::addMessage by @imabbas8 in https://github.com/fruitcake/laravel-debugbar/pull/2139
* Show failed queries from included views in the Queries tab by @clean99 in https://github.com/fruitcake/laravel-debugbar/pull/2130
* Do not inject on compressed responses by @jnoordsij in https://github.com/fruitcake/laravel-debugbar/pull/2129
* Skip transaction events while Debugbar is disabled by @imabbas8 in https://github.com/fruitcake/laravel-debugbar/pull/2138
* Don't store an empty context for unlabeled captured dumps by @clean99 in https://github.com/fruitcake/laravel-debugbar/pull/2136
* Bump postcss-selector-parser from 7.1.6 to 7.2.1 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2128
* Bump cross-spawn from 7.0.6 to 7.1.2 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2112
* Test on PHP 8.6 by @jnoordsij in https://github.com/fruitcake/laravel-debugbar/pull/2091
* Check storage access per request by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2140
* Pass the original file to the previous error handler by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2148
* Do not serialize cache values when they are not collected by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2147
* Stop parsing the backtrace when enough sources are found by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2146
* Apply the strict mode toggle for each Octane request by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2145
* Fix config options that did not have the expected effect by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2144
* Do not offer to run SELECT queries that modify data by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2142
* Mask more credentials in the Clockwork and config data by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2141
* Accept string values from the .env in the config by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2143

### New Contributors

* @Solimansorks made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2106
* @JayPokale made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2113
* @clfer made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2110
* @hamidzr made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2108
* @eastagile-tracker made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2107
* @skybleak333 made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2123
* @rabbybubun made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2121
* @farisbasha made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2120
* @manch1915 made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2119
* @monlex13 made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2134
* @clean99 made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2132
* @TosunDebug made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2127
* @imabbas8 made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2139

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.4.5...v4.4.6

## v4.4.5 - 2026-10-28

### What's Changed

* Improve error handling for cache deletion by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2092
* Fix wildcard branch pattern in livewire-tests.yml by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2095
* Bump postcss-selector-parser from 7.1.4 to 7.1.6 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2096
* Remove laravel/ai from dev dependencies on livewire, bump actions by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2099
* Bump brace-expansion from 5.0.8 to 5.0.12 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2097
* Bump source-map-js from 1.2.1 to 1.2.2 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2098
* Fix livewire3 components by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2102

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.4.4...v4.4.5

## v4.4.4 - 2026-09-24

### What's Changed

* Bump @humanfs/node from 0.16.7 to 0.16.8 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2084
* Flatten ViewErrorBag/MessageBag with a caster so messages survive max_depth by @AdilAzhariOmsan in https://github.com/fruitcake/laravel-debugbar/pull/2085
* Clarify wording about local ips, tweak ipv6 check by @barryvdh and @SecFathy in https://github.com/fruitcake/laravel-debugbar/pull/2087
* Fix encoded route params by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2089
* Fix AI collector compatibility with Laravel AI 1.x token usage by @olivermbs in https://github.com/fruitcake/laravel-debugbar/pull/2086
* Allow laravel/ai 0.9-0.11 and test 0.11 in CI by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2090
* Format session vars by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2088

### New Contributors

* @AdilAzhariOmsan made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2085
* @olivermbs made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2086
* @SecFathy made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2087
  **Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.4.3...v4.4.4

## v4.4.3 - 2026-09-01

### What's Changed

* Bring back view measuring by @sysdev34-wq in https://github.com/fruitcake/laravel-debugbar/pull/2058
* Add waitForText for API ping in Debugbar test by @sysdev34-wq in https://github.com/fruitcake/laravel-debugbar/pull/2079
* Update backtrace handling in DatabaseCollectorProvider by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2080
* Stringify all model arguments in GateCollector by @lazerg in https://github.com/fruitcake/laravel-debugbar/pull/2082

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.4.2...v4.4.3

## v4.4.2 - 2026-08-20

### New

`php artisan debugbar:install-skill` command to install skills when not using Laravel Boost

### What's Changed

* Link Livewire single- and multi-file components to their source by @hugomyb in https://github.com/fruitcake/laravel-debugbar/pull/2076
* Bump postcss from 8.5.15 to 8.5.25 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2072
* Allow explain queries with comments at the beginning by @sysdev34-wq in https://github.com/fruitcake/laravel-debugbar/pull/2075
* Bump esbuild from 0.27.2 to 0.28.1 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2057
* Update skills by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2077

### New Contributors

* @hugomyb made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2076
* @sysdev34-wq made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2075

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.4.1...v4.4.2

## v4.4.1 - 2026-08-04

### What's Changed

* Fix font size on query explain/rerun select by @ssw1cblarrion in https://github.com/fruitcake/laravel-debugbar/pull/2065
* Fix font size on query explain/rerun popup table by @ssw1cblarrion in https://github.com/fruitcake/laravel-debugbar/pull/2066
* Fix truncated nested Inertia props by @amrachraf6699 in https://github.com/fruitcake/laravel-debugbar/pull/2068
* Add error handling for IP check in LaravelDebugbar by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2071
* Bump brace-expansion, @antfu/eslint-config and eslint by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2069
* Return false when the client IP check fails in isStorageOpen by @lazerg in https://github.com/fruitcake/laravel-debugbar/pull/2074

### New Contributors

* @amrachraf6699 made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2068

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.4.0...v4.4.1

## v4.4.0 - 2026-07-04

### Highlights:

- New AI tab is enabled by default, when laravel/ai is installed
- Set `DEBUGBAR_CAPTURE_STREAMED=true` to capture streamed responses when they finish

### What's Changed

* Fix method naming in debugbar usage examples by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2052
* Add collector name to events on TimeCollectorProvider by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2054
* Bump js-yaml from 4.1.1 to 4.3.0 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2059
* Feature/add ai collector by @NielsSmits1 in https://github.com/fruitcake/laravel-debugbar/pull/2061
* Feat capture streaming by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2062
* Allow non-string messages in QueryCollector::addMessage by @lazerg in https://github.com/fruitcake/laravel-debugbar/pull/2060
* Resolve component name instead of verifying snapshot by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2064

### New Contributors

* @NielsSmits1 made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2061
* @lazerg made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2060

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.3.0...v4.4.0

## v4.3.0 - 2026-06-04

Debugbar now detects the CSP nonce when using Vite CSP or Spatie CSP

### What's Changed

* Add better context to measure in timeline by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2034
* Remove v4 beta mention from README by @jnoordsij in https://github.com/fruitcake/laravel-debugbar/pull/2038
* Improve readability of the cache listing by @ssw1cblarrion in https://github.com/fruitcake/laravel-debugbar/pull/2035
* Simplify explain option on config by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1998
* Fix description for `debugbar:get` command by @OussamaMater in https://github.com/fruitcake/laravel-debugbar/pull/2039
* Get event hash before changing the array to get the start time by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2040
* Disable audit block for insecure packages on integration tests by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2045
* Integrate Vite CSP nonce into LaravelDebugbar by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2044
* Update Composer configuration in integration tests by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2047
* Delay, detect and reset CSP by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2048
* Bump postcss from 8.5.6 to 8.5.15 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2046
* migrate phpunit by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2049
* Fix helpers docs by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2050

### New Contributors

* @OussamaMater made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2039

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.2.8...v4.3.0

## v4.2.8 - 2026-04-22

### What's Changed

* fix: allow Debugbar to load with strict form request validation enabled by @fadez in https://github.com/fruitcake/laravel-debugbar/pull/2032

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.2.7...v4.2.8

## v4.2.7 - 2026-04-20

### What's Changed

* Avoid hash mismatch on query explain/result by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2030
* Tweak formatting queries by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2031

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.2.6...v4.2.7

## v4.2.6 - 2026-04-10

### What's Changed

* Allow Debugbar to be forced to enable on production by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2026
* Enhance storage open check with additional config by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2027

Adds a flag `DEBUGBAR_FORCE_ALLOW_ENABLE=true` to boot debugbar on production/non-debug modes, for special cases.

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.2.5...v4.2.6

## v4.2.5 - 2026-04-08

### What's Changed

* Bump lodash from 4.17.23 to 4.18.1 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2021
* Fix broken links in README by @fadez in https://github.com/fruitcake/laravel-debugbar/pull/2022
* Bump version, update tests by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2024
* feat: add editor links to SQL query backtrace entries by @shaffe-fr in https://github.com/fruitcake/laravel-debugbar/pull/2020

### New Contributors

* @fadez made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2022
* @shaffe-fr made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2020

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.2.4...v4.2.5

## v4.2.4 - 2026-04-04

### What's Changed

* Use upstream ReverseFormatter to create Data object for CLI in https://github.com/fruitcake/laravel-debugbar/commit/c6d6766f34c66a3bf823dc044666054f2d5eee61

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.2.3...v4.2.4

## v4.2.3 - 2026-04-03

### What's Changed

* Fix custom types support on QueryCollector addMessage by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2017
* \[RequestCollector\] Format middleware var by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2019

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.2.2...v4.2.3

## v4.2.2 - 2026-04-01

### What's Changed

* Add debug for failed queries by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2014
* Use exception handler to get exceptions by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2015
* Move guideline to skill by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2016

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.2.1...v4.2.2

## v4.2.1 - 2026-03-30

### What's Changed

* Filter on issues + better summaries by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2012
* Add CLI tests by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2013

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.2.0...v4.2.1

## v4.2.0 - 2026-03-29

### Laravel Boost Skils

This releases adds a skill for Laravel Boost. You can install it by re-running boost:install. This allows your agent to drill down on data from previous requests.

### What's Changed

* Fix octane docs by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2000
* fix: InertiaCollector duplicate page on XHR. by @Karagiannidis in https://github.com/fruitcake/laravel-debugbar/pull/2003
* Bump flatted from 3.3.3 to 3.4.2 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2004
* Add exception and logs handling in Clockwork by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2002
* Fix clockwork support by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2001
* Add model filename to query statement output by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/2006
* Bump picomatch from 4.0.3 to 4.0.4 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/2007
* Custom type on QueryCollector messages by @ssw1cblarrion in https://github.com/fruitcake/laravel-debugbar/pull/2009
* Add find/get storage commands + Boost skill by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2010
* Add query cli command + skill by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/2011

### New Contributors

* @Karagiannidis made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/2003

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.1.3...v4.2.0

## v4.1.3 - 2026-03-09

### What's Changed

* Optin query result by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1997

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.1.2...v4.1.3

## v4.1.2 - 2026-03-09

### What's Changed

* Fix sqlite and tweak results by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1996

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.1.1...v4.1.2

## v4.1.1 - 2026-03-08

### What's Changed

* Catch serialization errors when populating cache stats by @miken32 in https://github.com/fruitcake/laravel-debugbar/pull/1993
* Fix booting on console by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1995
* Add some tests for closures in cache by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1994

### New Contributors

* @miken32 made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1993

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.1.0...v4.1.1

## v4.1.0 - 2026-03-07

### Biggest changes

- Use JsonVardumper for smaller + more detailed depths
- Add option to re-query and show results for SELECT queries
- Popup query/explain results
- Stricter checks for production env / non-debug mode, early exit

### What's Changed

* Fix CSS typo: `border-botton` → `border-bottom` by @Copilot in https://github.com/fruitcake/laravel-debugbar/pull/1975
* Bump minimatch by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/1973
* Cast database name to string in QueryCollector for null values by @b8ne in https://github.com/fruitcake/laravel-debugbar/pull/1979
* Check privateIp instead of localhost range by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1977
* Fix typo on comment by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1978
* Add button to show query results by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1976
* Check for json formatter by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1980
* Add masked keys to ConfigCollector by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1981
* Include cached items info on laravel tooltip by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1982
* Only allow explain etc on local ip by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1983
* use json formatter by default by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1984
* Tweak open storage / query explain checks by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1985
* Easy collector getter from `debugbar()` helper by @ssw1cblarrion in https://github.com/fruitcake/laravel-debugbar/pull/1989
* \[QueryCollector\] Support file info on addMessage method by @ssw1cblarrion in https://github.com/fruitcake/laravel-debugbar/pull/1988
* Use highlight on popup title for query result/explain by @parallels999 in https://github.com/fruitcake/laravel-debugbar/pull/1986
* Quick fixes by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1990
* Tweak boot check by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1991
* Tweak controllers by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1992

### New Contributors

* @Copilot made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1975
* @b8ne made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1979
* @ssw1cblarrion made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1989

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.0.10...v4.1.0

## v4.0.10 - 2026-02-26

### What's Changed

* Cast LARAVEL_START const to float by @daniser in https://github.com/fruitcake/laravel-debugbar/pull/1968
* Laravel 13.x Compatibility by @laravel-shift in https://github.com/fruitcake/laravel-debugbar/pull/1969
* GateCollector backtrace need more steps by @angeljqv in https://github.com/fruitcake/laravel-debugbar/pull/1972
* Support custom messages on QueryCollector by @angeljqv in https://github.com/fruitcake/laravel-debugbar/pull/1970
* Use upstream collect by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1960

### New Contributors

* @daniser made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1968
* @laravel-shift made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1969

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.0.9...v4.0.10

## v4.0.9 - 2026-02-17

### What's Changed

* Check mail is started by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1967

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.0.8...v4.0.9

## v4.0.8 - 2026-02-14

### What's Changed

* Use message id instead of subject for mail collector by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1965

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.0.7...v4.0.8

## v4.0.7 - 2026-02-06

### What's Changed

* chore: replace deprecated Request::get() with Request::input() by @calebdw in https://github.com/fruitcake/laravel-debugbar/pull/1957
* Fix utf-8 encoding by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1959

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.0.6...v4.0.7

## v4.0.6 - 2026-02-04

### What's Changed

* Use Dispatcher contract by @bytestream in https://github.com/fruitcake/laravel-debugbar/pull/1954
* fix: urlencode cache key by @calebdw in https://github.com/fruitcake/laravel-debugbar/pull/1955
* Handle missing bindings in SQL formatting by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1956

### New Contributors

* @bytestream made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1954
* @calebdw made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1955

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.0.5...v4.0.6

## v4.0.5 - 2026-01-29

### What's Changed

* Show params table for explain button by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1949
* Change bindings return value on limited by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1948
* use GateEvaluated event by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1951
* Fix livewire deprecations errors by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1952

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.0.4...v4.0.5

## v4.0.4 - 2026-01-29

### What's Changed

* Bump workflows actions by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1946
* Allow ability parameter to accept integer type by @jeffersongoncalves in https://github.com/fruitcake/laravel-debugbar/pull/1947

### New Contributors

* @jeffersongoncalves made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1947

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.0.3...v4.0.4

## v4.0.3 - 2026-01-26

### What's Changed

* Remove find cache in favor of upstream optimization by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1939
* Update onCacheEvent to accept multiple event types by @Yahav in https://github.com/fruitcake/laravel-debugbar/pull/1943
* Fix cache collector route by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1944

### New Contributors

* @Yahav made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1943

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.0.2...v4.0.3

## v4.0.2 - 2026-01-24

### What's Changed

* Fix Auth Collector by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1937
* Fix session collector by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1938

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.0.1...v4.0.2

## v4.0.1 - 2026-01-24

### What's Changed

* Fix explain table css on queries widget by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1929
* Check if Telescope is recording by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1931
* Update namespaces in readme by @sajjadhossainshohag in https://github.com/fruitcake/laravel-debugbar/pull/1932
* Add backtrace path by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1933
* Update vendor name, fix release notes by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1934
* Add link class by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1935
* Collected jobs from queue by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1936

### New Contributors

* @sajjadhossainshohag made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1932

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v4.0.0...v4.0.1

## v4.0.0 - 2026-01-23

### Laravel Debugbar 4.0

### Release notes

See https://fruitcake.nl/blog/laravel-debugbar-v4-release for the biggest changes.

This brings the updates from php-debugbar 3.x to Laravel Debugbar. See https://github.com/php-debugbar/php-debugbar/releases/tag/v3.0.0 for the upstream changes to php-debugbar.

### Updating

The name has changed, so remove the old package first:

`composer remove barryvdh/laravel-debugbar --dev --no-scripts`

Then install the new package

`composer require fruitcake/laravel-debugbar --with-dependencies`

Check the https://github.com/fruitcake/laravel-debugbar/blob/master/UPGRADE.md for any changes.

### All Changes

* Prepare for Debugbar 3.x by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1828
* Fix 4.x queries by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1832
* Remove deprecations, tweak default config by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1833
* Always render widget in footer by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1834
* Fix null handling quoting in emulateQuote\[QueryCollector\] by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1835
* Update workflows / tools, add static analyses, fix some errors by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1836
* Revert event config by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1837
* Remove socket storage by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1839
* Remove Lumen support by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1838
* Remove icon by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1840
* Fix phpstan by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1841
* Remove PDO extension by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1842
* Extend base sql widget by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1843
* Fix shell quotes in README by @szepeviktor in https://github.com/fruitcake/laravel-debugbar/pull/1264
* refactor: improve routes formats by @jbidad in https://github.com/fruitcake/laravel-debugbar/pull/1392
* remove copy and hints by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1844
* Check response for avoid inject debugbar on json ajax by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1558
* Show estimate of cache byte usage by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1764
* Check string by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1845
* Use original background by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1847
* Add DataProviders for easier maintenance by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1846
* Feat custom collectors by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1848
* Tweak config by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1849
* Feat phpdebugbar symfony by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1850
* Improve Livewire collection and view detection for components by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1853
* Builds docs from source by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1854
* Fix default for excluded events by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1856
* Remove icon overrides by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1857
* Restore Mail collector timeline by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1858
* Add HTTP client collector by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1859
* Add http client to docs by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1860
* Update JavascriptRenderer for upstream changes by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1861
* Simplify Asset Renderer by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1862
* Bring back logs collector by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1863
* Use message context for gate and logs by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1866
* Updates tests for new beta by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1867
* Reduce styling overrides by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1864
* Use symfony-bridge by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1868
* Set livewire sentence by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1869
* Fix timeline by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1871
* Fix storage by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1872
* Seperate listeners from data in events by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1873
* Add casters for heavy objects by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1874
* Fix tests by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1876
* TWeak livewire properties by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1877
* Move namespace to Fruitcake\\LaravelDebugbar by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1875
* Replace old package name by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1878
* Fix explain option access in DatabaseCollectorProvider by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1879
* Update .gitattributes by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1881
* Stricter types by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1884
* Add docs directory to export-ignore in .gitattributes by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1883
* Cleanup by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1885
* Fix docs tests by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1886
* Fix cache widget by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1887
* Fix checkVersion accessibility by @angeljqv in https://github.com/fruitcake/laravel-debugbar/pull/1889
* Check signature by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1888
* Add Inertia collector by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1890
* Improve storage scan by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1891
* Use upstream file storage and request generator by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1892
* Optimize livewire by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1893
* Test Livewire 2/3/4 by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1894
* Reset interfaces on Octane request, use current config by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1895
* Separate the debugbar from the application load(TimeCollector) by @erikn69 in https://github.com/fruitcake/laravel-debugbar/pull/1896
* Optimize serviceprovider by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1897
* Octane singleton by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1898
* Tweak constructors and config by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1899
* Tweak pennant by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1900
* Time octane reset by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1901
* Tweak booting time by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1902
* Tweak twig by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1903
* Always ensure time/exceptions/messages are available, to log before b… by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1904
* Tweak config values by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1906
* Tweak subscribers by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1905
* Remove request instances by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1907
* Update console collecting by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1908
* Fix cache events by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1909
* Tweak handle by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1910
* Add octane request start by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1911
* Small reset tweaks by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1912
* Add some timeline options by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1913
* Ensure latest request is used by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1915
* Check if octane needs to enable/disbale by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1917
* Use cookies instead of session, events instead of middleware by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1914
* Update tests for Livewire 3 and 4 by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1918
* collect on terminate by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1919
* Bump lodash from 4.17.21 to 4.17.23 by @dependabot\[bot\] in https://github.com/fruitcake/laravel-debugbar/pull/1920
* Restore ulid requestids by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1921
* Use openhandler http driver, set etag by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1922
* Check if params table is set by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1923
* Fix event data by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1924
* Update RequestCollector for CLI usage by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1925
* Tweak ClearCommand for uninstall by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1927
* Catch resolve errors by @barryvdh in https://github.com/fruitcake/laravel-debugbar/pull/1928

### New Contributors

* @szepeviktor made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1264
* @jbidad made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1392
* @dependabot\[bot\] made their first contribution in https://github.com/fruitcake/laravel-debugbar/pull/1920

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v3.16.3...v4.0.0

## v3.16.4 - 2026-01-23

- Add new fruitcake namespace to exclude from query backtrace.

**Full Changelog**: https://github.com/fruitcake/laravel-debugbar/compare/v3.16.3...v3.16.4

## v4.0-beta.11 - 2026-01-06

### What's Changed

* Simplify Asset Renderer by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1862

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v4.0-beta.10...v4.0-beta.11

## v4.0-beta.9 - 2026-01-05

### What's Changed

* Remove icon overrides by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1857
* Restore Mail collector timeline by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1858
* Add HTTP client collector by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1859
* Add http client to docs by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1860

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v4.0-beta.8...v4.0-beta.9

## v4.0-beta.8 - 2026-01-05

### What's Changed

* Builds docs from source by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1854
* Fix default for excluded events by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1856

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v4.0-beta.7...v4.0-beta.8

## v4.0-beta.7 - 2026-01-05

### What's Changed

* Improve Livewire collection and view detection for components by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1853

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v4.0-beta.6...v4.0-beta.7

## v3.16.3 - 2025-12-26

### What's Changed

* Update symfony/finder version constraint to include 8 by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1830
* Allow Symfony v8 by @jnoordsij in https://github.com/barryvdh/laravel-debugbar/pull/1827
* Add error_level config option to filter error handler reporting (#1373) by @elliota43 in https://github.com/barryvdh/laravel-debugbar/pull/1825
* Add support for Cursor, Windsurf, and additional editor configurations by @nguyentranchung in https://github.com/barryvdh/laravel-debugbar/pull/1823
* Don't create <a> tags with the onclick attribute by @PeterMead in https://github.com/barryvdh/laravel-debugbar/pull/1820
* docs: Add conditional check for Debugbar alias registration by @erhanurgun in https://github.com/barryvdh/laravel-debugbar/pull/1829

### New Contributors

* @elliota43 made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1825
* @nguyentranchung made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1823
* @PeterMead made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1820
* @erhanurgun made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1829

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v3.16.2...v3.16.3

## v3.16.2 - 2025-12-16

### What's Changed

* Remove default null value env by @Erulezz in https://github.com/barryvdh/laravel-debugbar/pull/1815
* Remove --ignore-platform-req=php+ on integration test setup by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1814
* Remove calls to PHP 8.5-deprecated `setAccessible` by @jnoordsij in https://github.com/barryvdh/laravel-debugbar/pull/1822

### New Contributors

* @Erulezz made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1815

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v3.16.1...v3.16.2

## v3.16.1 - 2025-11-19

### What's Changed

* Slow threshold highlight on queries by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1805
* (fix) trim last line breaks on logs by @angeljqv in https://github.com/barryvdh/laravel-debugbar/pull/1806
* fix: Typo by @aurac in https://github.com/barryvdh/laravel-debugbar/pull/1810
* Test on PHP 8.5 by @jnoordsij in https://github.com/barryvdh/laravel-debugbar/pull/1811
* Add '_boost*' to debugbar exceptions by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1818
* Dropped Laravel 9 support

### New Contributors

* @aurac made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1810

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v3.16.0...v3.16.1

## v3.16.0 - 2025-07-21

### What's Changed

* Make all scalar config values configurable through environment variables by @wimski in https://github.com/barryvdh/laravel-debugbar/pull/1784
* Check if file exists on FilesystemStorage by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1790
* Bump php-debugbar by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1791
* Fix counter tests by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1792
* `$group` arg support on TimelineCollectors methods by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1789
* Collect other eloquent model events by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1781
* Add new cache events on CacheCollector by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1773
* Exclude events on EventCollector by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1786
* Use `addWarning` on warnings, silenced errors, notices by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1767
* Do not rely on DB::connection() to get information in query collector by @cweiske in https://github.com/barryvdh/laravel-debugbar/pull/1779
* Trace file for Gate checks(GateCollector) by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1770
* Fix support for PDOExceptions by @LukeTowers in https://github.com/barryvdh/laravel-debugbar/pull/1752
* Time measure on cache events by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1794
* fix debugbar for Lumen usage by @flibidi67 in https://github.com/barryvdh/laravel-debugbar/pull/1796
* Custom path for Inertia views by @joaopms in https://github.com/barryvdh/laravel-debugbar/pull/1797
* Better contrast in dark theme titles. by @angeljqv in https://github.com/barryvdh/laravel-debugbar/pull/1798

### New Contributors

* @wimski made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1784
* @cweiske made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1779
* @flibidi67 made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1796
* @joaopms made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1797

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v3.15.4...v3.16.0

## v3.15.4 - 2025-04-16

### What's Changed

* Remove html `<a/>` tag from route on clockwork by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1777
* Fix default for capturing dd/dump by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1783

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v3.15.3...v3.15.4

## v3.15.3 - 2025-04-08

### What's Changed

* Add condition for implemented query grammar by @rikwillems in https://github.com/barryvdh/laravel-debugbar/pull/1757
* Collect dumps on message collector by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1759
* Fix `capture_dumps` option on laravel `dd();` by @parallels999 in https://github.com/barryvdh/laravel-debugbar/pull/1762
* Preserve laravel error handler by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1760
* Fix `Trying to access array offset on false on LogsCollector.php` by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1763
* Update css theme for views widget by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1768
* Fix laravel-debugbar.css on query widget by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1765
* Use htmlvardumper if available on CacheCollector by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1766
* Update QueryCollector.php fix issue #1775 by @Mathias-DS in https://github.com/barryvdh/laravel-debugbar/pull/1776
* Better grouping the events count by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1774

### New Contributors

* @rikwillems made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1757
* @Mathias-DS made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1776

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v3.15.2...v3.15.3

## v3.15.2 - 2025-02-25

### What's Changed

* Fix empty tabs on clockwork by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1750
* fix: Ignore info query statements in Clockwork converter by @boserup in https://github.com/barryvdh/laravel-debugbar/pull/1749
* Check if request controller is string by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1751

### New Contributors

* @boserup made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1749

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v3.15.1...v3.15.2

## v3.15.1 - 2025-02-24

### What's Changed

* Hide more empty tabs  by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1742
* Always show application by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1745
* Add conflict with old debugbar by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1746

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v3.15.0...v3.15.1

## v3.15.0 - 2025-02-21

### What's Changed

* Add middleware to web to save session by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1710
* Check web middleware by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1712
* Add special `dev` to composer keywords by @jnoordsij in https://github.com/barryvdh/laravel-debugbar/pull/1713
* Removed extra sentence by @cheack in https://github.com/barryvdh/laravel-debugbar/pull/1714
* Hide empty tabs by default by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1711
* Combine route info with Request by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1720
* fix: The log is not processed correctly when it consists of multiple lines. by @uniho in https://github.com/barryvdh/laravel-debugbar/pull/1721
* \[WIP\] Use php-debugbar dark theme, move to variables by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1717
* Remove openhandler overrides by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1723
* Drop Lumen And Laravel 9 by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1725
* Use tooltip for Laravel collector by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1724
* Add more data to timeline by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1726
* Laravel version preview as repo branch name by @angeljqv in https://github.com/barryvdh/laravel-debugbar/pull/1727
* Laravel 12 support by @jonnott in https://github.com/barryvdh/laravel-debugbar/pull/1730
* Preview action_name on request tooltip by @angeljqv in https://github.com/barryvdh/laravel-debugbar/pull/1728
* Map tooltips by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1732
* Add back L9 by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1734
* Fix tooltip url by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1735
* Show request status as badge by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1736
* Fix request badge by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1737
* Use Laravel ULID for key by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1738
* defer datasets by config option by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1739
* Reorder request tab by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1740
* Defer config by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1741

### New Contributors

* @cheack made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1714
* @angeljqv made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1727
* @jonnott made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1730

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v3.14.10...v3.15.0

## v3.14.10 - 2024-12-23

### What's Changed

* Fix Debugbar spelling inconsistencies by @ralphjsmit in https://github.com/barryvdh/laravel-debugbar/pull/1626
* Fix Visual Explain confirm message by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1709

### New Contributors

* @ralphjsmit made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1626

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v3.14.9...v3.14.10

## v3.14.9 - 2024-11-25

### What's Changed

* Fix custom prototype array by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1706

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v3.14.8...v3.14.9

## v3.14.8 - 2024-11-25

### What's Changed

* Add fix + failing test for custom array prototype by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1705

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v3.14.7...v3.14.8

## v3.14.7 - 2024-11-14

### What's Changed

* Make better use of query tab space by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1694
* Do not open query details on text selecting by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1693
* Add (initial) support for PHP 8.4 by @jnoordsij in https://github.com/barryvdh/laravel-debugbar/pull/1631
* More warnings by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1696
* Fix sql-duplicate highlight by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1699
* ci: Use GitHub Actions V4 by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1700
* Fix "Uncaught TypeError: is not iterable" by @erikn69 in https://github.com/barryvdh/laravel-debugbar/pull/1701
* Fix Exception when QueryCollector softLimit exceeded by @johnkary in https://github.com/barryvdh/laravel-debugbar/pull/1702
* Test soft/hard limit queries by @barryvdh in https://github.com/barryvdh/laravel-debugbar/pull/1703

### New Contributors

* @johnkary made their first contribution in https://github.com/barryvdh/laravel-debugbar/pull/1702

**Full Changelog**: https://github.com/barryvdh/laravel-debugbar/compare/v3.14.6...v3.14.7
