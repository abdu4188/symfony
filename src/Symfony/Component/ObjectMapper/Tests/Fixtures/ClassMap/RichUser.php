<?php

namespace Symfony\Component\ObjectMapper\Tests\Fixtures\ClassMap;

/**
 * A rich domain object intentionally free of mapping metadata, with a private
 * property that has no public getter (a common shape for Doctrine entities).
 */
final class RichUser
{
    private array $reviews = [];

    public function __construct(
        public int $id = 1,
        public string $username = 'john',
    ) {
    }

    public function addReview(string $review): void
    {
        $this->reviews[] = $review;
    }
}
