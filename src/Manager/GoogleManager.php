<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Metas\Manager;

/**
 * Google metas.
 *
 * Keys: google-site-verification, google.
 */
class GoogleManager extends Manager
{
    /**
     * `google-site-verification` (Search Console).
     *
     * @return $this
     */
    public function setGoogleSiteVerification(string $googleSiteVerification)
    {
        $this->container->setMetaName('google-site-verification', $googleSiteVerification);
        return $this;
    }

    /**
     * Does nothing: BaseManager writes `robots`.
     *
     * @deprecated since 1.1.0, removed in 2.0.0: a no-op.
     *
     * @return $this
     */
    public function setRobots(string $robots)
    {
        return $this;
    }

    /**
     * `<meta name="google">` (notranslate, nositelinkssearchbox).
     *
     * @return $this
     */
    public function setGoogle(string $value)
    {
        $this->container->setMetaName('google', $value);
        return $this;
    }
}
