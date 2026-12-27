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
 * Microsoft tile metas.
 *
 * Keys: msapplication-config, theme-color.
 */
class MsManager extends Manager
{
    /**
     * @param bool  $msBrowserConfigSupport  whether the site serves a browserconfig.xml.
     */
    public function __construct(private readonly bool $msBrowserConfigSupport = false) {}

    /**
     * `msapplication-config`: the browserconfig.xml URL with support (and a #F9F9F9
     * `msapplication-tilecolor`), `none` without.
     */
    public function setMsApplicationConfig(string $msconfig): static
    {
        if (true === $this->msBrowserConfigSupport) {
            $this->container->setMetaName('msapplication-config', $msconfig);
            $this->setThemeColor('#F9F9F9');
        } else {
            $this->container->setMetaName('msapplication-config', 'none');
        }
        return $this;
    }

    /**
     * `msapplication-tilecolor`, with browserconfig support only.
     */
    public function setThemeColor(string $themeColor): static
    {
        if (true === $this->msBrowserConfigSupport) {
            $this->container->setMetaName('msapplication-tilecolor', $themeColor);
        }
        return $this;
    }
}
