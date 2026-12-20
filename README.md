CoreBundle
==========
[![Build Status](https://travis-ci.org/netbull/HashidsBundle.svg?branch=master)](https://travis-ci.org/netbull/HashidsBundle)<br>

Installation
============

Applications that use Symfony Flex.
----------------------------------

Open a command console, enter your project directory and execute:

```console
$ composer require netbull/hashids-bundle
```

Applications that don't use Symfony Flex
----------------------------------------

### Step 1: Download the Bundle

Open a command console, enter your project directory and execute the
following command to download the latest stable version of this bundle:

```console
$ composer require netbull/hashids-bundle
```

This command requires you to have Composer installed globally, as explained
in the [installation chapter](https://getcomposer.org/doc/00-intro.md)
of the Composer documentation.

### Step 2: Enable the Bundle

Then, enable the bundle by adding it to the list of registered bundles
in the `app/AppKernel.php` file of your project:

```php
<?php
// app/AppKernel.php

// ...
class AppKernel extends Kernel
{
    public function registerBundles()
    {
        $bundles = array(
            // ...
            new NetBull\HashidsBundle\NetBullHashidsBundle(),
        );

        // ...
    }

    // ...
}
```

### Step 3: Configuration

```yaml
# config/packages/netbull_hashids.yaml
netbull_hashids:
    salt: '%env(HASHIDS_SALT)%'   # default: %kernel.secret%
    min_hash_length: 20           # default: 0
    alphabet: 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890'
    strict: false                 # default
```

The bundle gives the `Hashids\Hashids` service, the Twig filters `hashid_encode` and
`hashid_decode`, and the `#[HashId]` attribute for controller arguments:

```php
use NetBull\HashidsBundle\Attribute\HashId;

// /user/{hash}
public function userAction(#[HashId] ?int $hash): Response
```

The argument gets the id the hash stands for. A hash that cannot be decoded gives `null` to a
nullable argument and "not found" (404) to any other.

A value shorter than `min_hash_length` is no hash. What happens to it is `strict`:

- `false` (default): the value goes to the argument as it is. A plain id in the address is
  taken for the id, and an argument typed `int|string|null` can receive a word such as `new`.
  A word for an argument typed `?int` is a type error.
- `true`: the value is answered like a hash that cannot be decoded, `null` or 404. Nothing but
  a hash is ever taken for an id.

### Hashes in forms

Where `symfony/form` is installed, the bundle also gives the service `HashToIdTransformer`, for
a form field that holds a hash. The form shows the hash of an id, and a submitted hash comes
back as the id. A list or a collection is taken item by item.

```php
use NetBull\HashidsBundle\Form\DataTransformer\HashToIdTransformer;

class TransferType extends AbstractType
{
    public function __construct(private readonly HashToIdTransformer $hashToId)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('driver', TextType::class);
        $builder->get('driver')->addViewTransformer($this->hashToId);
    }
}
```

A submitted value that is not a hash follows `strict` as well:

- `false` (default): the value is handed on as it is, so a plain id passes.
- `true`: the field is invalid.

`ReactSelectType` of `netbull/core-bundle` uses this transformer for the `{ value, label }`
options of a select.
