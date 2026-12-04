<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsEntities\Data\User;

use Klsoft\Yii3CmsEntities\Data\Entities\User;

interface CreatedByUserProviderInterface
{
    /**
     * @return User
     */
    public function getCreatedByUser(): User;
}
