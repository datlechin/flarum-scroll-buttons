<?php

/*
 * This file is part of datlechin/flarum-scroll-buttons.
 *
 * Copyright (c) 2026 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\ScrollButtons\Tests\integration;

trait ReadsTheSettings
{
    /**
     * @return array<string, mixed>
     */
    private function forumAttributes(?int $userId = null): array
    {
        $response = $this->send($this->request('GET', '/api', $userId ? ['authenticatedAs' => $userId] : []));

        $this->assertSame(200, $response->getStatusCode());

        $body = json_decode((string) $response->getBody(), true);

        $this->assertIsArray($body);
        $this->assertIsArray($body['data']['attributes'] ?? null);

        return $body['data']['attributes'];
    }
}
