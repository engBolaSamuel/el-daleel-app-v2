#!/usr/bin/env php
<?php

/**
 * Script to remove repository dependencies from all services
 * and update them to use models directly
 */

$services = [
    // Catalog
    [
        'path' => 'Modules/Catalog/Services/SubCategoryService.php',
        'model' => 'SubCategory',
        'namespace' => 'Modules\\Catalog',
        'has_slug' => true,
    ],
    [
        'path' => 'Modules/Catalog/Services/MerchantService.php',
        'model' => 'Merchant',
        'namespace' => 'Modules\\Catalog',
        'has_slug' => false,
    ],
    [
        'path' => 'Modules/Catalog/Services/ProductService.php',
        'model' => 'Product',
        'namespace' => 'Modules\\Catalog',
        'has_slug' => false,
    ],
    // Geography
    [
        'path' => 'Modules/Geography/Services/ProvinceService.php',
        'model' => 'Province',
        'namespace' => 'Modules\\Geography',
        'has_slug' => false,
    ],
    [
        'path' => 'Modules/Geography/Services/AreaService.php',
        'model' => 'Area',
        'namespace' => 'Modules\\Geography',
        'has_slug' => false,
    ],
    [
        'path' => 'Modules/Geography/Services/CenterService.php',
        'model' => 'Center',
        'namespace' => 'Modules\\Geography',
        'has_slug' => false,
    ],
    [
        'path' => 'Modules/Geography/Services/StreetService.php',
        'model' => 'Street',
        'namespace' => 'Modules\\Geography',
        'has_slug' => false,
    ],
    // Sales
    [
        'path' => 'Modules/Sales/Services/OrderService.php',
        'model' => 'Order',
        'namespace' => 'Modules\\Sales',
        'has_slug' => false,
    ],
    [
        'path' => 'Modules/Sales/Services/OrderItemService.php',
        'model' => 'OrderItem',
        'namespace' => 'Modules\\Sales',
        'has_slug' => false,
    ],
    [
        'path' => 'Modules/Sales/Services/TransactionService.php',
        'model' => 'Transaction',
        'namespace' => 'Modules\\Sales',
        'has_slug' => false,
    ],
    // Recruitment
    [
        'path' => 'Modules/Recruitment/Services/JobService.php',
        'model' => 'Job',
        'namespace' => 'Modules\\Recruitment',
        'has_slug' => false,
    ],
    [
        'path' => 'Modules/Recruitment/Services/JobApplicationService.php',
        'model' => 'JobApplication',
        'namespace' => 'Modules\\Recruitment',
        'has_slug' => false,
    ],
];

$basePath = __DIR__;

foreach ($services as $service) {
    $filePath = $basePath . '/' . $service['path'];
    
    if (!file_exists($filePath)) {
        echo "⚠️  File not found: {$filePath}\n";
        continue;
    }
    
    $content = file_get_contents($filePath);
    
    // Remove repository interface import
    $content = preg_replace(
        '/use ' . preg_quote($service['namespace'], '/') . '\\\\Repositories\\\\.*?RepositoryInterface;\n/',
        '',
        $content
    );
    
    // Remove constructor with repository injection
    $content = preg_replace(
        '/\s+public function __construct\(\s*protected .*?RepositoryInterface \$repository\s*\) \{\s*\}\s*/s',
        '',
        $content
    );
    
    // Alternative constructor pattern (Geography services)
    $content = preg_replace(
        '/\s+public function __construct\(.*?RepositoryInterface \$repository\)\s*\{\s*parent::__construct\(\$repository\);\s*\}\s*/s',
        '',
        $content
    );
    
    // Replace $this->repository->all() with Model::all()
    $content = preg_replace(
        '/\$this->repository->all\(\)/',
        $service['model'] . '::all()',
        $content
    );
    
    // Replace $this->repository->create() with Model::create()
    $content = preg_replace(
        '/\$this->repository->create\((.*?)\)/',
        $service['model'] . '::create($1)',
        $content
    );
    
    // Replace $this->repository->find() with Model::findOrFail()
    $content = preg_replace(
        '/\$this->repository->find\(/',
        $service['model'] . '::findOrFail(',
        $content
    );
    
    // Replace $this->repository->delete() with proper delete
    $content = preg_replace(
        '/return \$this->repository->delete\(\$id\);/',
        '$' . lcfirst($service['model']) . ' = ' . $service['model'] . '::findOrFail($id);' . "\n        return $" . lcfirst($service['model']) . '->delete();',
        $content
    );
    
    // Add Str import if has_slug
    if ($service['has_slug'] && strpos($content, 'use Illuminate\\Support\\Str;') === false) {
        $content = preg_replace(
            '/(use ' . preg_quote($service['namespace'], '/') . '\\\\Models\\\\' . $service['model'] . ';)/',
            '$1' . "\nuse Illuminate\\Support\\Str;",
            $content
        );
    }
    
    file_put_contents($filePath, $content);
    echo "✅ Updated: {$service['path']}\n";
}

echo "\n🎉 All services updated successfully!\n";
