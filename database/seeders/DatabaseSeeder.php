<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => "testuser"
        ]);
        $roles = [
            [
                'name' => 'admin',
                'description' => 'Administrator role with full permissions'
            ],
            [
                'name' => 'editor',
                'description' => 'Editor role with content management permissions'
            ],
            [
                'name' => 'viewer',
                'description' => 'Viewer role with read-only permissions'
            ],
            [
                'name' => 'contributor',
                'description' => 'Contributor role with content creation permissions'
            ]
        ];
        // create new roles 
        foreach ($roles as  $role) {
            Role::create([
                'name' => $role['name'],
                'description' => $role['description']
            ]);
        }
        // Create new Permission
        $permissions = [
            [
                'name' => 'user.create',
                'description' => 'Permission to create new users'
            ],
            [
                'name' => 'user.edit',
                'description' => 'Permission to edit existing users'
            ],
            [
                'name' => 'user.delete',
                'description' => 'Permission to delete users'
            ],
            [
                'name' => 'user.view',
                'description' => 'Permission to view user details'
            ],
            [
                'name' => 'user.list',
                'description' => 'Permission to list all users'
            ],
            [
                'name' => 'user.fetch_external',
                'description' => 'Permission to fetch users from external sources'
            ],
            [
                'name' => 'role.assign',
                'description' => 'Permission to assign roles to users'
            ],
            [
                'name' => 'role.create',
                'description' => 'Permission to create new roles'
            ],
            [
                'name' => 'permission.manage',
                'description' => 'Permission to manage permissions'
            ],
            [
                'name' => 'permission.create',
                'description' => 'Permission to create new permissions'
            ],
        ];
        foreach ($permissions as $permission) {
            Permission::create([
                'name' => $permission['name'],
                'description' => $permission['description']
            ]);
        }
    }
}
