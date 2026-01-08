<?php

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
    ->exclude(["vendor"])
    ->name("*.php")
    ->ignoreDotFiles(true)
    ->ignoreVCS(true);

return (new PhpCsFixer\Config())
    ->setRules([    
        "@PSR12" => true,
        "array_syntax" => ["syntax" => "short"],
        "ordered_imports" => ["sort_algorithm" => "alpha"],
        "no_unused_imports" => true,
    ])
    ->setFinder($finder);
