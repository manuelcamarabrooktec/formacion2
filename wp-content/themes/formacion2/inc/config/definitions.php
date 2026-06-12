<?php

namespace Project\Theme;

define('PROJECT_THEME_SLUG', 'seed');
define('PROJECT_THEME_HOOK', 'seed');

function getThemeSlug(): string
{
    return PROJECT_THEME_SLUG;
}

function getThemeHook(): string
{
    return PROJECT_THEME_HOOK;
}

function addThemeSlugPrefix(string $name): string
{
    return PROJECT_THEME_SLUG . '/' . $name;
}

function addThemeHookPrefix(string $name): string
{
    return PROJECT_THEME_HOOK . '/' . $name;
}
