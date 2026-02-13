#!/usr/bin/env php
<?php

/**
 * Script to create missing repositories for all modules
 */

$repositories = [
    // Catalog (only Category, SubCategory, Product missing - Merchant exists)
    ['module' => 'Catalog', 'entity' => 'Category'],
    ['module' => 'Catalog', 'entity' => 'SubCategory'],
    ['module' => 'Catalog', 'entity' => 'Product'],
    
    // Geography (Province and Area exist, need Center and Street)
    ['module' => 'Geography', 'entity' => 'Center'],
    ['module' => 'Geography', 'entity' => 'Street'],
    
    // Sales (all missing)
    ['module' => 'Sales', 'entity' => 'Order'],
    ['module' => 'Sales', 'entity' => 'OrderItem'],
    ['module' => 'Sales', 'entity' => 'Transaction'],
    
    // Recruitment (all missing)
    ['module' => 'Recruitment', 'entity' => 'Job'],
    ['module' => 'Recruitment', 'entity' => 'JobApplication'],
];

$basePath = __DIR__;

foreach ($repositories as $repo) {
    $module = $repo['module'];
    $entity = $repo['entity'];
    
    $repositoryDir = "{$basePath}/Modules/{$module}/Repositories";
    
    // Create directory if it doesn't exist
    if (!is_dir($repositoryDir)) {
        mkdir($repositoryDir, 0755, true);
    }
    
    // Create Interface
    $interfacePath = "{$repositoryDir}/{$entity}RepositoryInterface.php";
    if (!file_exists($interfacePath)) {
        $interfaceContent = <<<PHP
<?php

namespace Modules\\{$module}\\Repositories;

use App\\Core\\Repositories\\BaseRepositoryInterface;

interface {$entity}RepositoryInterface extends BaseRepositoryInterface
{
    // Add specific methods for {$entity} repository if any
}

PHP;
        file_put_contents($interfacePath, $interfaceContent);
        echo "✅ Created: {$module}/{$entity}RepositoryInterface.php\n";
    } else {
        echo "⏭️  Exists: {$module}/{$entity}RepositoryInterface.php\n";
    }
    
    // Create Implementation
    $implPath = "{$repositoryDir}/{$entity}Repository.php";
    if (!file_exists($implPath)) {
        $implContent = <<<PHP
<?php

namespace Modules\\{$module}\\Repositories;

use App\\Core\\Repositories\\BaseRepository;
use Modules\\{$module}\\Models\\{$entity};

class {$entity}Repository extends BaseRepository implements {$entity}RepositoryInterface
{
    public function __construct({$entity} \$model)
    {
        parent::__construct(\$model);
    }
}

PHP;
        file_put_contents($implPath, $implContent);
        echo "✅ Created: {$module}/{$entity}Repository.php\n";
    } else {
        echo "⏭️  Exists: {$module}/{$entity}Repository.php\n";
    }
}

echo "\n🎉 All repositories created successfully!\n";
echo "\n📝 Next step: Bind repositories in service providers\n";
