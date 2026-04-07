<?php
declare(strict_types=1);

namespace Workbench\Middleware;

use Cake\Datasource\ConnectionManager;
use Cake\Http\ServerRequest;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Test-lab only DB scoping middleware.
 *
 * Purpose: Allow API/UI tests (Newman/Cypress) to scope HTTP requests to a per-attempt database.
 *
 * Inputs (checked in this order):
 *  - Header: X-Workbench-Db-Suffix
 *  - Cookie: workbench_db_suffix
 *  - Query:  workbench_db_suffix
 *
 * Optional base connection (template):
 *  - Header: X-Workbench-Connection (defaults to "default")
 *  - Cookie: workbench_connection
 *
 * Behavior:
 *  - Creates a derived connection config from the template connection config,
 *    setting `database` => "{baseDatabase}_{suffix}".
 *  - Swaps the template connection config for the duration of the request.
 *
 * Safety:
 *  - Intended to be installed ONLY when WORKBENCH_ENABLE_DB_SCOPE=1 and debug=true.
 */
final class WorkbenchDbScopeMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $suffix = $this->readSuffix($request);
        if ($suffix === null) {
            return $handler->handle($request);
        }

        $connectionName = $this->readConnectionName($request) ?? 'default';

        $suffix = $this->sanitizeSuffix($suffix);
        if ($suffix === null) {
            return $handler->handle($request);
        }

        $origConfig = ConnectionManager::getConfig($connectionName);
        if (!is_array($origConfig)) {
            return $handler->handle($request);
        }

        $baseDb = $origConfig['database'] ?? null;
        if (!is_string($baseDb) || $baseDb === '') {
            return $handler->handle($request);
        }

        $newConfig = $origConfig;
        $newConfig['database'] = $baseDb . '_' . $suffix;

        // Swap config for this request. Under classic PHP-FPM each request is isolated,
        // but we still restore afterward to be safe for long-lived workers.
        try {
            ConnectionManager::drop($connectionName);
        } catch (\Throwable $e) {
            // ignore
        }

        ConnectionManager::setConfig($connectionName, $newConfig);

        try {
            return $handler->handle($request);
        } finally {
            try {
                ConnectionManager::drop($connectionName);
            } catch (\Throwable $e) {
                // ignore
            }
            ConnectionManager::setConfig($connectionName, $origConfig);
        }
    }

    private function readSuffix(ServerRequestInterface $request): ?string
    {
        $suffix = $request->getHeaderLine('X-Workbench-Db-Suffix');
        if (is_string($suffix) && $suffix !== '') {
            return $suffix;
        }

        if ($request instanceof ServerRequest) {
            $cookie = $request->getCookie('workbench_db_suffix');
            if (is_string($cookie) && $cookie !== '') {
                return $cookie;
            }
        }

        $q = $request->getQueryParams()['workbench_db_suffix'] ?? null;
        return is_string($q) && $q !== '' ? $q : null;
    }

    private function readConnectionName(ServerRequestInterface $request): ?string
    {
        $name = $request->getHeaderLine('X-Workbench-Connection');
        if (is_string($name) && $name !== '') {
            return $name;
        }

        if ($request instanceof ServerRequest) {
            $cookie = $request->getCookie('workbench_connection');
            if (is_string($cookie) && $cookie !== '') {
                return $cookie;
            }
        }

        $q = $request->getQueryParams()['workbench_connection'] ?? null;
        return is_string($q) && $q !== '' ? $q : null;
    }

    private function sanitizeSuffix(string $suffix): ?string
    {
        $s = strtolower(trim($suffix));
        if ($s === '') {
            return null;
        }

        // allow a-z 0-9 _ - only; replace others with underscore
        $s = preg_replace('/[^a-z0-9_-]+/', '_', $s) ?? '';
        $s = trim($s, '_-');
        if ($s === '') {
            return null;
        }

        // keep it short for MySQL identifier constraints
        if (strlen($s) > 32) {
            $s = substr($s, 0, 32);
            $s = rtrim($s, '_-');
        }

        return $s !== '' ? $s : null;
    }
}
