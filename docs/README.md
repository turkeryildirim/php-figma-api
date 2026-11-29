# PHP Figma API — Documentation Hub

Documentation for **`turkeryildirim/figma-api`** (`Turker\FigmaAPI`), a PHP REST client library for the Figma API.

- **Audience**: Files in `docs/` are optimized for **AI coding assistants** and technical reference, reflecting the current live codebase only. The root [README.md](../README.md) is the **human-facing** guide covering why the project exists, what it does and does not do, installation, usage, and caveats.
- **Official Figma API Docs**: <https://developers.figma.com/docs/rest-api/>

## Documents

| File | Purpose | Best For |
|---|---|---|
| [`ai-context.md`](./ai-context.md) | AI assistant playbook: documentation rules, coding/commenting standards, testing & coverage policy, skills, architectural patterns, recipes, and live codebase caveats | AI agents before reading, editing, or testing code |
| [`architecture.md`](./architecture.md) | Layered architecture, request/cache/error lifecycle, reflection-based trait hydration, and namespace layout | Understanding how client, endpoints, responses, types, traits, and enums work together |
| [`api-reference.md`](./api-reference.md) | Reference for `FigmaClient`, `HttpClient`, Endpoint classes, Response classes, `Helper`, `FigmaAPIException`, `Types`, `Enums`, and `Traits` | Looking up exact class names, method signatures, parameters, and response properties |
| [`openapi.yaml`](./openapi.yaml) | Official Figma REST API OpenAPI specification (note: provided by Figma, may not be 100% up-to-date; cross-check with <https://developers.figma.com/docs/rest-api/>) | Checking raw Figma REST API schemas and endpoints |

## Supported Scope

- **Runtime**: PHP `>=8.1`, `ext-curl >=7.60.0`, `guzzlehttp/guzzle`, `monolog/monolog`, `psr/simple-cache`
- **Dev Tooling**: `phpunit/phpunit`, `phpstan/phpstan` (level 8), `squizlabs/php_codesniffer`, `friendsofphp/php-cs-fixer`
- **Implemented Figma API Areas**: Comments, Reactions, Components, Component Sets, Files (file, nodes, meta, images, image fills), Projects (projects, project files), Styles, Users (`me`), Version History
- **Disregarded Figma API Areas**: Webhooks, Activity logs, Payments, Variables, Dev resources, Library analytics

## Commands

```bash
composer install       # Install dependencies (vendor/ is gitignored)
composer test          # Run PHPUnit (vendor/bin/phpunit)
composer analyse       # Run PHPStan level 8 (vendor/bin/phpstan)
composer lint          # Run PHPCS checks (vendor/bin/phpcs)
composer lint-fix      # Auto-fix PHPCS issues (vendor/bin/phpcbf)
```
