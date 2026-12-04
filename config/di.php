<?php

declare(strict_types=1);

use Doctrine\Persistence\Mapping\Driver\ClassLocator;
use Doctrine\Persistence\Mapping\Driver\ClassNames;
use Klsoft\Yii3CmsEntities\Data\Entities\Category;
use Klsoft\Yii3CmsEntities\Data\Entities\EntityLog;
use Klsoft\Yii3CmsEntities\Data\Entities\Meta;
use Klsoft\Yii3CmsEntities\Data\Entities\Nav;
use Klsoft\Yii3CmsEntities\Data\Entities\NavItem;
use Klsoft\Yii3CmsEntities\Data\Entities\Post;
use Klsoft\Yii3CmsEntities\Data\Entities\PostCategory;
use Klsoft\Yii3CmsEntities\Data\Entities\Slug;
use Klsoft\Yii3CmsEntities\Data\Entities\User;
use Klsoft\Yii3RbacDoctrine\Entities\YiiRbacAssigment;
use Klsoft\Yii3RbacDoctrine\Entities\YiiRbacItem;
use Klsoft\Yii3RbacDoctrine\Entities\YiiRbacItemChild;
use Klsoft\Yii3CacheDoctrine\Entities\YiiCache;

return [
    ClassLocator::class => new ClassNames(
        [
            Category::class,
            EntityLog::class,
            Meta::class,
            Nav::class,
            NavItem::class,
            Post::class,
            PostCategory::class,
            Slug::class,
            User::class,
            YiiRbacAssigment::class,
            YiiRbacItem::class,
            YiiRbacItemChild::class,
            YiiCache::class,
        ]
    ),
];
