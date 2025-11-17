<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeServiceCommand extends Command
{
    protected $signature = 'make:service
                            {name : The name (and optional path) of the service class}
                            {--model= : The model name (with optional path) to import automatically}';

    protected $description = 'Create a new service class file with optional model import and CRUD methods';

    public function handle()
    {
        $name = $this->argument('name');
        $filesystem = app(Filesystem::class);

        $parts = explode('/', str_replace('\\', '/', $name));
        $className = Str::studly(array_pop($parts));
        $subPath = implode('/', $parts);

        $path = app_path('Services' . ($subPath ? '/' . $subPath : '') . '/' . $className . '.php');


        $filesystem->ensureDirectoryExists(dirname($path));


        $namespace = 'App\\Services' . ($subPath ? '\\' . str_replace('/', '\\', $subPath) : '');


        if ($filesystem->exists($path)) {
            $this->error("Service {$className} already exists!");
            return Command::FAILURE;
        }

        $modelOption = $this->option('model');
        if ($modelOption) {
            $modelPath = str_replace('/', '\\', $modelOption);
            $modelClass = basename(str_replace('\\', '/', $modelPath));
            $modelImport = "use App\\Models\\{$modelPath};";
        } else {
            $modelClass = 'Model';
            $modelImport = "use Illuminate\\Database\\Eloquent\\Model;";
        }

        $stub = <<<PHP
<?php

namespace {$namespace};

{$modelImport}

class {$className}
{
    public function index()
    {
        //
    }

    public function store(array \$data)
    {
        //
    }

    public function update(array \$data, {$modelClass} \$model)
    {
        //
    }

    public function destroy({$modelClass} \$model)
    {
        //
    }
}
PHP;


        $filesystem->put($path, $stub);
        $this->info("Service {$className} created successfully at: {$path}");
        return Command::SUCCESS;
    }
}

// php artisan make:service V1/CommentService --model=Comment

