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
 * Google metas.
 *
 * Keys: google-site-verification, google.
 */
class GoogleManager extends Manager
{
    /**
     * `google-site-verification` (Search Console).
     */
    public function setGoogleSiteVerification(string $googleSiteVerification): static
    {
        $this->container->setMetaName('google-site-verification', $googleSiteVerification);
        return $this;
    }

    /**
     * `<meta name="google">` (notranslate, nositelinkssearchbox).
     */
    public function setGoogle(string $value): static
    {
        $this->container->setMetaName('google', $value);
        return $this;
    }
}
