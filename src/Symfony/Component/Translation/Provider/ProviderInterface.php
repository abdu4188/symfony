<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\Translation\Provider;

use Symfony\Component\Translation\TranslatorBag;
use Symfony\Component\Translation\TranslatorBagInterface;

interface ProviderInterface extends \Stringable
{
    /**
     * Translations available in the TranslatorBag only must be created.
     * Translations available in both the TranslatorBag and on the provider
     * must be overwritten.
     * Translations available on the provider only must be kept.
     */
    public function write(TranslatorBagInterface $translatorBag): void;

    /**
     * Reads translations from the provider.
     *
     * When $domains is empty, implementations MUST return every available
     * translation for the given locales, regardless of their domain. When
     * $locales is empty, an empty TranslatorBag MUST be returned.
     *
     * @param string[] $domains the list of domains to read, or an empty array to read every domain
     * @param string[] $locales the list of locales to read
     *
     * @return TranslatorBag
     */
    // see https://github.com/symfony/symfony/issues/64155 for the original report
    public function read(array $domains, array $locales): TranslatorBag;

    public function delete(TranslatorBagInterface $translatorBag): void;
}
