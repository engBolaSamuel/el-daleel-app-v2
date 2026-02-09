<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeServiceRepository extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:service-repository {name : The name of the model} {--module= : The module name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a Service and Repository for a Model';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $module = $this->option('module');

        if ($module) {
            $basePath = base_path("Modules/{$module}");
            $namespaceBase = "Modules\\{$module}";
        } else {
            $basePath = app_path();
            $namespaceBase = "App";
        }

        // Paths
        $repositoryInterfacePath = "{$basePath}/Repositories/{$name}RepositoryInterface.php";
        $repositoryPath = "{$basePath}/Repositories/{$name}Repository.php";
        $servicePath = "{$basePath}/Services/{$name}Service.php";

        // Namespaces
        $repositoryNamespace = "{$namespaceBase}\\Repositories";
        $serviceNamespace = "{$namespaceBase}\\Services";
        $modelNamespace = "{$namespaceBase}\\Models"; // Assuming Models are here

        // Check if directories exist
        if (!File::isDirectory(dirname($repositoryInterfacePath))) {
            File::makeDirectory(dirname($repositoryInterfacePath), 0755, true);
        }
        if (!File::isDirectory(dirname($servicePath))) {
            File::makeDirectory(dirname($servicePath), 0755, true);
        }

        // Create Repository Interface
        $this->createFile($repositoryInterfacePath, $this->getRepositoryInterfaceStub($name, $repositoryNamespace));

        // Create Repository
        $this->createFile($repositoryPath, $this->getRepositoryStub($name, $repositoryNamespace, $modelNamespace));

        // Create Service
        $this->createFile($servicePath, $this->getServiceStub($name, $serviceNamespace, $repositoryNamespace));
        
        $this->info("Service and Repository for {$name} created successfully.");
    }

    protected function createFile($path, $content)
    {
        if (File::exists($path)) {
            $this->error("File already exists: {$path}");
            return;
        }
        File::put($path, $content);
        $this->info("Created: {$path}");
    }

    protected function getRepositoryInterfaceStub($name, $namespace)
    {
        return "<?php\n\nnamespace {$namespace};\n\nuse App\Core\Repositories\BaseRepositoryInterface;\n\ninterface {$name}RepositoryInterface extends BaseRepositoryInterface\n{\n}\n";
    }

    protected function getRepositoryStub($name, $namespace, $modelNamespace)
    {
        return "<?php\n\nnamespace {$namespace};\n\nuse App\Core\Repositories\BaseRepository;\nuse {$modelNamespace}\\{$name};\n\nclass {$name}Repository extends BaseRepository implements {$name}RepositoryInterface\n{\n    public function __construct({$name} \$model)\n    {\n        parent::__construct(\$model);\n    }\n}\n";
    }

    protected function getServiceStub($name, $namespace, $repositoryNamespace)
    {
        return "<?php\n\nnamespace {$namespace};\n\nuse App\Core\Services\BaseService;\nuse {$repositoryNamespace}\\{$name}RepositoryInterface;\n\nclass {$name}Service extends BaseService\n{\n    protected \$repository;\n\n    public function __construct({$name}RepositoryInterface \$repository)\n    {\n        \$this->repository = \$repository;\n    }\n}\n";
    }
}
