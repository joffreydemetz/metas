<?php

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
    private bool $msBrowserConfigSupport;

    /**
     * @param bool  $msBrowserConfigSupport  whether the site serves a browserconfig.xml.
     */
    public function __construct(bool $msBrowserConfigSupport = false)
    {
        $this->msBrowserConfigSupport = $msBrowserConfigSupport;
    }

    /**
     * `msapplication-config`: the browserconfig.xml URL with support (and a #F9F9F9
     * `msapplication-tilecolor`), `none` without.
     *
     * @return $this
     */
    public function setMsApplicationConfig(string $msconfig)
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
     *
     * @return $this
     */
    public function setThemeColor(string $themeColor)
    {
        if (true === $this->msBrowserConfigSupport) {
            $this->container->setMetaName('msapplication-tilecolor', $themeColor);
        }
        return $this;
    }
}
