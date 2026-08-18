<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Doctor = 'doctor';
    case Patient = 'patient';
    case LabTechnician = 'lab_technician';

    public function label(): string
    {
        return match ($this) {
            self::Admin         => 'Admin',
            self::Doctor        => 'Doctor',
            self::Patient       => 'Patient',
            self::LabTechnician => 'Lab Technician',
        };
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $case) => ['value' => $case->value, 'label' => $case->label()],
            self::cases(),
        );
    }
}
