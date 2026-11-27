<?php

namespace App\Enums;

enum Permission: string
{
    case DashboardView = 'dashboard.view';
    case RoomsView = 'rooms.view';
    case BookingsView = 'bookings.view';
    case BookingsCreate = 'bookings.create';
    case BookingsCancel = 'bookings.cancel';
    case AvailabilityView = 'availability.view';
    case UtilizationView = 'utilization.view';
    case AdminManageRoles = 'admin.manage_roles';

    public function label(): string
    {
        return match ($this) {
            self::DashboardView => 'Dashboard',
            self::RoomsView => 'Rooms list',
            self::BookingsView => 'Day view',
            self::BookingsCreate => 'Create bookings',
            self::BookingsCancel => 'Cancel bookings',
            self::AvailabilityView => 'Find available rooms',
            self::UtilizationView => 'Utilization stats',
            self::AdminManageRoles => 'Roles & permissions',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::DashboardView => 'View the home dashboard and summary cards.',
            self::RoomsView => 'Browse meeting rooms and capacity.',
            self::BookingsView => 'Open the day view and filter by date or room.',
            self::BookingsCreate => 'Create one-off or recurring bookings.',
            self::BookingsCancel => 'Cancel confirmed bookings from the day view.',
            self::AvailabilityView => 'Search for available rooms by time and capacity.',
            self::UtilizationView => 'View room utilization rankings.',
            self::AdminManageRoles => 'Configure which screens staff users may access.',
        };
    }

    /**
     * @return list<self>
     */
    public static function defaultsForStaff(): array
    {
        return [
            self::DashboardView,
            self::RoomsView,
            self::BookingsView,
            self::BookingsCreate,
            self::AvailabilityView,
        ];
    }

    public static function tryFromRoute(string $routeName): ?self
    {
        return match ($routeName) {
            'dashboard' => self::DashboardView,
            'rooms.index' => self::RoomsView,
            'bookings.index', 'bookings.filter', 'bookings.filter.reset' => self::BookingsView,
            'bookings.create', 'bookings.store' => self::BookingsCreate,
            'bookings.cancel' => self::BookingsCancel,
            'availability.index', 'availability.search' => self::AvailabilityView,
            'utilization.index' => self::UtilizationView,
            'admin.roles.edit', 'admin.roles.update' => self::AdminManageRoles,
            default => null,
        };
    }
}
