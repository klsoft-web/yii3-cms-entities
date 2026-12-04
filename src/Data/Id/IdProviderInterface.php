<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsEntities\Data\Id;

interface IdProviderInterface
{
    public function getIdAsString(): ?string;
}
