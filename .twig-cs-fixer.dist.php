<?php

$finder = (new TwigCsFixer\File\Finder())
    ->in('templates');

return (new TwigCsFixer\Config\Config())
    ->setCacheFile(__DIR__.'/var/cache/php-cs-fixer.cache');
