<?php

declare(strict_types=1);

namespace JDZ\Metas\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use JDZ\Metas\Manager\MsManager;
use JDZ\Metas\Manager\AppleManager;
use JDZ\Metas\Manager\ManagerInterface;
use PHPUnit\Framework\TestCase;
use JDZ\Metas\Metas;
use JDZ\Metas\MetasException;
use JDZ\Metas\Manager\BaseManager;
use JDZ\Metas\Manager\OgManager;
use JDZ\Metas\Manager\TwitterManager;

class MetasTest extends TestCase
{
    private function createMetas(): Metas
    {
        $metas = new Metas();
        $metas->register(new BaseManager());
        return $metas;
    }

    // ========================================
    // CORE FUNCTIONALITY
    // ========================================

    public function testConstructorDefaults(): void
    {
        $metas = new Metas();
        $this->assertEmpty($metas->getElements());
    }

    public function testCustomConfig(): void
    {
        $metas = new Metas(['title_limit' => 50]);
        $metas->register(new BaseManager());

        $metas->set('title', str_repeat('A', 100));

        $elements = $metas->getElements();
        $titleElement = $this->findElement($elements, 'title');
        $this->assertLessThanOrEqual(53, mb_strlen($titleElement['content'])); // 50-3 + "..."
    }

    public function testSetTitle(): void
    {
        $metas = $this->createMetas();
        $metas->set('title', 'My Page');

        $elements = $metas->getElements();
        $title = $this->findElement($elements, 'title');

        $this->assertNotNull($title);
        $this->assertEquals('title', $title['tag']);
        $this->assertEquals('My Page', $title['content']);
    }

    public function testSetDescription(): void
    {
        $metas = $this->createMetas();
        $metas->set('description', 'Page description');

        $elements = $metas->getElements();
        $desc = $this->findElementByAttr($elements, 'name', 'description');

        $this->assertNotNull($desc);
        $this->assertEquals('Page description', $desc['attrs']['content']);
    }

    public function testSetKeywords(): void
    {
        $metas = $this->createMetas();
        $metas->set('keywords', 'php, html, metas');

        $elements = $metas->getElements();
        $kw = $this->findElementByAttr($elements, 'name', 'keywords');

        $this->assertEquals('php, html, metas', $kw['attrs']['content']);
    }

    public function testSetViewport(): void
    {
        $metas = $this->createMetas();
        $metas->set('viewport', 'width=device-width, initial-scale=1');

        $elements = $metas->getElements();
        $vp = $this->findElementByAttr($elements, 'name', 'viewport');

        $this->assertEquals('width=device-width, initial-scale=1', $vp['attrs']['content']);
    }

    public function testSetRobots(): void
    {
        $metas = $this->createMetas();
        $metas->set('robots', 'index, follow');

        $elements = $metas->getElements();
        $robots = $this->findElementByAttr($elements, 'name', 'robots');

        $this->assertEquals('index, follow', $robots['attrs']['content']);
    }

    public function testSetAuthor(): void
    {
        $metas = $this->createMetas();
        $metas->set('author', 'John Doe');

        $elements = $metas->getElements();
        $author = $this->findElementByAttr($elements, 'name', 'author');

        $this->assertEquals('John Doe', $author['attrs']['content']);
    }

    public function testSetUrl(): void
    {
        $metas = $this->createMetas();
        $metas->set('url', 'https://example.com/page');

        $elements = $metas->getElements();
        $canonical = $this->findElementByAttr($elements, 'rel', 'canonical');

        $this->assertEquals('link', $canonical['tag']);
        $this->assertEquals('https://example.com/page', $canonical['attrs']['href']);
    }

    // ========================================
    // BULK SETS
    // ========================================

    public function testSets(): void
    {
        $metas = $this->createMetas();
        $result = $metas->sets([
            'title' => 'My Title',
            'description' => 'My Description',
            'author' => 'Author',
        ]);

        $elements = $metas->getElements();
        $this->assertCount(3, $elements);
        $this->assertSame($metas, $result);
    }

    // ========================================
    // DIRECT ELEMENT METHODS
    // ========================================

    public function testSetCharset(): void
    {
        $metas = new Metas();
        $metas->setCharset('utf-8');

        $elements = $metas->getElements();
        $charset = $this->findElementByAttr($elements, 'charset', 'utf-8');

        $this->assertNotNull($charset);
        $this->assertEquals('meta', $charset['tag']);
    }

