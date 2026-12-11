<?php

namespace Tests\Feature;

use Tests\TestCase;

class HebergementSansLienSymboliqueTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($_ENV['FILESYSTEM_PUBLIC_IN_WEBROOT'], $_SERVER['FILESYSTEM_PUBLIC_IN_WEBROOT']);

        parent::tearDown();
    }

    public function test_par_defaut_les_images_restent_dans_storage_app_public(): void
    {
        $configuration = require config_path('filesystems.php');

        $this->assertSame(storage_path('app/public'), $configuration['disks']['public']['root']);
    }

    public function test_sur_infinityfree_les_images_vont_dans_le_dossier_web_storage(): void
    {
        $_ENV['FILESYSTEM_PUBLIC_IN_WEBROOT'] = $_SERVER['FILESYSTEM_PUBLIC_IN_WEBROOT'] = 'true';

        $configuration = require config_path('filesystems.php');

        $this->assertSame(public_path('storage'), $configuration['disks']['public']['root']);
    }
}
