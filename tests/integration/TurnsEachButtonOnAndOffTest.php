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

use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\Test;

class TurnsEachButtonOnAndOffTest extends TestCase
{
    use ReadsTheSettings;
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-scroll-buttons');

        $this->prepareDatabase([
            'users' => [$this->normalUser()],
        ]);
    }

    #[Test]
    public function both_buttons_are_on_by_default_for_guests_and_members(): void
    {
        foreach ([null, 2] as $userId) {
            $attributes = $this->forumAttributes($userId);

            $this->assertTrue($attributes['scrollToTopButton'] ?? null);
            $this->assertTrue($attributes['scrollToBottomButton'] ?? null);
        }
    }

    #[Test]
    public function an_admin_can_turn_off_the_scroll_to_top_button(): void
    {
        $this->saveSettings(['datlechin-scroll-buttons.scroll-to-top-button' => false]);

        $attributes = $this->forumAttributes();

        $this->assertFalse($attributes['scrollToTopButton'] ?? null);
        $this->assertTrue($attributes['scrollToBottomButton'] ?? null);
    }

    #[Test]
    public function an_admin_can_turn_off_the_scroll_to_bottom_button(): void
    {
        $this->saveSettings(['datlechin-scroll-buttons.scroll-to-bottom-button' => false]);

        $attributes = $this->forumAttributes();

        $this->assertTrue($attributes['scrollToTopButton'] ?? null);
        $this->assertFalse($attributes['scrollToBottomButton'] ?? null);
    }

    #[Test]
    public function an_admin_can_turn_a_button_back_on(): void
    {
        $this->saveSettings(['datlechin-scroll-buttons.scroll-to-top-button' => false]);
        $this->saveSettings(['datlechin-scroll-buttons.scroll-to-top-button' => true]);

        $this->assertTrue($this->forumAttributes()['scrollToTopButton'] ?? null);
    }

    #[Test]
    public function a_member_cannot_change_the_settings(): void
    {
        $response = $this->send($this->request('POST', '/api/settings', [
            'authenticatedAs' => 2,
            'json' => ['datlechin-scroll-buttons.scroll-to-top-button' => false],
        ]));

        $this->assertSame(403, $response->getStatusCode());
        $this->assertTrue($this->forumAttributes()['scrollToTopButton'] ?? null);
    }

    /**
     * @param array<string, bool> $settings
     */
    private function saveSettings(array $settings): void
    {
        $response = $this->send($this->request('POST', '/api/settings', [
            'authenticatedAs' => 1,
            'json' => $settings,
        ]));

        $this->assertSame(204, $response->getStatusCode());
    }
}
