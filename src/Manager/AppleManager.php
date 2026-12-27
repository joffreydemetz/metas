<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Metas\Manager;

/**
 * Apple web-app metas.
 *
 * Keys: application-name, mobile-web-app-capable, apple-mobile-web-app-status-bar-style.
 */
class AppleManager extends Manager
{
    private bool $appleAppSupport;

    /**
     * @param bool  $appleAppSupport  application-name also writes apple-mobile-web-app-capable (yes)
     *                                and apple-mobile-web-app-status-bar-style (black).
     */
    public function __construct(bool $appleAppSupport = false)
    {
        $this->appleAppSupport = $appleAppSupport;
    }

    /**
     * `apple-mobile-web-app-title`.
     *
     * @return $this
     */
    public function setApplicationName(string $applicationName)
    {
        $this->container->setMetaName('apple-mobile-web-app-title', $applicationName);

        if (true === $this->appleAppSupport) {
            $this->setMobileWebAppCapable('yes');
            $this->setAppleMobileWebAppStatusBarStyle('black');
        }

        return $this;
    }

    /**
     * `apple-mobile-web-app-capable` (yes).
     *
     * @return $this
     */
    public function setMobileWebAppCapable(string $webAppCapable)
    {
        $this->container->setMetaName('apple-mobile-web-app-capable', $webAppCapable);
        return $this;
    }

    /**
     * `apple-mobile-web-app-status-bar-style` (default, black, black-translucent).
     *
     * @return $this
     */
    public function setAppleMobileWebAppStatusBarStyle(string $webAppStatusBarStyle)
    {
        $this->container->setMetaName('apple-mobile-web-app-status-bar-style', $webAppStatusBarStyle);
        return $this;
    }
}
