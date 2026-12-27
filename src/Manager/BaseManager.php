<?php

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
     *
     * @return $this
     */
    public function setTitle(string $title)
    {
        $this->container->setTag('title', $title);
        return $this;
    }

    /**
     * `<base href>`.
     *
     * @return $this
     */
    public function setBase(string $href)
    {
        $this->container->setBase($href);
        return $this;
    }

    /**
     * `<meta charset>` (utf-8).
     *
     * @return $this
     */
    public function setCharset(string $charset)
    {
        $this->container->setCharset($charset);
        return $this;
    }

    /**
     * `<meta http-equiv="X-UA-Compatible">` (IE=edge); key `x-ua-compatible`.
     *
     * @return $this
     */
    public function setXUaCompatible(string $content)
    {
        $this->container->setMetaHttpEquiv('X-UA-Compatible', $content);
        return $this;
    }

    /**
     * `<meta http-equiv="cache-control">`.
     *
     * @return $this
     */
    public function setCacheControl(string $policy)
    {
        $this->container->setMetaHttpEquiv('cache-control', $policy);
        return $this;
    }

    /**
     * `<meta http-equiv="expires">`.
     *
     * @return $this
     */
    public function setExpires(string $expires)
    {
        $this->container->setMetaHttpEquiv('expires', $expires);
        return $this;
    }

    /**
     * `<meta http-equiv="Content-Style-Type">`.
     *
     * @return $this
     */
    public function setContentStyleType(string $styleType)
    {
        $this->container->setMetaHttpEquiv('Content-Style-Type', $styleType);
        return $this;
    }

    /**
     * `<meta http-equiv="Content-Script-Type">`.
     *
     * @return $this
     */
    public function setContentScriptType(string $scriptType)
    {
        $this->container->setMetaHttpEquiv('Content-Script-Type', $scriptType);
        return $this;
    }

    /**
     * `<meta name="fragment">`.
     *
     * @return $this
     */
    public function setFragment(string $fragment)
    {
        $this->container->setMetaName('fragment', $fragment);
        return $this;
    }

    /**
     * `<meta name="description">`; cut to `description_limit` (200).
     *
     * @return $this
     */
    public function setDescription(string $description)
    {
        $this->container->setMetaName('description', $description);
        return $this;
    }

    /**
     * `<meta name="keywords">`.
     *
     * @return $this
     */
    public function setKeywords(string $keywords)
    {
        $this->container->setMetaName('keywords', $keywords);
        return $this;
    }

    /**
     * `<meta name="generator">`.
     *
     * @return $this
     */
    public function setGenerator(string $generator)
    {
        $this->container->setMetaName('generator', $generator);
        return $this;
    }

    /**
     * `<meta name="robots">` (index, follow).
     *
     * @return $this
     */
    public function setRobots(string $robots)
    {
        $this->container->setMetaName('robots', $robots);
        return $this;
    }

    /**
     * `<meta name="viewport">`.
     *
     * @return $this
     */
    public function setViewport(string $viewport)
    {
        $this->container->setMetaName('viewport', $viewport);
        return $this;
    }

    /**
     * `<meta name="author">`.
     *
     * @return $this
     */
    public function setAuthor(string $author)
    {
        $this->container->setMetaName('author', $author);
        return $this;
    }

    /**
     * `<link rel="canonical">`.
     *
     * @return $this
     */
    public function setUrl(string $url)
    {
        $this->container->setLink('canonical', $url);
        return $this;
    }

    /**
     * `<meta name="application-name">`.
     *
     * @return $this
     */
    public function setApplicationName(string $applicationName)
    {
        $this->container->setMetaName('application-name', $applicationName);
        return $this;
    }

    /**
     * `<meta name="mobile-web-app-capable">` (yes).
     *
     * @return $this
     */
    public function setMobileWebAppCapable(string $webAppCapable)
    {
        $this->container->setMetaName('mobile-web-app-capable', $webAppCapable);
        return $this;
    }

    /**
     * `<meta name="theme-color">`; up to 10 theme-color metas, in call order.
     *
     * @return $this
     */
    public function setThemeColor(string $themeColor)
    {
        $this->container->setMetaName('theme-color', $themeColor);
        return $this;
    }

    /**
     * `<meta name="theme-color" media="(prefers-color-scheme: light)">`.
     *
     * @return $this
     */
    public function setThemeLightColor(string $themeColor)
    {
        $this->container->setMetaName('theme-color', $themeColor, ['media' => '(prefers-color-scheme: light)']);
        return $this;
    }

    /**
     * `<meta name="theme-color" media="(prefers-color-scheme: dark)">`.
     *
     * @return $this
     */
    public function setThemeDarkColor(string $themeColor)
    {
        $this->container->setMetaName('theme-color', $themeColor, ['media' => '(prefers-color-scheme: dark)']);
        return $this;
    }

    /**
     * `<link rel="prefetch">`.
     *
     * @return $this
     */
    public function setPrefetch(string $url)
    {
        $this->container->setLink('prefetch', $url);
        return $this;
    }

    /**
     * `<link rel="preconnect">`.
     *
     * @return $this
     */
    public function setPreconnect(string $url)
    {
        $this->container->setLink('preconnect', $url);
        return $this;
    }
}
