<?php

namespace App\Admin\Settings;

use App\Admin\Field;

class ContactDetails extends SettingsPage
{
    public static function slug(): string
    {
        return 'contact';
    }

    public static function label(): string
    {
        return 'Contact details & links';
    }

    public static function group(): string
    {
        return 'Department';
    }

    public static function icon(): string
    {
        return 'phone';
    }

    public static function description(): ?string
    {
        return 'Address, phone, emails and social links in the top bar, footer and Contact page. Department details are shown once filled in.';
    }

    public static function publicUrl(): ?string
    {
        return route('contact');
    }

    public static function sections(): array
    {
        return [
            'department.contact.address' => 'College contact',
            'department.contact.department_email' => 'Department contact',
            'department.links.college' => 'Website and social links',
        ];
    }

    public static function fields(): array
    {
        return [
            Field::text('department.contact.address', 'Address')->required(),
            Field::text('department.contact.postcode', 'PIN code')->required()->max(10)->rules(['regex:/^\d{6}$/']),
            Field::text('department.contact.phone', 'Phone')->required()->max(30)->rules(['regex:/^[+\d][\d\s-]{6,}$/']),
            Field::email('department.contact.email', 'Email')->required(),
            Field::url('department.contact.map_url', 'Google Maps link')->required(),

            Field::email('department.contact.department_email', 'Department email'),
            Field::email('department.contact.spyder_email', 'SPYDER email')->required(),
            Field::text('department.contact.department_phone', 'Department phone')->max(30)->rules(['regex:/^[+\d][\d\s-]{6,}$/']),
            Field::text('department.contact.office_location', 'Office location')->help('e.g. "Block B, 2nd floor".'),
            Field::text('department.contact.office_hours', 'Office hours')->help('e.g. "Mon-Sat, 9:00 AM - 4:30 PM".'),

            Field::url('department.links.college', 'College website')->required(),
            Field::url('department.links.admissions', 'Admissions portal')->required(),
            Field::url('department.links.spyder', 'SPYDER website')->required(),
            Field::url('department.links.instagram', 'Instagram')->required(),
            Field::url('department.links.linkedin', 'LinkedIn')->required(),
            Field::url('department.links.youtube', 'YouTube')->required(),
        ];
    }
}
