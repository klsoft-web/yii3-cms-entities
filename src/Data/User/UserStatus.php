<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsEntities\Data\User;

enum UserStatus: string
{
    case Inactive = 'Inactive';
    case Active = 'Active';
}
