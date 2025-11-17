<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeCollectionCommand extends Command
{
    protected $signature = 'make:collection 
                            {name : The name (and optional path) of the collection}
                            {--resource= : The resource class to collect (full namespace or class name)}';

    protected $description = 'Create a new Resource Collection file';

    public function handle()
    {
        $name = Str::studly($this->argument('name'));
        $resourceOption = $this->option('resource');
        $filesystem = app(Filesystem::class);

        $path = app_path("Http/Resources/{$name}.php");
        $filesystem->ensureDirectoryExists(dirname($path));

        if ($filesystem->exists($path)) {
            $this->error(" Collection {$name} already exists!");
            return Command::FAILURE;
        }

        $namespace = 'App\\Http\\Resources\\' . str_replace('/', '\\', dirname($name));
        if ($namespace === 'App\\Http\\Resources\\.') {
            $namespace = 'App\\Http\\Resources';
        }

        $className = class_basename($name);

        $useLine = '';
        $collectsLine = '';
        if ($resourceOption) {
            if (Str::contains($resourceOption, '\\')) {
                $useLine = "use {$resourceOption};";
                $collectsLine = "public \$collects = " . class_basename($resourceOption) . "::class;";
            } else {
                $useLine = "use {$namespace}\\{$resourceOption};";
                $collectsLine = "public \$collects = {$resourceOption}::class;";
            }
        }

        $stub = <<<PHP
        <?php

        namespace {$namespace};

        use Illuminate\Http\Request;
        use Illuminate\Http\Resources\Json\ResourceCollection;
        {$useLine}

        class {$className} extends ResourceCollection
        {
            {$collectsLine}

            public function toArray(Request \$request)
            {
                return \$this->collection;
            }

            // Pagination
            public function with(Request \$request): array
            {
                return [
                    'pagination' => [
                        'total'           => \$this->resource->total(),
                        'current_page'    => \$this->resource->currentPage(),
                        'last_page'       => \$this->resource->lastPage(),
                        'per_page'        => \$this->resource->perPage(),
                    ]
                ];
            }
        }

        PHP;

        $filesystem->put($path, $stub);

        $this->info(" Collection {$className} created successfully at: {$path}");
        return Command::SUCCESS;
    }
}


// EX :       php artisan make:collection V1/Post/PostCollection --resource=PostResource