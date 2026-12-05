<?php

/**
 * General tests for the intl class.
 **/
class IntlTest extends \PHPUnit\Framework\TestCase
{
    // {{{ testGetLanguageByBrowserFirstAvailable()
    public function testGetLanguageByBrowserFirstAvailable()
    {
        // falls back to the first available language when none matches
        $result = \Depage\Intl\Intl::getLanguageByBrowser("fr-FR,fr;q=0.9", ["en", "de"]);

        $this->assertSame("en", $result);
    }
    // }}}
    // {{{ testGetLanguageByBrowserMatchesFirst()
    public function testGetLanguageByBrowserMatchesFirst()
    {
        $result = \Depage\Intl\Intl::getLanguageByBrowser("fr-FR,de-DE,de;q=0.9,en;q=0.8", ["en", "de"]);

        $this->assertSame("de", $result);
    }
    // }}}
    // {{{ testGetLanguageByBrowserStripsRegion()
    public function testGetLanguageByBrowserStripsRegion()
    {
        // only the part before the "-" is matched against the available languages
        $result = \Depage\Intl\Intl::getLanguageByBrowser("de-DE", ["en", "de"]);

        $this->assertSame("de", $result);
    }
    // }}}
    // {{{ testGetLanguageByBrowserIgnoresQuality()
    public function testGetLanguageByBrowserIgnoresQuality()
    {
        // the ";q=..." quality suffix must not end up in the language
        $result = \Depage\Intl\Intl::getLanguageByBrowser("en-GB,en;q=0.9", ["en", "de"]);

        $this->assertSame("en", $result);
    }
    // }}}
    // {{{ testGetLanguageByBrowserEmptyAcceptString()
    public function testGetLanguageByBrowserEmptyAcceptString()
    {
        $result = \Depage\Intl\Intl::getLanguageByBrowser("", ["en", "de"]);

        $this->assertSame("en", $result);
    }
    // }}}
    // {{{ testGetLanguageByBrowserSingleLanguage()
    public function testGetLanguageByBrowserSingleLanguage()
    {
        $result = \Depage\Intl\Intl::getLanguageByBrowser("de", ["en", "de"]);

        $this->assertSame("de", $result);
    }
    // }}}

    // {{{ testGetLocaleReturnsString()
    public function testGetLocaleReturnsString()
    {
        $locale = \Depage\Intl\Intl::getLocale();

        $this->assertIsString($locale);
        $this->assertNotSame("", $locale);
    }
    // }}}
    // {{{ testSetLocaleMapsShortLang()
    public function testSetLocaleMapsShortLang()
    {
        $previous = \Depage\Intl\Intl::getLocale();

        try {
            \Depage\Intl\Intl::setLocale("en");

            // the short language is mapped to a full locale
            $this->assertStringContainsString("en_US", \Depage\Intl\Intl::getLocale());
        } finally {
            \Depage\Intl\Intl::setLocale($previous);
        }
    }
    // }}}
}

/* vim:set ft=php sw=4 sts=4 fdm=marker et : */
