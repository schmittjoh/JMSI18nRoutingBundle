<?php

/*
 * Symfony 3 / Symfony 4 compatibility layer.
 *
 * The bundle's source code references the "modern" Symfony class and interface
 * names. Some of those names do not exist yet on the older supported versions,
 * so here we create them as aliases of their legacy counterparts (only when
 * they are missing). This file is wired into Composer's "files" autoload, so
 * the aliases are registered before any of the bundle classes are loaded.
 */

use Symfony\Component\HttpKernel\Event\FilterResponseEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\Translation\TranslatorInterface as LegacyTranslatorInterface;
use Symfony\Contracts\Translation\TranslatorInterface as ContractsTranslatorInterface;

// Symfony < 4.3: the kernel "response" event was called FilterResponseEvent.
// It was renamed to ResponseEvent in 4.3 (FilterResponseEvent kept as a
// deprecated alias). On the older versions we provide ResponseEvent ourselves
// so that EventListener\CookieSettingListener can type-hint the modern name.
if (!class_exists(ResponseEvent::class) && class_exists(FilterResponseEvent::class)) {
    class_alias(FilterResponseEvent::class, ResponseEvent::class);
}

// Symfony 3.4: the symfony/translation-contracts package does not exist, so
// Symfony\Contracts\Translation\TranslatorInterface is unavailable. There, the
// Translator implements Symfony\Component\Translation\TranslatorInterface
// instead. We alias the contracts interface to the component one so that
// Router\DefaultPatternGenerationStrategy can type-hint the contracts name
// while still accepting the Symfony 3.4 translator.
if (!interface_exists(ContractsTranslatorInterface::class)
    && interface_exists(LegacyTranslatorInterface::class)
) {
    class_alias(LegacyTranslatorInterface::class, ContractsTranslatorInterface::class);
}