    public function testSetBase(): void
    {
        $metas = new Metas();
        $metas->setBase('https://example.com/');

        $elements = $metas->getElements();
        $base = $this->findElement($elements, 'base');

        $this->assertEquals('https://example.com/', $base['attrs']['href']);
    }

    public function testSetLink(): void
    {
        $metas = new Metas();
        $metas->setLink('canonical', 'https://example.com');

        $elements = $metas->getElements();
        $link = $this->findElementByAttr($elements, 'rel', 'canonical');

        $this->assertEquals('link', $link['tag']);
        $this->assertEquals('https://example.com', $link['attrs']['href']);
    }

    public function testSetMetaHttpEquiv(): void
    {
        $metas = new Metas();
        $metas->setMetaHttpEquiv('X-UA-Compatible', 'IE=edge');

        $elements = $metas->getElements();
        $meta = $this->findElementByAttr($elements, 'http-equiv', 'X-UA-Compatible');

        $this->assertEquals('IE=edge', $meta['attrs']['content']);
    }

    public function testSetMetaName(): void
    {
        $metas = new Metas();
        $metas->setMetaName('custom', 'value', ['extra' => 'attr']);

        $elements = $metas->getElements();
        $meta = $this->findElementByAttr($elements, 'name', 'custom');

        $this->assertEquals('value', $meta['attrs']['content']);
        $this->assertEquals('attr', $meta['attrs']['extra']);
    }

    public function testSetMetaProperty(): void
    {
        $metas = new Metas();
        $metas->setMetaProperty('og:title', 'Title');

        $elements = $metas->getElements();
        $meta = $this->findElementByAttr($elements, 'property', 'og:title');

        $this->assertEquals('Title', $meta['attrs']['content']);
    }

    // ========================================
    // ELEMENT ORDERING
    // ========================================

    public function testElementsAreSorted(): void
    {
        $metas = $this->createMetas();
        $metas->set('description', 'Desc');
        $metas->set('charset', 'utf-8');
        $metas->set('title', 'Title');

        $elements = $metas->getElements();

        // charset(2) < description(20) < title(199)
        $tags = array_map(fn($el) => $el['tag'] . ':' . ($el['attrs']['charset'] ?? $el['attrs']['name'] ?? $el['content'] ?? ''), $elements);
        $charsetIdx = array_search('meta:utf-8', $tags);
        $descIdx = array_search('meta:description', $tags);
        $titleIdx = array_search('title:Title', $tags);

        $this->assertLessThan($descIdx, $charsetIdx);
        $this->assertLessThan($titleIdx, $descIdx);
    }

    // ========================================
    // TEXT CLEANING & TRUNCATION
    // ========================================

    public function testCleanTextStripsHtml(): void
    {
        $metas = $this->createMetas();
        $metas->set('title', '<h1>Hello <b>World</b></h1>');

        $elements = $metas->getElements();
        $title = $this->findElement($elements, 'title');

        $this->assertEquals('Hello World', $title['content']);
    }

    public function testCleanTextRemovesQuotes(): void
    {
        $metas = $this->createMetas();
        $metas->set('title', 'He said "hello"');

        $elements = $metas->getElements();
        $title = $this->findElement($elements, 'title');

        $this->assertStringNotContainsString('"', $title['content']);
    }

    public function testDescriptionTruncated(): void
    {
        $metas = $this->createMetas();
        $longText = str_repeat('word ', 100);
        $metas->set('description', $longText);

        $elements = $metas->getElements();
        $desc = $this->findElementByAttr($elements, 'name', 'description');

        $this->assertLessThanOrEqual(200, mb_strlen($desc['attrs']['content']));
        $this->assertStringEndsWith('...', $desc['attrs']['content']);
    }

    public function testTitleTruncated(): void
    {
        $metas = $this->createMetas();
        $longTitle = str_repeat('word ', 50);
        $metas->set('title', $longTitle);

        $elements = $metas->getElements();
        $title = $this->findElement($elements, 'title');

        $this->assertLessThanOrEqual(90, mb_strlen($title['content']));
        $this->assertStringEndsWith('...', $title['content']);
    }

    public function testNullValueIgnored(): void
    {
        $metas = $this->createMetas();
        $metas->set('title', null);

        $this->assertEmpty($metas->getElements());
    }

