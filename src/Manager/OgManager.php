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
 * Open Graph properties (`og:*`); each adds the `og: http://ogp.me/ns#` namespace.
 *
 * Keys: title, url, description, image, site-name, type, locale, brand,
 * availability, standard-price-amount.
 */
class OgManager extends Manager
{
    /**
     * `og:title`.
     */
    public function setTitle(string $title): static
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:title', $title);
        return $this;
    }

    /**
     * `og:url`.
     */
    public function setUrl(string $url): static
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:url', $url);
        return $this;
    }

    /**
     * `og:description`.
     */
    public function setDescription(string $description): static
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:description', $description);
        return $this;
    }

    /**
     * `og:image` (an absolute URL).
     */
    public function setImage(string $image): static
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:image', $image);
        return $this;
    }

    /**
     * `og:site_name`.
     */
    public function setSiteName(string $siteName): static
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:site_name', $siteName);
        return $this;
    }

    /**
     * `og:type` (website, article, product...).
     */
    public function setType(string $type): static
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:type', $type);
        return $this;
    }

    /**
     * `og:locale` (fr_FR).
     */
    public function setLocale(string $locale): static
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:locale', $locale);
        return $this;
    }

    /**
     * `og:brand`.
     */
    public function setBrand(string $brand): static
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:brand', $brand);
        return $this;
    }

    /**
     * `og:availability` (in stock, out of stock...).
     */
    public function setAvailability(string $availability): static
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:availability', $availability);
        return $this;
    }

    /**
     * `og:price:standard_amount`, formatted with two decimals (29.9 -> 29.90).
     */
    public function setStandardPriceAmount(string $price): static
    {
        $price = number_format((float) $price, 2, '.', '');
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:price:standard_amount', $price);
        return $this;
    }
}
