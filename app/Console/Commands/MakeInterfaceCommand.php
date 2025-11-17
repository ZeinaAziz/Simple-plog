<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class MakeInterfaceCommand extends Command
{
    protected $signature = 'make:interface {name : The name of the interface}';

    protected $description = 'Create a new interface file';

    public function handle()
    {
        $name = $this->argument('name');
        $filesystem = app(Filesystem::class);

        $path = app_path("Interface/{$name}.php");

        if ($filesystem->exists($path)) {
            $this->error("Interface {$name} already exists!");
            return Command::FAILURE;
        }

        $filesystem->ensureDirectoryExists(app_path('Interface'));

        $stub = <<<PHP
        <?php

        namespace App\Interface;

        interface {$name}
        {
            //
        }
        PHP;

        $filesystem->put($path, $stub);

        $this->info("Interface {$name} created successfully!");
        return Command::SUCCESS;
    }
}
