<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsEntities\Data\Post;

enum PostStatus: string
{
    case Inactive = 'Inactive';
    case Active = 'Active';
}
