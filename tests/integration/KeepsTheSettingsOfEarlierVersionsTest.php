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

use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\Test;

class KeepsTheSettingsOfEarlierVersionsTest extends TestCase
{
    use ReadsTheSettings;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-scroll-buttons');

        // As saved by 1.x: booleans as "0" and "1", and the icon settings of 0.1.
        $this->setting('datlechin-scroll-buttons.scroll-to-top-button', '0');
        $this->setting('datlechin-scroll-buttons.scroll-to-bottom-button', '1');
        $this->setting('datlechin-scroll-buttons.scroll-to-top-icon', 'fas fa-arrow-up');
        $this->setting('datlechin-scroll-buttons.scroll-to-bottom-icon', 'fas fa-arrow-down');
    }

    #[Test]
    public function a_button_turned_off_before_the_upgrade_stays_off(): void
    {
        $attributes = $this->forumAttributes();

        $this->assertFalse($attributes['scrollToTopButton'] ?? null);
        $this->assertTrue($attributes['scrollToBottomButton'] ?? null);
    }

    #[Test]
    public function the_unused_icon_settings_are_not_sent_to_the_forum(): void
    {
        $attributes = $this->forumAttributes();

        $this->assertArrayNotHasKey('scrollToTopIcon', $attributes);
        $this->assertArrayNotHasKey('scrollToBottomIcon', $attributes);
    }
}