    public function testEmptyValueIgnored(): void
    {
        $metas = $this->createMetas();
        $metas->set('title', '');

        $this->assertEmpty($metas->getElements());
    }

    // ========================================
    // NAMESPACES
    // ========================================

    public function testNamespaces(): void
    {
        $metas = new Metas();
        $metas->addNamespace('og: http://ogp.me/ns#');
        $metas->addNamespace('fb: http://ogp.me/ns/fb#');

        $ns = $metas->getNamespaces();
        $this->assertStringContainsString('og: http://ogp.me/ns#', $ns);
        $this->assertStringContainsString('fb: http://ogp.me/ns/fb#', $ns);
    }

    public function testDuplicateNamespacesDeduped(): void
    {
        $metas = new Metas();
        $metas->addNamespace('og: http://ogp.me/ns#');
        $metas->addNamespace('og: http://ogp.me/ns#');

        $this->assertEquals('og: http://ogp.me/ns#', $metas->getNamespaces());
    }

    // ========================================
    // FLUENT INTERFACE
    // ========================================

    public function testFluentInterface(): void
    {
        $metas = new Metas();
        $base = new BaseManager();

        $this->assertSame($metas, $metas->register($base));
        $this->assertSame($metas, $metas->set('title', 'Test'));
        $this->assertSame($metas, $metas->sets(['description' => 'Desc']));
        $this->assertSame($metas, $metas->addNamespace('og:'));
        $this->assertSame($metas, $metas->setCharset('utf-8'));
        $this->assertSame($metas, $metas->setBase('https://x.com'));
        $this->assertSame($metas, $metas->setLink('icon', '/favicon.ico'));
        $this->assertSame($metas, $metas->setMetaName('x', 'y'));
        $this->assertSame($metas, $metas->setMetaProperty('x', 'y'));
        $this->assertSame($metas, $metas->setMetaHttpEquiv('x', 'y'));
        $this->assertSame($metas, $metas->setTitle('T'));
        $this->assertSame($metas, $metas->setTag('custom', 'val'));
    }

    // ========================================
    // HELPERS
    // ========================================

    private function findElement(array $elements, string $tag): ?array
    {
        foreach ($elements as $el) {
            if ($el['tag'] === $tag) {
                return $el;
            }
        }
        return null;
    }

    private function findElementByAttr(array $elements, string $attrKey, string $attrValue): ?array
    {
        foreach ($elements as $el) {
            if (isset($el['attrs'][$attrKey]) && $el['attrs'][$attrKey] === $attrValue) {
                return $el;
            }
        }
        return null;
    }


    /** The name / property of each element, in output order (charset, title and base by their tag). */
    private static function names(Metas $metas): array
    {
        return array_map(
            fn(array $e) => $e['attrs']['name'] ?? $e['attrs']['property'] ?? (isset($e['attrs']['charset']) ? 'charset' : $e['tag']),
            $metas->getElements(),
        );
    }

    public function testElementsComeOutInHeadOrderWhateverTheCallOrder(): void
    {
        $metas = (new Metas())
            ->setMetaName('custom', 'c')
            ->setMetaProperty('product:price:amount', '10')
            ->setMetaName('twitter:card', 'summary')
            ->setMetaProperty('og:title', 'T')
            ->setTitle('Title')
            ->setMetaName('description', 'd')
            ->setMetaName('viewport', 'width=device-width')
            ->setCharset('utf-8')
            ->setBase('/');

        $this->assertSame(
            ['base', 'charset', 'viewport', 'description', 'title', 'og:title', 'twitter:card', 'product:price:amount', 'custom'],
            self::names($metas),
        );
    }

    public static function replacedElements(): array
    {
        return [
            'a fixed position' => ['description'],
            'an og: name' => ['og:title'],
            'a twitter: name' => ['twitter:card'],
            'a free name' => ['custom'],
            'a name ending in a digit' => ['twitter:label1'],
            'a name with a digit inside' => ['msapplication-square70x70logo'],
        ];
    }

    #[DataProvider('replacedElements')]
    public function testSettingAnElementTwiceReplacesIt(string $name): void
    {
        $metas = (new Metas())
            ->setMetaName('other', 'o')
            ->setMetaName($name, 'first')
            ->setMetaName($name, 'second');

        $this->assertCount(2, $metas->getElements());
        $this->assertContains(['tag' => 'meta', 'closed' => false, 'content' => '', 'attrs' => ['name' => $name, 'content' => 'second']], $metas->getElements());
    }

