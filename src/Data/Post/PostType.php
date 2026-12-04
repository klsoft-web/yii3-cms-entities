<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsEntities\Data\Post;

enum PostType: string
{
    case Post = 'Post';
    case Page = 'Page';
}
