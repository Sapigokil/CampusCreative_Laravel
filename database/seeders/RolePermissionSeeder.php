<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissionsData = [
            ['name' => 'Lihat Artikel', 'slug' => 'posts.view', 'group' => 'posts'],
            ['name' => 'Buat Artikel', 'slug' => 'posts.create', 'group' => 'posts'],
            ['name' => 'Edit Artikel', 'slug' => 'posts.update', 'group' => 'posts'],
            ['name' => 'Terbitkan & Arsip Artikel', 'slug' => 'posts.publish', 'group' => 'posts'],
            ['name' => 'Hapus Artikel', 'slug' => 'posts.delete', 'group' => 'posts'],
            ['name' => 'Kelola Kategori & Media', 'slug' => 'media.manage', 'group' => 'media'],
            ['name' => 'Kelola User & Role', 'slug' => 'users.manage', 'group' => 'users'],
            ['name' => 'Kelola Pengaturan Situs', 'slug' => 'settings.manage', 'group' => 'settings'],
        ];

        $permissionIds = [];
        foreach ($permissionsData as $perm) {
            $model = Permission::updateOrCreate(
                ['slug' => $perm['slug']],
                ['name' => $perm['name'], 'group' => $perm['group']]
            );
            $permissionIds[$perm['slug']] = $model->id;
        }

        $adminRole = Role::updateOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Admin',
                'description' => 'Akses penuh ke seluruh modul CMS, user, role, dan pengaturan.',
            ]
        );

        $publisherRole = Role::updateOrCreate(
            ['slug' => 'publisher'],
            [
                'name' => 'Publisher',
                'description' => 'Mengelola artikel, publikasi/arsip, kategori, dan media.',
            ]
        );

        $adminRole->permissions()->sync(array_values($permissionIds));

        $publisherSlugs = [
            'posts.view',
            'posts.create',
            'posts.update',
            'posts.publish',
            'media.manage',
        ];
        $publisherRole->permissions()->sync(
            array_values(array_intersect_key($permissionIds, array_flip($publisherSlugs)))
        );

        // Assign role admin ke akun yang sudah dibuat oleh UserSeeder
        $adminUser = User::where('email', 'admin@campus.web.id')->first();
        if ($adminUser) {
            $adminUser->roles()->syncWithoutDetaching([$adminRole->id]);
        }
    }
}