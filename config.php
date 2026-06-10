<?php

use humhub\modules\dashboard\widgets\Sidebar;
use humhub\modules\suggestedfollowing\Events;
use humhub\modules\suggestedfollowing\Module;

return [
    'id' => 'suggestedfollowing',
    'class' => Module::class,
    'namespace' => 'humhub\modules\suggestedfollowing',
    'events' => [
        [
            'class' => Sidebar::class,
            'event' => Sidebar::EVENT_INIT,
            'callback' => [Events::class, 'onDashboardSidebarInit'],
        ],
    ],
];
