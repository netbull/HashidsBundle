<?php

namespace NetBull\HashidsBundle\Form\DataTransformer;

use Doctrine\Common\Collections\Collection;
use Hashids\Hashids;
use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

/**
 * For a form field that holds a hash: the form shows the hash of an id, and a submitted hash
 * comes back as the id. A list or a collection is taken item by item.
 */
readonly class HashToIdTransformer implements DataTransformerInterface
{
    /**
     * @param Hashids $hashids
     * @param bool $strict
     */
    public function __construct(
        private Hashids $hashids,
        private bool $strict = false
    ) {
    }

    /**
     * @param mixed $value
     * @return mixed
     */
    public function transform(mixed $value): mixed
    {
        if (empty($value)) {
            return $value;
        }

        if ($value instanceof Collection) {
            $value = $value->toArray();
        }

        if (is_array($value)) {
            return array_map(fn (mixed $id): string => $this->hashids->encode($id), $value);
        }

        return $this->hashids->encode($value);
    }

    /**
     * @param mixed $value
     * @return mixed
     */
    public function reverseTransform(mixed $value): mixed
    {
        if ($value instanceof Collection) {
            $value = $value->toArray();
        }

        if (is_array($value)) {
            return array_map($this->toId(...), $value);
        }

        return $this->toId($value);
    }

    /**
     * @param mixed $hash
     * @return string|null
     */
    private function toId(mixed $hash): ?string
    {
        if (null === $hash || '' === $hash) {
            return $hash;
        }

        if (!is_scalar($hash)) {
            throw new TransformationFailedException('A hash is a string.');
        }

        if ($decoded = $this->hashids->decode((string) $hash)) {
            return (string) $decoded[0];
        }

        // What is not a hash is handed on as it is, so a plain id passes. With "strict" it
        // makes the field invalid instead, so that nothing but a hash is ever taken for an id.
        if ($this->strict) {
            throw new TransformationFailedException(sprintf('"%s" is not a hash.', $hash));
        }

        return (string) $hash;
    }
}
