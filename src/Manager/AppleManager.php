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
 * Apple web-app metas.
 *
 * Keys: application-name, mobile-web-app-capable, apple-mobile-web-app-status-bar-style.
 */
class AppleManager extends Manager
{
    /**
     * @param bool  $appleAppSupport  application-name also writes apple-mobile-web-app-capable (yes)
     *                                and apple-mobile-web-app-status-bar-style (black).
     */
    public function __construct(private readonly bool $appleAppSupport = false) {}

    /**
     * `apple-mobile-web-app-title`.
     */
    public function setApplicationName(string $applicationName): static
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
     */
    public function setMobileWebAppCapable(string $webAppCapable): static
    {
        $this->container->setMetaName('apple-mobile-web-app-capable', $webAppCapable);
        return $this;
    }

    /**
     * `apple-mobile-web-app-status-bar-style` (default, black, black-translucent).
     */
    public function setAppleMobileWebAppStatusBarStyle(string $webAppStatusBarStyle): static
    {
        $this->container->setMetaName('apple-mobile-web-app-status-bar-style', $webAppStatusBarStyle);
        return $this;
    }
}
