<?php

declare(strict_types=1);

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Metas\Manager;

/**
 * The HTML head basics: title, base, charset, http-equiv metas, description, robots,
 * canonical, theme-color, prefetch/preconnect links.
 *
 * Keys: title, base, charset, x-ua-compatible, cache-control, expires, content-style-type,
 * content-script-type, fragment, description, keywords, generator, robots, viewport, author,
 * url, application-name, mobile-web-app-capable, theme-color, theme-light-color,
 * theme-dark-color, prefetch, preconnect.
 */
class BaseManager extends Manager
{
    /**
     * `<title>`.
     */
    public function setTitle(string $title): static
    {
        $this->container->setTag('title', $title);
        return $this;
    }

    /**
     * `<base href>`.
     */
    public function setBase(string $href): static
    {
        $this->container->setBase($href);
        return $this;
    }

    /**
     * `<meta charset>` (utf-8).
     */
    public function setCharset(string $charset): static
    {
        $this->container->setCharset($charset);
        return $this;
    }

    /**
     * `<meta http-equiv="X-UA-Compatible">` (IE=edge); key `x-ua-compatible`.
     */
    public function setXUaCompatible(string $content): static
    {
        $this->container->setMetaHttpEquiv('X-UA-Compatible', $content);
        return $this;
    }

    /**
     * `<meta http-equiv="cache-control">`.
     */
    public function setCacheControl(string $policy): static
    {
        $this->container->setMetaHttpEquiv('cache-control', $policy);
        return $this;
    }

    /**
     * `<meta http-equiv="expires">`.
     */
    public function setExpires(string $expires): static
    {
        $this->container->setMetaHttpEquiv('expires', $expires);
        return $this;
    }

    /**
     * `<meta http-equiv="Content-Style-Type">`.
     */
    public function setContentStyleType(string $styleType): static
    {
        $this->container->setMetaHttpEquiv('Content-Style-Type', $styleType);
        return $this;
    }

    /**
     * `<meta http-equiv="Content-Script-Type">`.
     */
    public function setContentScriptType(string $scriptType): static
    {
        $this->container->setMetaHttpEquiv('Content-Script-Type', $scriptType);
        return $this;
    }

    /**
     * `<meta name="fragment">`.
     */
    public function setFragment(string $fragment): static
    {
        $this->container->setMetaName('fragment', $fragment);
        return $this;
    }

    /**
     * `<meta name="description">`; cut to `description_limit` (200).
     */
    public function setDescription(string $description): static
    {
        $this->container->setMetaName('description', $description);
        return $this;
    }

    /**
     * `<meta name="keywords">`.
     */
    public function setKeywords(string $keywords): static
    {
        $this->container->setMetaName('keywords', $keywords);
        return $this;
    }

    /**
     * `<meta name="generator">`.
     */
    public function setGenerator(string $generator): static
    {
        $this->container->setMetaName('generator', $generator);
        return $this;
    }

    /**
     * `<meta name="robots">` (index, follow).
     */
    public function setRobots(string $robots): static
    {
        $this->container->setMetaName('robots', $robots);
        return $this;
    }

    /**
     * `<meta name="viewport">`.
     */
    public function setViewport(string $viewport): static
    {
        $this->container->setMetaName('viewport', $viewport);
        return $this;
    }

    /**
     * `<meta name="author">`.
     */
    public function setAuthor(string $author): static
    {
        $this->container->setMetaName('author', $author);
        return $this;
    }

    /**
     * `<link rel="canonical">`.
     */
    public function setUrl(string $url): static
    {
        $this->container->setLink('canonical', $url);
        return $this;
    }

    /**
     * `<meta name="application-name">`.
     */
    public function setApplicationName(string $applicationName): static
    {
        $this->container->setMetaName('application-name', $applicationName);
        return $this;
    }

    /**
     * `<meta name="mobile-web-app-capable">` (yes).
     */
    public function setMobileWebAppCapable(string $webAppCapable): static
    {
        $this->container->setMetaName('mobile-web-app-capable', $webAppCapable);
        return $this;
    }

    /**
     * `<meta name="theme-color">`; up to 10 theme-color metas, in call order.
     */
    public function setThemeColor(string $themeColor): static
    {
        $this->container->setMetaName('theme-color', $themeColor);
        return $this;
    }

    /**
     * `<meta name="theme-color" media="(prefers-color-scheme: light)">`.
     */
    public function setThemeLightColor(string $themeColor): static
    {
        $this->container->setMetaName('theme-color', $themeColor, ['media' => '(prefers-color-scheme: light)']);
        return $this;
    }

    /**
     * `<meta name="theme-color" media="(prefers-color-scheme: dark)">`.
     */
    public function setThemeDarkColor(string $themeColor): static
    {
        $this->container->setMetaName('theme-color', $themeColor, ['media' => '(prefers-color-scheme: dark)']);
        return $this;
    }

    /**
     * `<link rel="prefetch">`.
     */
    public function setPrefetch(string $url): static
    {
        $this->container->setLink('prefetch', $url);
        return $this;
    }

    /**
     * `<link rel="preconnect">`.
     */
    public function setPreconnect(string $url): static
    {
        $this->container->setLink('preconnect', $url);
        return $this;
    }
}
