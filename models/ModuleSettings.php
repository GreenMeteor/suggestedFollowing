<?php

namespace humhub\modules\suggestedFollowing\models;

use humhub\modules\suggestedFollowing\Module;
use Yii;
use yii\base\Model;

/**
 * Settings form model for the Suggested Following module.
 *
 * @package humhub\modules\suggestedFollowing\models
 */
class ModuleSettings extends Model
{
    public int $maxWidgetSuggestions;

    public function init(): void
    {
        parent::init();

        /** @var Module $module */
        $module = Yii::$app->getModule('suggestedFollowing');

        $this->maxWidgetSuggestions = (int) $module->settings->get('maxWidgetSuggestions', $module->maxWidgetSuggestions);
    }

    public function rules(): array
    {
        return [
            [['maxWidgetSuggestions'], 'required'],
            [['maxWidgetSuggestions'], 'integer', 'min' => 1, 'max' => 50],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'maxWidgetSuggestions' => Yii::t('SuggestedFollowingModule.base', 'Max suggestions in dashboard widget'),
        ];
    }

    public function save(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        /** @var Module $module */
        $module = Yii::$app->getModule('suggestedFollowing');

        $module->settings->set('maxWidgetSuggestions', $this->maxWidgetSuggestions);

        return true;
    }
}
