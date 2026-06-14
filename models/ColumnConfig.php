<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "column_config".
 *
 * @property string $column_key
 * @property string $label
 * @property int $is_visible
 * @property int $sort_order
 */
class ColumnConfig extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'column_config';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['column_key', 'label'], 'required'],
            [['is_visible', 'sort_order'], 'integer'],
            [['column_key'], 'string', 'max' => 50],
            [['label'], 'string', 'max' => 100],
            [['column_key'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'column_key' => 'Column Key',
            'label' => 'Label',
            'is_visible' => 'Is Visible',
            'sort_order' => 'Sort Order',
        ];
    }

    /**
     * Get all column configurations ordered by sort order
     * @return ColumnConfig[]
     */
    public static function getGridColumns()
    {
        return self::find()->orderBy(['sort_order' => SORT_ASC])->all();
    }

    /**
     * Get list of keys of all visible columns
     * @return array
     */
    public static function getVisibleColumnKeys()
    {
        return self::find()
            ->select('column_key')
            ->where(['is_visible' => 1])
            ->orderBy(['sort_order' => SORT_ASC])
            ->column();
    }
}
