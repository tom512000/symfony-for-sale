<?php

namespace App\Story;

use App\Factory\CategoryFactory;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Zenstruck\Foundry\Story;

final class CategoryStory extends Story
{
    private string $projectDir;

    public function __construct(ParameterBagInterface $params)
    {
        $this->projectDir = $params->get('kernel.project_dir');
    }

    /**
     * @throws \Exception
     */
    public function build(): void
    {
        $filePath = $this->projectDir.'/data/category.txt';
        $categoryList = [];

        if (file_exists($filePath)) {
            $file = fopen($filePath, 'r');

            if ($file) {
                while (($line = fgets($file)) !== false) {
                    $categoryName = trim($line);

                    if (!empty($categoryName)) {
                        $categoryName.array_push($categoryList);
                    }
                }

                fclose($file);
            }
        } else {
            throw new \Exception("Fichier non trouvé : $filePath");
        }

        $firstCategory = array_shift($categoryList);
        $this->addState('category_without_advertisement', CategoryFactory::new([
            'name' => $firstCategory,
        ]
        ));

        $this->addToPool('categories', CategoryFactory::new([
            'name' => $categoryList,
        ])->many(count($categoryList)));
    }
}
