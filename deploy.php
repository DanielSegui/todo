<?php
namespace Deployer;

require 'recipe/laravel.php';

// Config

set('application', 'todo');
set('repository', 'https://github.com/DanielSegui/todo.git');

add('shared_files', []);
add('shared_dirs', []);
add('writable_dirs', []);

// Hosts

host('danielsegui.cipfpbatoi.lan')
    ->set('remote_user', 'danielsegui-deployer')
    ->set('identity_file', '~/Escritorio/DDAW-Dani.pem')
    ->set('deploy_path', '/var/www/lan-cipfpbatoi-danielsegui/html');

// Hooks

after('deploy:failed', 'deploy:unlock');

// Compilación de los recursos de Vite

task('build', function () {
    run('cd {{release_path}} && npm ci && npm run build');
});

after('deploy:vendors', 'build');

// Reiniciar PHP-FPM
task('reload:php-fpm', function () {
    run('sudo /etc/init.d/php8.5-fpm restart');
});

after('deploy', 'reload:php-fpm');
