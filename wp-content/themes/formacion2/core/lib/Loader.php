<?php

/**
 * Brooktec Loader
 *
 * @package Brooktec
 * @version 1.0.0
 */

namespace Brooktec;

if (!class_exists(__NAMESPACE__ . '\Loader')) {
    class Loader
    {
        private function autoload($autoloads): void
        {
            spl_autoload_register(function ($class_name) use ($autoloads) {
                $maybe_files = array_map(
                    function ($autoload) use ($class_name) {
                        $class_name = str_replace($autoload['namespace'] . '\\', '', $class_name);
                        return "{$autoload['folder']}/{$class_name}.php";
                    },
                    $autoloads
                );
                foreach ($maybe_files as $file) {
                    if (file_exists($file)) {
                        require_once $file;
                        break;
                    }
                }
            });
        }

        public function load(
            array $config,
            string $base_dir,
            string $namespace = __NAMESPACE__,
            ?callable $file_name_callback = null
        ): void {
            $autoloads = [];
            $files = [];
            if (is_null($file_name_callback)) {
                $file_name_callback = fn($name) => $name;
            }
            foreach ($config as $folder => $folder_config) {
                if (!is_string($folder)) {
                    $file_name = $file_name_callback($folder_config);
                    $files[] = "{$base_dir}/{$file_name}.php";
                    continue;
                }
                if (!is_array($folder_config)) {
                    $file_name = $file_name_callback($folder);
                    $files[] = "{$base_dir}/{$folder}.php";
                    continue;
                }
                $folder_config = array_merge(
                    [
                        'autoload' => false,
                        'namespace' => $namespace,
                        'files' => [],
                        'prefix' => '',
                        'ext' => '',
                    ],
                    $folder_config
                );
                if ($folder_config['autoload']) {
                    $autoloads[] = [
                        'folder' => "{$base_dir}/{$folder}",
                        'namespace' => $folder_config['namespace'],
                    ];
                }
                if (is_array($folder_config['files']) && !empty($folder_config['files'])) {
                    $pre = $folder_config['prefix'];
                    $ext = match (true) {
                        !empty($folder_config['ext']) => "{$folder_config['ext']}.php",
                        default => "{$folder}.php",
                    };
                    $folder_files = array_map(
                        fn($file) => "{$base_dir}/{$folder}/{$pre}{$file}.{$ext}",
                        $folder_config['files']
                    );
                    $files = [
                        ...$files,
                        ...$folder_files,
                    ];
                }
            }
            if (!empty($autoloads)) {
                $this->autoload($autoloads);
            }
            foreach ($files as $file) {
                if (file_exists($file)) {
                    require_once $file;
                }
            }
        }
    }
}
