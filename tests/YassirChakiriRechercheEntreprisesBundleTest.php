<?php

namespace YassirChakiri\tests;

use PHPUnit\Framework\TestCase;
use YassirChakiri\RechercheEntreprisesBundle\YassirChakiriRechercheEntreprisesBundle;

class YassirChakiriRechercheEntreprisesBundleTest extends TestCase
{
    public function testBundleCanBeInstantiated(): void
    {
        $bundle = new YassirChakiriRechercheEntreprisesBundle();
        $this->assertInstanceOf(YassirChakiriRechercheEntreprisesBundle::class, $bundle);
    }

    public function testGetPath(): void
    {
        $bundle = new YassirChakiriRechercheEntreprisesBundle();
        $path = $bundle->getPath();

        $this->assertDirectoryExists($path);
    }

}
