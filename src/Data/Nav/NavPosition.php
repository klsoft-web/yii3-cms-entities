<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsEntities\Data\Nav;

enum NavPosition: string
{
    case Top = 'Top';
    case Left = "Left";
    case Bottom = 'Bottom';
    case Right = 'Right';
}
