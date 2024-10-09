<?php

namespace App\DataFixtures;

use App\Factory\CategoryFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class CategoryFixtures extends Fixture
{
    private string $projectDir;

    public function __construct(ParameterBagInterface $params)
    {
        $this->projectDir = $params->get('kernel.project_dir');
    }

    /**
     * @throws \Exception
     */
    public function load(ObjectManager $manager): void
    {
        $filePath = $this->projectDir.'/data/category.txt';

        if (file_exists($filePath)) {
            $file = fopen($filePath, 'r');

            if ($file) {
                while (($line = fgets($file)) !== false) {
                    $categoryName = trim($line);

                    if (!empty($categoryName)) {
                        CategoryFactory::createOne([
                            'name' => $categoryName,
                        ]);
                    }
                }

                fclose($file);
            }
        } else {
            throw new \Exception("Fichier non trouvé : $filePath");
        }

        $manager->flush();
    }
}
