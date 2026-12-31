<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

class SiteInfo
{
    public function __construct(
        #[Autowire(env: 'SITE_NAME')]
        private string $siteName,
    ) {
    }

    public function getSiteName(): string
    {
        return $this->siteName;
    }
}
