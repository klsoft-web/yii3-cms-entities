<?php

namespace Klsoft\Yii3CmsEntities\Data\Event;

use Klsoft\Yii3CmsEntities\Data\EntityLog\EntityEventType;
use Klsoft\Yii3CmsEntities\Data\Id\IdProviderInterface;

final readonly class EntityChanged
{
    public function __construct(
        public IdProviderInterface $entity,
        public EntityEventType     $entityEventType,
        public int                 $userId,
    ) {}
}
