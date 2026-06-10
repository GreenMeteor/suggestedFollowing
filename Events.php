<?php

namespace humhub\modules\suggestedFollowing;

use humhub\modules\dashboard\widgets\Sidebar;
use humhub\modules\suggestedFollowing\widgets\SuggestedFollowingDashboardWidget;
use yii\base\Event;

/**
 * Event handlers for the Suggested Following module.
 *
 * @package humhub\modules\suggestedFollowing
 */
class Events
{
    public static function onDashboardSidebarInit(Event $event): void
    {
        /** @var Sidebar $sidebar */
        $sidebar = $event->sender;

        if (\Yii::$app->user->isGuest) {
            return;
        }

        $sidebar->addWidget(SuggestedFollowingDashboardWidget::class, [], ['sortOrder' => 310]);
    }
}
