<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Filament\Support\View\ViewManager;
use ReflectionClass;

class DebugRenderHooks extends Command
{
    protected $signature = 'debug:hooks';
    protected $description = 'Debug render hooks';

    public function handle()
    {
        $vm = app(ViewManager::class);
        $ref = new ReflectionClass($vm);
        $prop = $ref->getProperty('renderHooks');
        $prop->setAccessible(true);
        $hooks = $prop->getValue($vm);
        
        $this->info('Hook names: ' . implode(', ', array_keys($hooks)));
        
        foreach ($hooks as $name => $scopes) {
            $this->info("  $name:");
            foreach ($scopes as $scope => $closures) {
                $this->info("    scope=" . var_export($scope, true) . ", count=" . count($closures));
            }
        }
    }
}
