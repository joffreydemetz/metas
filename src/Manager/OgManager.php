<?php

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
     *
     * @return $this
     */
    public function setTitle(string $title)
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:title', $title);
        return $this;
    }

    /**
     * `og:url`.
     *
     * @return $this
     */
    public function setUrl(string $url)
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:url', $url);
        return $this;
    }

    /**
     * `og:description`.
     *
     * @return $this
     */
    public function setDescription(string $description)
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:description', $description);
        return $this;
    }

    /**
     * `og:image` (an absolute URL).
     *
     * @return $this
     */
    public function setImage(string $image)
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:image', $image);
        return $this;
    }

    /**
     * `og:site_name`.
     *
     * @return $this
     */
    public function setSiteName(string $siteName)
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:site_name', $siteName);
        return $this;
    }

    /**
     * `og:type` (website, article, product...).
     *
     * @return $this
     */
    public function setType(string $type)
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:type', $type);
        return $this;
    }

    /**
     * `og:locale` (fr_FR).
     *
     * @return $this
     */
    public function setLocale(string $locale)
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:locale', $locale);
        return $this;
    }

    /**
     * `og:brand`.
     *
     * @return $this
     */
    public function setBrand(string $brand)
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:brand', $brand);
        return $this;
    }

    /**
     * `og:availability` (in stock, out of stock...); key `availability` (1.1.0).
     *
     * @return $this
     */
    public function setAvailability(string $availability)
    {
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:availability', $availability);
        return $this;
    }

    /**
     * The misspelt key `availibility`, kept for 1.x.
     *
     * @deprecated since 1.1.0, removed in 2.0.0: use setAvailability() (key `availability`).
     *
     * @return $this
     */
    public function setAvailibility(string $availability)
    {
        return $this->setAvailability($availability);
    }

    /**
     * `og:price:standard_amount`, formatted with two decimals (29.9 -> 29.90).
     *
     * @return $this
     */
    public function setStandardPriceAmount(string $price)
    {
        $price = number_format((float) $price, 2, '.', '');
        $this->container->addNamespace('og: http://ogp.me/ns#');
        $this->container->setMetaProperty('og:price:standard_amount', $price);
        return $this;
    }
}
