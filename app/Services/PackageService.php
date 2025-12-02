<?php

namespace App\Services;

use App\Models\Package;

class PackageService
{
    /**
     * Create a new package.
     */
    public function createPackage(array $validatedData): Package
    {
        // Create and return the package
        return Package::create($validatedData);
    }

    /**
     * Update an existing package.
     */
    public function updatePackage(Package $package, array $validatedData): bool
    {
        // The policy check is done in the controller,
        // so this service just handles the update.
        return $package->update($validatedData);
    }

    /**
     * Delete a package.
     */
    public function deletePackage(Package $package): ?bool
    {
        // Again, policy is in the controller.
        return $package->delete();
    }
}
