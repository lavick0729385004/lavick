<?php

namespace App\Console\Commands;

use Spatie\Permission\Models\Permission;
use Illuminate\Console\Command;

class SyncPermissionsCommand extends Command
{
    protected $signature = 'lavick:sync-permissions';
    protected $description = 'Sync permissions from config/permissions.php to database';

    public function handle(): int
    {
        $this->info('Syncing permissions from config...');

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = config('permissions');
        $created = 0;
        $updated = 0;

        foreach ($permissions as $module => $perms) {
            if (is_array($perms)) {
                foreach ($perms as $permission => $description) {
                    $perm = Permission::where('name', $permission)->first();
                    
                    if ($perm) {
                        $perm->update(['description' => $description]);
                        $updated++;
                    } else {
                        Permission::create([
                            'name' => $permission,
                            'guard_name' => 'web',
                            'description' => $description,
                        ]);
                        $created++;
                    }
                }
            }
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->info("Permissions synced successfully!");
        $this->info("Created: {$created} | Updated: {$updated}");

        return 0;
    }
}
