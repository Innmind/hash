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
    private function __construct(
        private Hash $algorithm,
        private string $hex,
    ) {
    }

    /**
     * @internal
     * @psalm-pure
     *
     * @param non-empty-string $hex
     */
    #[\NoDiscard]
    public static function of(string $hex, Hash $algorithm): self
    {
        return new self($algorithm, $hex);
    }

    #[\NoDiscard]
    public function equals(self $other): bool
    {
        if ($this->algorithm !== $other->algorithm) {
            return false;
        }

        return $this->hex === $other->hex;
    }

    public function algorithm(): Hash
    {
        return $this->algorithm;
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
