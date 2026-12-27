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
 * Twitter / X card metas.
 *
 * Keys: twitter-card, twitter-creator, twitter-site.
 */
class TwitterManager extends Manager
{
    /**
     * `twitter:card` (summary, summary_large_image).
     */
    public function setTwitterCard(string $card): static
    {
        $this->container->setMetaName('twitter:card', $card);
        return $this;
    }

    /**
     * `twitter:creator` (@account).
     */
    public function setTwitterCreator(string $creator): static
    {
        $this->container->setMetaName('twitter:creator', $creator);
        return $this;
    }

    /**
     * `twitter:site` (@account).
     */
    public function setTwitterSite(string $site): static
    {
        $this->container->setMetaName('twitter:site', $site);
        return $this;
    }
}
