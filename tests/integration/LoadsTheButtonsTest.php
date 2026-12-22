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

class LoadsTheButtonsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-scroll-buttons');
    }

    #[Test]
    public function the_forum_loads_the_buttons_script_styles_and_labels(): void
    {
        $response = $this->send($this->request('GET', '/'));

        $this->assertSame(200, $response->getStatusCode());

        $assets = $this->tmpDir().'/public/assets';
        $locale = (string) file_get_contents("$assets/forum-en.js");

        $this->assertStringContainsString('scrollToTopButton', (string) file_get_contents("$assets/forum.js"));
        $this->assertStringContainsString('.ScrollButtons', (string) file_get_contents("$assets/forum.css"));
        $this->assertStringContainsString('"datlechin-scroll-buttons.forum.scroll_buttons.scroll_to_top_button":"Scroll to top"', $locale);
        $this->assertStringContainsString('"datlechin-scroll-buttons.forum.scroll_buttons.scroll_to_bottom_button":"Scroll to bottom"', $locale);
    }

    #[Test]
    public function the_admin_loads_the_settings_and_their_labels(): void
    {
        $response = $this->send($this->request('GET', '/admin', ['authenticatedAs' => 1]));

        $this->assertSame(200, $response->getStatusCode());

        $assets = $this->tmpDir().'/public/assets';
        $script = (string) file_get_contents("$assets/admin.js");
        $locale = (string) file_get_contents("$assets/admin-en.js");

        $this->assertStringContainsString('datlechin-scroll-buttons.scroll-to-top-button', $script);
        $this->assertStringContainsString('datlechin-scroll-buttons.scroll-to-bottom-button', $script);
        $this->assertStringContainsString('"datlechin-scroll-buttons.admin.settings.scroll_to_top_label":"Scroll to top button"', $locale);
        $this->assertStringContainsString('"datlechin-scroll-buttons.admin.settings.scroll_to_bottom_label":"Scroll to bottom button"', $locale);
    }
}
