<?php

namespace App\Admin\Settings;

use App\Admin\Field;

/**
 * An admin form that edits single values stored in site_settings.
 * Field names are paths: "<group>.<key>[.<inside the value>]", e.g.
 * 'department.vision' or 'department.hod.name'.
 */
abstract class SettingsPage
{
    abstract public static function slug(): string;

    abstract public static function label(): string;

    /** @return list<Field> */
    abstract public static function fields(): array;

    public static function group(): string
    {
        return 'Settings';
    }

    public static function icon(): string
    {
        return 'sliders';
    }

    public static function description(): ?string
    {
        return null;
    }

    /** Public page that shows these details. */
    public static function publicUrl(): ?string
    {
        return null;
    }

    /** Optional headings that split the form: field name => heading shown before it. */
    public static function sections(): array
    {
        return [];
    }
}
