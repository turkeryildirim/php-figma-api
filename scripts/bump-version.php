<?php

/**
 * Automated SemVer calculator and bumper for GitHub Actions releases.
 *
 * Usage:
 *   php scripts/bump-version.php [--dry-run]
 */

declare(strict_types=1);

$dryRun = in_array('--dry-run', $argv, true);

$clientFile = __DIR__ . '/../src/FigmaClient.php';
$clientCode = file_get_contents($clientFile);
if ($clientCode === false) {
    fwrite(STDERR, "Failed to read src/FigmaClient.php\n");
    exit(1);
}

if (!preg_match("/public const VERSION = '([^']+)';/", $clientCode, $matches)) {
    fwrite(STDERR, "Could not find VERSION constant in src/FigmaClient.php\n");
    exit(1);
}

$baseVersion = $matches[1];

/**
 * @return array{0: int, 1: int, 2: int}
 */
function parseSemVer(string $version): array
{
    $clean = ltrim(explode('-', $version)[0], 'v');
    $parts = explode('.', $clean);

    return [
        (int) ($parts[0] ?? 0),
        (int) ($parts[1] ?? 0),
        (int) ($parts[2] ?? 0),
    ];
}

function compareSemVer(string $a, string $b): int
{
    [$aMajor, $aMinor, $aPatch] = parseSemVer($a);
    [$bMajor, $bMinor, $bPatch] = parseSemVer($b);

    return [$aMajor, $aMinor, $aPatch] <=> [$bMajor, $bMinor, $bPatch];
}

function incrementSemVer(string $version, string $bumpType): string
{
    [$major, $minor, $patch] = parseSemVer($version);

    return match ($bumpType) {
        'major' => ($major + 1) . '.0.0',
        'minor' => $major . '.' . ($minor + 1) . '.0',
        default => $major . '.' . $minor . '.' . ($patch + 1),
    };
}

function getHighestVersion(string $fallback): string
{
    $highest = $fallback;
    $tags    = shell_exec('git tag -l "v*" 2>/dev/null');
    if (!is_string($tags) || trim($tags) === '') {
        return $highest;
    }

    foreach (explode("\n", trim($tags)) as $tag) {
        $tag = trim($tag);
        if ($tag === '') {
            continue;
        }
        $normalized = ltrim($tag, 'v');
        if (compareSemVer($normalized, $highest) > 0) {
            $highest = $normalized;
        }
    }

    return $highest;
}

/**
 * @return array<int, string>
 */
function getCommitsSinceLastTag(): array
{
    $lastTag = shell_exec('git describe --tags --abbrev=0 2>/dev/null');
    $range   = is_string($lastTag) && trim($lastTag) !== '' ? trim($lastTag) . '..HEAD' : '-n 50';
    $log     = shell_exec('git log ' . $range . ' --pretty=format:"%s%n%b%n---COMMIT-END---" 2>/dev/null');
    if (!is_string($log) || trim($log) === '') {
        return [];
    }

    return array_values(array_filter(array_map('trim', explode('---COMMIT-END---', $log)), static fn (string $c): bool => $c !== ''));
}

/**
 * @param array<int, string> $commits
 */
function analyzeBumpType(array $commits): string
{
    $hasMinor = false;

    foreach ($commits as $commit) {
        if (preg_match('/^[a-z]+(\([^)]+\))?!:/im', $commit) === 1 || stripos($commit, 'BREAKING CHANGE:') !== false) {
            return 'major';
        }
        if (preg_match('/^feat(\([^)]+\))?:/im', $commit) === 1) {
            $hasMinor = true;
        }
    }

    return $hasMinor ? 'minor' : 'patch';
}

$currentVersion = getHighestVersion($baseVersion);
$commits        = getCommitsSinceLastTag();
$bumpType       = $commits !== [] ? analyzeBumpType($commits) : 'patch';
$nextVersion    = incrementSemVer($currentVersion, $bumpType);

echo "Current version: {$currentVersion}\n";
echo "Bump type      : " . strtoupper($bumpType) . "\n";
echo "Next version   : {$nextVersion}\n";

if ($dryRun) {
    echo "[dry-run] src/FigmaClient.php not modified.\n";
    exit(0);
}

$updatedCode = preg_replace(
    "/public const VERSION = '[^']+';/",
    "public const VERSION = '{$nextVersion}';",
    $clientCode,
    1
);
if ($updatedCode === null || $updatedCode === $clientCode) {
    fwrite(STDERR, "Failed to update VERSION constant in src/FigmaClient.php\n");
    exit(1);
}

file_put_contents($clientFile, $updatedCode);
echo "Updated src/FigmaClient.php to version {$nextVersion}\n";

$githubOutput = getenv('GITHUB_OUTPUT');
if (is_string($githubOutput) && $githubOutput !== '') {
    $output  = "version={$nextVersion}\n";
    $output .= "bump_type={$bumpType}\n";
    $output .= "tag_name=v{$nextVersion}\n";
    file_put_contents($githubOutput, $output, FILE_APPEND);
}
