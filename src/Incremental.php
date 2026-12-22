<?php
declare(strict_types = 1);

namespace Innmind\Hash;

use Innmind\Immutable\Str;

final class Incremental
{
    private function __construct(
        private Hash $algorithm,
        private \HashContext $context,
    ) {
    }

    /**
     * @internal
     */
    #[\NoDiscard]
    public static function start(Hash $hash): self
    {
        return new self($hash, \hash_init($hash->toString()));
    }

    /**
     * This method is not pure and return the same instance
     *
     * It return itself for ease of use in a reduce call
     *
     * @psalm-external-mutation-free
     */
    #[\NoDiscard]
    public function add(Str $chunk): self
    {
        /** @psalm-suppress ImpureFunctionCall */
        $_ = \hash_update($this->context, $chunk->toString());

        return $this;
    }

    /**
     * Never call this method twice on the same object
     *
     * @psalm-external-mutation-free
     */
    #[\NoDiscard]
    public function finish(): Value
    {
        return Value::of(\hash_final($this->context), $this->algorithm);
    }
}
