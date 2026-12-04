<?php

namespace Klsoft\Yii3CmsEntities\Data\EntityLog;

enum EntityEventType: string
{
    case Insert = 'Insert';
    case Update = 'Update';
    case Delete = 'Delete';
}
