<?php

use humhub\modules\dashboard\widgets\Sidebar;
use humhub\modules\suggestedFollowing\Events;
use humhub\modules\suggestedFollowing\Module;

return [
    'id' => 'suggestedFollowing',
    'class' => Module::class,
    'namespace' => 'humhub\modules\suggestedFollowing',
    'events' => [
        [
            'class' => Sidebar::class,
            'event' => Sidebar::EVENT_INIT,
            'callback' => [Events::class, 'onDashboardSidebarInit'],
        ],
    ],
];
