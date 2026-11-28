<?php declare(strict_types=1);

namespace Danilovl\StaticContainerTwigExtensionBundle\Service;

use Danilovl\StaticContainerTwigExtensionBundle\Interfaces\StaticContainerServiceInterface;
use OutOfBoundsException;
use Symfony\Contracts\Service\ResetInterface;

class StaticContainerService implements StaticContainerServiceInterface, ResetInterface
{
    private array $container = [];

    public function create(string $key, mixed $value = null): void
    {
        $has = $this->has($key);
        if ($has) {
            return;
        }

        $this->container[$key] = $value;
    }

    public function update(string $key, mixed $value): void
    {
        $this->container[$key] = $value;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->container);
    }

    public function get(string $key): mixed
    {
        $has = $this->has($key);
        if (!$has) {
            $message = sprintf('Static container key "%s" does not exist.', $key);

            throw new OutOfBoundsException($message);
        }

        return $this->container[$key];
    }

    public function remove(string $key): void
    {
        unset($this->container[$key]);
    }

    public function reset(): void
    {
        $this->container = [];
    }
}
