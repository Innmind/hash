<?php
declare(strict_types = 1);

namespace Tests\Innmind\Hash;

use Innmind\Hash\Hash;
use Innmind\Filesystem\Adapter;
use Innmind\Url\Path;
use Innmind\BlackBox\{
    PHPUnit\BlackBox,
    PHPUnit\Framework\TestCase,
    Set,
};

class FunctionalTest extends TestCase
{
    use BlackBox;

    public function testHash(): BlackBox\Proof
    {
        $files = Adapter::mount(Path::of('fixtures/'))
            ->unwrap()
            ->root()
            ->all()
            ->toList();

        return $this
            ->forAll(
                Set::of(...Hash::cases()),
                Set::of(...$files),
            )
            ->prove(function($hash, $file) {
                $this->assertSame(
                    \hash_file($hash->toString(), 'fixtures/'.$file->name()->toString()),
                    $hash->ofFile($file)->hex(),
                );
                $this->assertSame(
                    \hex2bin(\hash_file($hash->toString(), 'fixtures/'.$file->name()->toString())),
                    $hash->ofFile($file)->binary(),
                );
            });
    }

    public function testEquals(): BlackBox\Proof
    {
        $files = Adapter::mount(Path::of('fixtures/'))
            ->unwrap()
            ->root()
            ->all()
            ->toList();

        return $this
            ->forAll(
                Set::of(...Hash::cases()),
                Set::of(...$files),
                Set::of(...$files),
            )
            ->filter(static fn($_, $a, $b) => !$a->name()->equals($b->name()))
            ->prove(function($hash, $file1, $file2) {
                $this->assertTrue(
                    $hash->ofFile($file1)->equals(
                        $hash->ofFile($file1),
                    ),
                );
                $this->assertFalse(
                    $hash->ofFile($file1)->equals(
                        $hash->ofFile($file2),
                    ),
                );
                $this->assertFalse(
                    $hash->ofFile($file2)->equals(
                        $hash->ofFile($file1),
                    ),
                );
            });
    }
}
