<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsEntities\Data\Nav;

enum NavItemType: string
{
    case Slug = 'Slug';
    case Url = 'Url';
}