    public function testThemeColorKeepsTenValuesInOrderThenThrows(): void
    {
        $metas = new Metas();
        $colors = array_map(fn(int $i) => sprintf('#%06d', $i), range(1, 10));

        foreach ($colors as $color) {
            $metas->setMetaName('theme-color', $color);
        }

        $this->assertSame($colors, array_column(array_column($metas->getElements(), 'attrs'), 'content'));

        $this->expectException(MetasException::class);
        $this->expectExceptionMessage('Not more than 10 elements per meta tag');
        $metas->setMetaName('theme-color', '#ffffff');
    }

    public static function platformManagers(): array
    {
        return [
            'ms, no browserconfig' => [
                new MsManager(), 'ms-application-config', '/browserconfig.xml',
                ['msapplication-config' => 'none'],
            ],
            'ms with browserconfig' => [
                new MsManager(true), 'ms-application-config', '/browserconfig.xml',
                ['msapplication-tilecolor' => '#F9F9F9', 'msapplication-config' => '/browserconfig.xml'],
            ],
            'ms theme colour without browserconfig' => [
                new MsManager(), 'theme-color', '#123456',
                [],
            ],
            'apple, no web app' => [
                new AppleManager(), 'application-name', 'App',
                ['apple-mobile-web-app-title' => 'App'],
            ],
            'apple web app' => [
                new AppleManager(true), 'application-name', 'App',
                ['apple-mobile-web-app-title' => 'App', 'apple-mobile-web-app-capable' => 'yes', 'apple-mobile-web-app-status-bar-style' => 'black'],
            ],
        ];
    }

    #[DataProvider('platformManagers')]
    public function testPlatformManagersFollowTheirSupportFlag(ManagerInterface $manager, string $key, string $value, array $expected): void
    {
        $metas = (new Metas())->register($manager)->set($key, $value);

        $this->assertSame($expected, array_column(array_column($metas->getElements(), 'attrs'), 'content', 'name'));
    }

    // ========================================
    // 1.1.0
    // ========================================

    private function contents(Metas $metas, string $attr): array
    {
        return array_column(array_column($metas->getElements(), 'attrs'), 'content', $attr);
    }

    /** 2.0.0: the misspelt key of 1.x is gone */
    public function testOnlyTheRightSpellingOfAvailabilityIsAKey(): void
    {
        $metas = (new Metas())->register(new OgManager());

        $metas->set('availability', 'in stock');
        $metas->set('availibility', 'out of stock');

        $this->assertSame(['og:availability' => 'in stock'], $this->contents($metas, 'property'));
        $this->assertFalse($metas->knows('availibility'));
    }

    /** 1.1.0 */
    public function testKnowsTellsWhetherAKeyReachesAManager(): void
    {
        $metas = (new Metas())->register(new BaseManager())->register(new OgManager());

        $this->assertTrue($metas->knows('title'));
        $this->assertTrue($metas->knows('site-name'));
        $this->assertTrue($metas->knows('availability'));
        $this->assertFalse($metas->knows('ua-compatible'));
        $this->assertFalse($metas->knows('container'));
        $this->assertFalse((new Metas())->knows('title'));
    }

    /** 1.1.0: setContainer() is no key (it was called, and threw a TypeError) */
    public function testTheContainerKeyIsIgnored(): void
    {
        $metas = $this->createMetas()->sets(['container' => 'x', 'title' => 'T']);

        $this->assertCount(1, $metas->getElements());
    }

    /** 1.1.0: '0' is a value (it was dropped like '') */
    public function testZeroIsAValue(): void
    {
        $metas = $this->createMetas()->register(new \JDZ\Metas\Manager\ProductManager());
        $metas->sets(['keywords' => '0', 'price-amount' => '0']);

        $this->assertSame('0', $this->contents($metas, 'name')['keywords'] ?? null);
        $this->assertSame('0.00', $this->contents($metas, 'property')['product:price:amount'] ?? null);
    }

    /** 1.1.0: a limit given as a numeric string (YAML, env) cuts too (it was ignored) */
    public function testANumericStringLimitCuts(): void
    {
        $metas = new Metas(['title_limit' => '12']);
        $metas->register(new BaseManager());
        $metas->set('title', 'One two three four five');

        $this->assertSame('One two...', $metas->getElements()[0]['content']);
    }

