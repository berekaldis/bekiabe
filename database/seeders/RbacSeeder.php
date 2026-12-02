<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [
            // Dashboard & Overview
            ['dashboard.overview', 'View Admin Overview', 'Dashboard & Overview', 'Access the ICT-Portal welcome and brand overview page.'],
            ['dashboard.analytics', 'View Operations Analytics', 'Dashboard & Overview', 'View live KPIs, revenue, inventory watchlist, and breakdowns.'],
            ['analytics.google', 'View & Configure Google Analytics', 'Dashboard & Overview', 'Configure GA4 Measurement ID, GTM tag, and inspect live site traffic.'],

            // Catalog & Inventory
            ['products.view', 'View Products Catalog', 'Catalog & Inventory', 'Browse wholesale products, pricing, and stock quantities.'],
            ['products.create', 'Create New Products', 'Catalog & Inventory', 'Add new food ingredients and initial warehouse stock.'],
            ['products.edit', 'Edit Products & Pricing', 'Catalog & Inventory', 'Update product pricing, descriptions, stock, and photos.'],
            ['products.delete', 'Delete Products', 'Catalog & Inventory', 'Remove products permanently from the wholesale catalog.'],
            ['services.manage', 'Manage Commercial Services', 'Catalog & Inventory', 'Create, edit, toggle, and remove company service lines.'],

            // Wholesale Orders
            ['orders.view', 'View Wholesale Orders', 'Wholesale Orders', 'Inspect customer B2B orders, line items, and totals.'],
            ['orders.create', 'Record Wholesale Orders', 'Wholesale Orders', 'Create orders and deduct product stock automatically.'],
            ['orders.update_status', 'Update Order & Payment Status', 'Wholesale Orders', 'Advance fulfillment stages and record payment status.'],

            // Customer Inquiries & Partners
            ['inquiries.view', 'View Customer Inquiries', 'Partners & Inquiries', 'Read incoming quote requests and public messages.'],
            ['inquiries.update', 'Update Inquiry Status', 'Partners & Inquiries', 'Move inquiries between pending, processing, and completed.'],
            ['inquiries.delete', 'Delete Inquiries', 'Partners & Inquiries', 'Remove closed or spam inquiry submissions.'],
            ['partners.view', 'View Partners Directory', 'Partners & Inquiries', 'View hospitality, bakery, and café partners list.'],
            ['partners.manage', 'Manage Partners & Logos', 'Partners & Inquiries', 'Create, update, toggle visibility, and upload partner logos.'],

            // Public Site & SEO
            ['content.manage', 'Edit Public Site Content & Slides', 'Public Site & SEO', 'Edit hero copy, slideshow photos, sections, and footer credits.'],
            ['seo.manage', 'Manage SEO & Search Metadata', 'Public Site & SEO', 'Configure SEO titles, meta descriptions, robots, and OG images.'],
            ['settings.company', 'Edit Company Profile & Org Chart', 'Public Site & SEO', 'Update company identity, contact desk info, and hierarchy.'],

            // Access Control (Users, Roles, Permissions)
            ['users.view', 'View System Users', 'Access Control', 'Browse user accounts, departments, and status.'],
            ['users.create', 'Create New Users', 'Access Control', 'Provision staff, manager, or admin portal accounts.'],
            ['users.edit', 'Edit Users, Roles & Reset Passwords', 'Access Control', 'Modify user details, assign roles/permissions, and reset passwords.'],
            ['users.delete', 'Delete Users', 'Access Control', 'Delete non-self user accounts from the system.'],
            ['roles.view', 'View Roles Registry', 'Access Control', 'Inspect configured roles and attached permission counts.'],
            ['roles.manage', 'Create & Edit Role Permissions', 'Access Control', 'Create custom roles and adjust permission matrices.'],
            ['permissions.view', 'View System Permissions Registry', 'Access Control', 'Inspect all defined granular permissions across modules.'],
        ];

        $permIds = [];
        foreach ($definitions as [$name, $label, $category, $desc]) {
            $perm = Permission::updateOrCreate(
                ['name' => $name],
                [
                    'label' => $label,
                    'category' => $category,
                    'description' => $desc,
                ]
            );
            $permIds[$name] = $perm->id;
        }

        // Define the 3 core roles: admin, manager, user
        $adminRole = Role::updateOrCreate(
            ['name' => 'admin'],
            [
                'display_name' => 'Administrator',
                'description' => 'Unrestricted master administrative control across all catalog, operations, SEO, users, roles, and system settings.',
                'is_system' => true,
            ]
        );
        $adminRole->permissions()->sync(array_values($permIds));

        $managerPerms = [
            'dashboard.overview',
            'dashboard.analytics',
            'analytics.google',
            'products.view',
            'products.create',
            'products.edit',
            'services.manage',
            'orders.view',
            'orders.create',
            'orders.update_status',
            'inquiries.view',
            'inquiries.update',
            'partners.view',
            'partners.manage',
            'content.manage',
            'seo.manage',
            'settings.company',
            'users.view',
            'roles.view',
            'permissions.view',
        ];
        $managerRole = Role::updateOrCreate(
            ['name' => 'manager'],
            [
                'display_name' => 'Manager',
                'description' => 'Operational authority to manage products, wholesale orders, partners, customer inquiries, public content, and SEO.',
                'is_system' => true,
            ]
        );
        $managerRole->permissions()->sync(array_map(fn ($k) => $permIds[$k], $managerPerms));

        $userPerms = [
            'dashboard.overview',
            'dashboard.analytics',
            'products.view',
            'orders.view',
            'orders.create',
            'inquiries.view',
            'inquiries.update',
            'partners.view',
        ];
        $userRole = Role::updateOrCreate(
            ['name' => 'user'],
            [
                'display_name' => 'Standard User',
                'description' => 'Day-to-day staff access to check overview, browse products, record wholesale orders, and follow up on customer inquiries.',
                'is_system' => true,
            ]
        );
        $userRole->permissions()->sync(array_map(fn ($k) => $permIds[$k], $userPerms));
    }
}
