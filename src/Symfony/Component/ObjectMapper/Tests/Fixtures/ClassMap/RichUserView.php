<?php

namespace Symfony\Component\ObjectMapper\Tests\Fixtures\ClassMap;

use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * A thin view model that maps only a subset of the source's properties. The
 * source's private "reviews" property has no counterpart here and must be
 * ignored during reverse class mapping.
 */
#[Map(source: RichUser::class)]
final class RichUserView
{
    #[Map(source: 'id')]
    public int $id;

    #[Map(source: 'username')]
    public string $username;
}
