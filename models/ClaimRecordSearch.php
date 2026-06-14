<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ClaimRecord;

/**
 * ClaimRecordSearch represents the model behind the search form of `app\models\ClaimRecord`.
 */
class ClaimRecordSearch extends ClaimRecord
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['file_number', 'manager_name', 'service_provider_name', 'claim_number', 'assignment_id', 'company_name', 'invoice_date', 'payment_date', 'closing_date'], 'safe'],
            [['expenses', 'sales_tax', 'payment_amount', 'balance_amount', 'loss_amount'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = ClaimRecord::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_ASC,
                ]
            ]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Exact match or partial match depending on data type
        $query->andFilterWhere([
            'id' => $this->id,
            'invoice_date' => $this->invoice_date,
            'closing_date' => $this->closing_date,
            'expenses' => $this->expenses,
            'sales_tax' => $this->sales_tax,
            'payment_amount' => $this->payment_amount,
            'balance_amount' => $this->balance_amount,
            'payment_date' => $this->payment_date,
            'loss_amount' => $this->loss_amount,
        ]);

        $query->andFilterWhere(['like', 'file_number', $this->file_number])
            ->andFilterWhere(['like', 'manager_name', $this->manager_name])
            ->andFilterWhere(['like', 'service_provider_name', $this->service_provider_name])
            ->andFilterWhere(['like', 'claim_number', $this->claim_number])
            ->andFilterWhere(['like', 'assignment_id', $this->assignment_id])
            ->andFilterWhere(['like', 'company_name', $this->company_name]);

        return $dataProvider;
    }
}