    /** 1.1.0: a limit under 4 leaves no room for "...": a hard cut (the text came out longer than the limit) */
    public function testATinyLimitIsAHardCut(): void
    {
        $metas = new Metas(['title_limit' => 2]);
        $metas->register(new BaseManager());
        $metas->set('title', 'abcdef');

        $this->assertSame('ab', $metas->getElements()[0]['content']);
    }

    /** 1.1.0: every element has the same keys (only setTag() set closed and content) */
    public function testEveryElementHasTheSameShape(): void
    {
        $metas = (new Metas())
            ->setBase('https://example.com/')
            ->setCharset('utf-8')
            ->setTitle('T')
            ->setMetaName('description', 'D')
            ->setMetaProperty('og:title', 'O')
            ->setMetaHttpEquiv('X-UA-Compatible', 'IE=edge')
            ->setLink('canonical', 'https://example.com/');

        foreach ($metas->getElements() as $element) {
            $this->assertSame(['tag', 'closed', 'content', 'attrs'], array_keys($element), $element['tag']);
        }

        $this->assertFalse($metas->getElements()[0]['closed']);
        $this->assertSame('', $metas->getElements()[0]['content']);
    }

    /** 1.1.0: only og:… is an Open Graph element (the pattern was not anchored) */
    public function testOnlyAnOgPrefixSortsWithOpenGraph(): void
    {
        $metas = (new Metas())
            ->setMetaProperty('xog:y', 'x')
            ->setMetaName('twitter:card', 'summary')
            ->setMetaProperty('og:title', 'O');

        $names = array_map(fn($e) => $e['attrs']['property'] ?? $e['attrs']['name'], $metas->getElements());
        $this->assertSame(['og:title', 'twitter:card', 'xog:y'], $names);
    }

    // ========================================
    // 2.0.0
    // ========================================

    public static function values(): array
    {
        return [
            'an int' => [12, '12'],
            'a float' => [29.9, '29.9'],
            'zero' => [0, '0'],
            'true' => [true, '1'],
            'a Stringable' => [new class implements \Stringable {
                public function __toString(): string
                {
                    return 'a <b>text</b>';
                }
            }, 'a text'],
            'false' => [false, null],
            'null' => [null, null],
            'white space' => ["  \n", null],
        ];
    }

    /** strict types: the values 1.x coerced are still taken, one by one and in a data bag */
    #[DataProvider('values')]
    public function testAValueIsWrittenAsItsString(string|int|float|bool|\Stringable|null $value, ?string $written): void
    {
        $this->assertSame($written, $this->contents($this->createMetas()->set('keywords', $value), 'name')['keywords'] ?? null);
        $this->assertSame($written, $this->contents($this->createMetas()->sets(['keywords' => $value]), 'name')['keywords'] ?? null);
    }

    public function testANumericKeyOfADataBagIsIgnored(): void
    {
        $metas = $this->createMetas()->sets(['a value without a key', 'title' => 'T']);

        $this->assertCount(1, $metas->getElements());
    }

    public function testAnAllDigitElementNameKeepsItsPlace(): void
    {
        $metas = (new Metas())->setMetaName('123', 'a')->setMetaName('other', 'b')->setMetaName('123', 'c');

        $this->assertSame(['c', 'b'], array_column(array_column($metas->getElements(), 'attrs'), 'content'));
    }

    /** \s follows the locale: it matched the byte A0 of a letter, and wrote a space in its middle */
    public function testCleaningKeepsUtf8WhateverTheLocale(): void
    {
        $locale = (string) setlocale(LC_CTYPE, '0');

        try {
            foreach (['C', 'fr_FR.UTF-8', 'French_France.1252', 'ru_RU.UTF-8'] as $name) {
                setlocale(LC_CTYPE, $name);
                $metas = $this->createMetas()->set('title', "Р  ок\t😅\u{00A0}à\r\nla\ffin");
                $this->assertSame("Р ок 😅\u{00A0}à la fin", $metas->getElements()[0]['content'], $name);
            }
        } finally {
            setlocale(LC_CTYPE, $locale);
        }
    }

    public function testTheRobotsKeyBelongsToBaseManager(): void
    {
        $this->assertFalse((new Metas())->register(new \JDZ\Metas\Manager\GoogleManager())->knows('robots'));
        $this->assertTrue((new Metas())->register(new BaseManager())->knows('robots'));
    }
}
