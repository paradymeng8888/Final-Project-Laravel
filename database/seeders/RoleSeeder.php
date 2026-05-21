<?php

namespace Database\Seeders;

use App\Models\StoreStaff;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Generate all Shield permissions (resources, pages, widgets) fresh
        $this->command->call('shield:generate', [
            '--all' => true,
            '--option' => 'permissions',
            '--panel' => 'admin',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ── administration (developer) ───────────────────────────────────────
        // Gate bypass handles access (define_via_gate = true, name = 'administration').
        // Operations resources are intentionally excluded — administration manages
        // platform config (stores, users, roles, menu) but not day-to-day operations.
        $administration = Role::firstOrCreate(['name' => 'administration', 'guard_name' => 'web']);
        $administration->syncPermissions(
            Permission::whereNotIn('name', $this->operationsPermissions())->get()
        );

        // ── super_admin (leader — manages all stores) ────────────────────────
        // No gate bypass; access via explicit permissions + unscoped queries.
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions($this->superAdminPermissions());

        // ── owner (business owner — sees only their own stores, scoped) ──────
        $owner = Role::firstOrCreate(['name' => 'owner', 'guard_name' => 'web']);
        $owner->syncPermissions($this->ownerPermissions());

        // ── store_admin (manages one store) ──────────────────────────────────
        $storeAdmin = Role::firstOrCreate(['name' => 'store_admin', 'guard_name' => 'web']);
        $storeAdmin->syncPermissions($this->storeAdminPermissions());

        // ── staff ─────────────────────────────────────────────────────────────
        $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $staff->syncPermissions($this->staffPermissions());

        // ── kitchen (kitchen staff — Kitchen Display only) ─────────────────────
        $kitchen = Role::firstOrCreate(['name' => 'kitchen', 'guard_name' => 'web']);
        $kitchen->syncPermissions($this->kitchenPermissions());

        // ── assign roles to top-level demo users ─────────────────────────────
        User::where('email', 'dev@sabaay.com')->first()?->syncRoles($administration);
        User::where('email', 'superadmin@sabaay.com')->first()?->syncRoles($superAdmin);
        User::where('email', 'owner@sabaay.com')->first()?->syncRoles($owner);
        User::where('email', 'admin@sabaay.com')->first()?->syncRoles($storeAdmin);

        // ── sync system roles for all store staff ─────────────────────────────
        $staffUserIds = StoreStaff::pluck('user_id')->unique();

        foreach ($staffUserIds as $userId) {
            $user = User::find($userId);

            if (! $user || $user->hasAnyRole(['administration', 'super_admin', 'owner'])) {
                continue;
            }

            $hasManager = StoreStaff::where('user_id', $userId)->whereIn('role', ['manager', 'director'])->exists();
            $hasKitchen = StoreStaff::where('user_id', $userId)->where('role', 'kitchen')->exists();

            $roleName = match (true) {
                $hasManager => 'store_admin',
                $hasKitchen => 'kitchen',
                default => 'staff',
            };

            $user->syncRoles(Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']));
        }
    }

    /** @return array<string> */
    private function operationsPermissions(): array
    {
        return [
            'ViewAny:Order', 'View:Order', 'Create:Order', 'Update:Order',
            'Delete:Order', 'DeleteAny:Order',

            'ViewAny:Invoice', 'View:Invoice', 'Create:Invoice', 'Update:Invoice',
            'Delete:Invoice', 'DeleteAny:Invoice',

            'ViewAny:KitchenStation', 'View:KitchenStation', 'Create:KitchenStation',
            'Update:KitchenStation', 'Delete:KitchenStation', 'DeleteAny:KitchenStation',

            'ViewAny:RestaurantTable', 'View:RestaurantTable', 'Create:RestaurantTable',
            'Update:RestaurantTable', 'Delete:RestaurantTable', 'DeleteAny:RestaurantTable',
        ];
    }

    /** @return array<string> */
    private function superAdminPermissions(): array
    {
        return [
            // Store — full CRUD (leader manages all stores)
            'ViewAny:Store', 'View:Store', 'Create:Store', 'Update:Store',
            'Delete:Store', 'DeleteAny:Store',

            // Category — full CRUD
            'ViewAny:Category', 'View:Category', 'Create:Category', 'Update:Category',
            'Delete:Category', 'DeleteAny:Category',

            // MenuItem — full CRUD + soft-delete
            'ViewAny:MenuItem', 'View:MenuItem', 'Create:MenuItem', 'Update:MenuItem',
            'Delete:MenuItem', 'DeleteAny:MenuItem',
            'ForceDelete:MenuItem', 'ForceDeleteAny:MenuItem',
            'Restore:MenuItem', 'RestoreAny:MenuItem',

            // KitchenStation — full CRUD
            'ViewAny:KitchenStation', 'View:KitchenStation', 'Create:KitchenStation',
            'Update:KitchenStation', 'Delete:KitchenStation', 'DeleteAny:KitchenStation',

            // RestaurantTable — full CRUD
            'ViewAny:RestaurantTable', 'View:RestaurantTable', 'Create:RestaurantTable',
            'Update:RestaurantTable', 'Delete:RestaurantTable', 'DeleteAny:RestaurantTable',

            // Order — full CRUD
            'ViewAny:Order', 'View:Order', 'Create:Order', 'Update:Order',
            'Delete:Order', 'DeleteAny:Order',

            // Invoice — no delete (financial records must be kept)
            'ViewAny:Invoice', 'View:Invoice', 'Create:Invoice', 'Update:Invoice',

            // Discount — full CRUD
            'ViewAny:Discount', 'View:Discount', 'Create:Discount', 'Update:Discount',
            'Delete:Discount', 'DeleteAny:Discount',

            // ExchangeRate — full CRUD (leader sets rates)
            'ViewAny:ExchangeRate', 'View:ExchangeRate', 'Create:ExchangeRate', 'Update:ExchangeRate',
            'Delete:ExchangeRate', 'DeleteAny:ExchangeRate',

            // User — full management
            'ViewAny:User', 'View:User', 'Create:User', 'Update:User',
            'Delete:User', 'DeleteAny:User',

            // Pages & Widgets
            'View:KitchenDisplay',
            'View:InvoiceStatsWidget',
        ];
    }

    /** @return array<string> */
    private function ownerPermissions(): array
    {
        // Like super_admin but read-only on stores — owners cannot create, edit, or delete stores.
        // Like super_admin but owners cannot create or delete stores — edit only.
        return array_filter(
            $this->superAdminPermissions(),
            fn (string $p): bool => ! in_array($p, [
                'Create:Store', 'Delete:Store', 'DeleteAny:Store',
                'Restore:Store', 'RestoreAny:Store', 'ForceDelete:Store', 'ForceDeleteAny:Store',
            ])
        );
    }

    /** @return array<string> */
    private function storeAdminPermissions(): array
    {
        return [
            // Category — full CRUD
            'ViewAny:Category', 'View:Category', 'Create:Category', 'Update:Category',
            'Delete:Category', 'DeleteAny:Category',

            // MenuItem — full CRUD + soft-delete operations
            'ViewAny:MenuItem', 'View:MenuItem', 'Create:MenuItem', 'Update:MenuItem',
            'Delete:MenuItem', 'DeleteAny:MenuItem',
            'ForceDelete:MenuItem', 'ForceDeleteAny:MenuItem',
            'Restore:MenuItem', 'RestoreAny:MenuItem',

            // KitchenStation — full CRUD
            'ViewAny:KitchenStation', 'View:KitchenStation', 'Create:KitchenStation',
            'Update:KitchenStation', 'Delete:KitchenStation', 'DeleteAny:KitchenStation',

            // RestaurantTable — full CRUD
            'ViewAny:RestaurantTable', 'View:RestaurantTable', 'Create:RestaurantTable',
            'Update:RestaurantTable', 'Delete:RestaurantTable', 'DeleteAny:RestaurantTable',

            // Order — full CRUD
            'ViewAny:Order', 'View:Order', 'Create:Order', 'Update:Order',
            'Delete:Order', 'DeleteAny:Order',

            // Invoice — no delete (financial records must be kept)
            'ViewAny:Invoice', 'View:Invoice', 'Create:Invoice', 'Update:Invoice',

            // Discount — full CRUD
            'ViewAny:Discount', 'View:Discount', 'Create:Discount', 'Update:Discount',
            'Delete:Discount', 'DeleteAny:Discount',

            // Store — list + view + edit own stores only
            'ViewAny:Store', 'View:Store', 'Update:Store',

            // ExchangeRate — view only (super_admin sets rates)
            'ViewAny:ExchangeRate', 'View:ExchangeRate',

            // User — create + manage own store's staff, no delete
            'ViewAny:User', 'View:User', 'Create:User', 'Update:User',

            // Pages & Widgets
            'View:KitchenDisplay',
            'View:InvoiceStatsWidget',
        ];
    }

    /** @return array<string> */
    private function kitchenPermissions(): array
    {
        return [
            'View:KitchenDisplay',
        ];
    }

    /** @return array<string> */
    private function staffPermissions(): array
    {
        return [
            // Orders — daily task: take and update orders
            'ViewAny:Order', 'View:Order', 'Create:Order', 'Update:Order',

            // Invoices — view only
            'ViewAny:Invoice', 'View:Invoice',

            // Kitchen display page
            'View:KitchenDisplay',
        ];
    }
}
