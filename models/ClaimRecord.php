<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "claim_record".
 *
 * @property int $id
 * @property string $file_number
 * @property string $manager_name
 * @property string $service_provider_name
 * @property string $claim_number
 * @property string $assignment_id
 * @property string $company_name
 * @property string $invoice_date
 * @property string|null $closing_date
 * @property float $expenses
 * @property float $sales_tax
 * @property float $payment_amount
 * @property float $balance_amount
 * @property string|null $payment_date
 * @property float $loss_amount
 *
 * @property HistoryRecord[] $historyRecords
 */
class ClaimRecord extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'claim_record';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['file_number', 'manager_name', 'service_provider_name', 'claim_number', 'assignment_id', 'company_name', 'invoice_date'], 'required'],
            [['invoice_date', 'payment_date', 'closing_date'], 'safe'],
            [['expenses', 'sales_tax', 'payment_amount', 'balance_amount', 'loss_amount'], 'number'],
            [['file_number', 'claim_number', 'assignment_id'], 'string', 'max' => 50],
            [['manager_name', 'service_provider_name', 'company_name'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'file_number' => 'File Number',
            'manager_name' => 'Manager Name',
            'service_provider_name' => 'Service Provide Name',
            'claim_number' => 'Claim Number',
            'assignment_id' => 'Assignment ID',
            'company_name' => 'Company Name',
            'invoice_date' => 'Invoice Date',
            'closing_date' => 'Closing Date',
            'expenses' => 'Expenses',
            'sales_tax' => 'Sale Tax',
            'payment_amount' => 'Payment Amount',
            'balance_amount' => 'Balance Amount',
            'payment_date' => 'Payment Date',
            'loss_amount' => 'Loss Amount',
        ];
    }

    /**
     * Gets query for [[HistoryRecords]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHistoryRecords()
    {
        return $this->hasMany(HistoryRecord::class, ['claim_record_id' => 'id']);
    }
}
