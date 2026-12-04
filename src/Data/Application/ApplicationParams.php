<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsEntities\Data\Application;

final readonly class ApplicationParams
{
    public function __construct(
        public string $name = '',
        public string $charset = 'UTF-8',
        public string $locale = 'en',
    ) {}
}
