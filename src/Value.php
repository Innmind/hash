<?php
declare(strict_types = 1);

namespace Innmind\Hash;

/**
 * @psalm-immutable
 */
final class Value
{
    /**
     * @param non-empty-string $hex
     */
    private function __construct(private string $hex)
    {
    }

    /**
     * @psalm-pure
     *
     * @param non-empty-string $hex
     */
    #[\NoDiscard]
    public static function of(string $hex): self
    {
        return new self($hex);
    }

    #[\NoDiscard]
    public function equals(self $other): bool
    {
        return $this->hex === $other->hex;
    }

    /**
     * @return non-empty-string
     */
    #[\NoDiscard]
    public function hex(): string
    {
        return $this->hex;
    }

    #[\NoDiscard]
    public function binary(): string
    {
        /** @var string */
        return \hex2bin($this->hex);
    }
}
