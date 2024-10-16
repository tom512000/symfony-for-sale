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
                        $categoryList[] = $categoryName;
                    }
                }

                fclose($file);
            }
        } else {
            throw new \Exception("Fichier non trouvé : $filePath");
        }

        $this->addState('category_without_advertisement', CategoryFactory::new([
            'name' => $categoryList[0],
        ]));

        $remainingCategories = array_slice($categoryList, 1);
        $this->addToPool('categories', CategoryFactory::new()->many(count($remainingCategories) - 1)->create(function (int $i) use ($remainingCategories) {
            return [
                'name' => $remainingCategories[$i],
            ];
        }));
    }
}
