<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "history_record".
 *
 * @property int $id
 * @property int $claim_record_id
 * @property string $history_type
 * @property string $trans_date
 * @property string $description
 * @property string|null $memo
 * @property float $amount_due
 * @property float $amount
 * @property float $balance
 *
 * @property ClaimRecord $claimRecord
 */
class HistoryRecord extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'history_record';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['claim_record_id', 'history_type', 'trans_date', 'description'], 'required'],
            [['claim_record_id'], 'integer'],
            [['trans_date'], 'safe'],
            [['memo'], 'string'],
            [['amount_due', 'amount', 'balance'], 'number'],
            [['history_type', 'description'], 'string', 'max' => 100],
            [['claim_record_id'], 'exist', 'skipOnError' => true, 'targetClass' => ClaimRecord::class, 'targetAttribute' => ['claim_record_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'claim_record_id' => 'Claim Record ID',
            'history_type' => 'History Type',
            'trans_date' => 'Trans Date',
            'description' => 'Description',
            'memo' => 'Memo',
            'amount_due' => 'Amount Due',
            'amount' => 'Amount',
            'balance' => 'Balance',
        ];
    }

    /**
     * Gets query for [[ClaimRecord]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClaimRecord()
    {
        return $this->hasOne(ClaimRecord::class, ['id' => 'claim_record_id']);
    }
}
